<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ElectionPeriod;
use App\Models\Voter;
use App\Services\AuditLogger;
use App\Services\VoterImportExportService;
use App\Services\VoterVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VoterController extends Controller
{
    public function __construct(
        private readonly VoterImportExportService $importExportService,
        private readonly VoterVerificationService $verificationService,
    ) {}

    public function index(Request $request): View
    {
        $periods = ElectionPeriod::orderByDesc('is_current')->orderByDesc('id')->get();
        $selectedPeriodId = $request->integer('period_id') ?: ElectionPeriod::current()?->id;
        $selectedPeriod = $periods->firstWhere('id', $selectedPeriodId);

        $voters = collect();
        $summary = ['total' => 0, 'eligible' => 0, 'voted' => 0];

        if ($selectedPeriod) {
            $query = Voter::query()->where('election_period_id', $selectedPeriod->id);

            if ($search = trim($request->string('q')->toString())) {
                $query->where(function ($q) use ($search) {
                    $q->where('nim', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('study_program', 'like', "%{$search}%");
                });
            }

            if ($eligibility = $request->string('eligibility')->toString()) {
                if ($eligibility === 'eligible') {
                    $query->where('is_eligible', true);
                } elseif ($eligibility === 'ineligible') {
                    $query->where('is_eligible', false);
                }
            }

            if ($voteStatus = $request->string('vote_status')->toString()) {
                if ($voteStatus === 'voted') {
                    $query->where('has_voted', true);
                } elseif ($voteStatus === 'not_voted') {
                    $query->where('has_voted', false);
                }
            }

            if ($verStatus = $request->string('verification')->toString()) {
                $query->where('verification_status', $verStatus);
            }

            if ($batchYear = $request->string('batch_year')->toString()) {
                $query->where('batch_year', $batchYear);
            }

            $perPage = in_array($request->integer('per_page'), [25, 50, 100, 200], true)
                ? $request->integer('per_page')
                : 50;

            $voters = $query->orderBy('nim')->paginate($perPage)->withQueryString();

            $summary = [
                'total' => $selectedPeriod->voters()->count(),
                'eligible' => $selectedPeriod->voters()->where('is_eligible', true)->count(),
                'voted' => $selectedPeriod->voters()->where('has_voted', true)->count(),
            ];
        }

        return view('admin.election.voters.index', compact(
            'periods',
            'selectedPeriod',
            'voters',
            'summary',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $periodId = $request->integer('election_period_id');
        $normalizedNim = $this->verificationService->normalizeNim($request->string('nim')->toString());
        $request->merge(['nim' => $normalizedNim]);

        $validated = $request->validate([
            'election_period_id' => ['required', 'exists:election_periods,id'],
            'nim' => [
                'required',
                'string',
                'min:4',
                'max:32',
                'regex:/^[A-Z0-9.\-_]+$/',
                Rule::unique('voters', 'nim')->where('election_period_id', $periodId),
            ],
            'name' => ['required', 'string', 'max:160'],
            'study_program' => ['required', 'string', 'max:120'],
            'batch_year' => ['nullable', 'string', 'max:16'],
            'email' => ['nullable', 'email', 'max:160'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'nim.unique' => 'NIM ini sudah terdaftar pada periode pemilihan yang dipilih (deteksi duplikat).',
        ]);

        $voter = Voter::create([
            'election_period_id' => $validated['election_period_id'],
            'nim' => $validated['nim'],
            'name' => $validated['name'],
            'study_program' => $validated['study_program'],
            'batch_year' => $validated['batch_year'] ?? null,
            'email' => isset($validated['email']) ? strtolower($validated['email']) : null,
            'is_email_verified' => ! empty($validated['email']) && $request->boolean('is_email_verified', true),
            'is_eligible' => true,
            'verification_status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        AuditLogger::log(
            action: 'election.voter_added',
            description: 'Pemilih ditambahkan manual: '.$voter->maskedNim(),
            user: $request->user(),
            actorType: 'admin',
            subjectType: Voter::class,
            subjectId: $voter->id,
            request: $request,
        );

        return redirect()->route('admin.election.voters.index', ['period_id' => $periodId])
            ->with('success', "Pemilih {$voter->name} ({$voter->nim}) berhasil ditambahkan.");
    }

    public function update(Request $request, Voter $voter): RedirectResponse
    {
        $normalizedNim = $this->verificationService->normalizeNim($request->string('nim')->toString());
        $request->merge(['nim' => $normalizedNim]);

        $validated = $request->validate([
            'nim' => [
                'required',
                'string',
                'min:4',
                'max:32',
                'regex:/^[A-Z0-9.\-_]+$/',
                Rule::unique('voters', 'nim')
                    ->where('election_period_id', $voter->election_period_id)
                    ->ignore($voter->id),
            ],
            'name' => ['required', 'string', 'max:160'],
            'study_program' => ['required', 'string', 'max:120'],
            'batch_year' => ['nullable', 'string', 'max:16'],
            'email' => ['nullable', 'email', 'max:160'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $voter->update([
            'nim' => $validated['nim'],
            'name' => $validated['name'],
            'study_program' => $validated['study_program'],
            'batch_year' => $validated['batch_year'] ?? null,
            'email' => isset($validated['email']) ? strtolower($validated['email']) : null,
            'is_email_verified' => ! empty($validated['email']) && $request->boolean('is_email_verified'),
            'is_eligible' => true,
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', "Data pemilih {$voter->nim} berhasil diperbarui.");
    }

    public function destroy(Voter $voter): RedirectResponse
    {
        if ($voter->has_voted) {
            return back()->withErrors([
                'voter' => 'Pemilih yang sudah memberikan suara tidak dapat dihapus untuk menjaga integritas jumlah partisipasi.',
            ]);
        }

        $voter->delete();

        return back()->with('success', 'Data pemilih berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        if ($request->boolean('delete_all')) {
            $validated = $request->validate([
                'election_period_id' => ['required', 'integer', 'exists:election_periods,id'],
            ]);

            $query = Voter::where('election_period_id', $validated['election_period_id']);
            $deletableCount = (clone $query)->where('has_voted', false)->count();
            $skippedCount = (clone $query)->where('has_voted', true)->count();

            if ($deletableCount === 0) {
                return back()->withErrors([
                    'voter' => 'Tidak ada pemilih yang dapat dihapus pada periode ini.',
                ]);
            }

            (clone $query)->where('has_voted', false)->delete();

            $message = "Berhasil menghapus {$deletableCount} data pemilih.";
            if ($skippedCount > 0) {
                $message .= " ({$skippedCount} pemilih yang sudah memilih tidak dihapus.)";
            }

            return back()->with('success', $message);
        }

        $validated = $request->validate([
            'voter_ids' => ['required', 'array', 'min:1'],
            'voter_ids.*' => ['integer', 'exists:voters,id'],
        ]);

        $ids = collect($validated['voter_ids'])->unique()->values();
        $deletableCount = Voter::whereIn('id', $ids)->where('has_voted', false)->count();
        $skippedCount = $ids->count() - $deletableCount;

        if ($deletableCount === 0) {
            return back()->withErrors([
                'voter' => 'Tidak ada pemilih yang dapat dihapus karena seluruh data terpilih sudah memberikan suara.',
            ]);
        }

        Voter::whereIn('id', $ids)->where('has_voted', false)->delete();

        $message = "{$deletableCount} data pemilih berhasil dihapus.";
        if ($skippedCount > 0) {
            $message .= " ({$skippedCount} pemilih yang sudah memilih dilewati.)";
        }

        return back()->with('success', $message);
    }

    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'election_period_id' => ['required', 'exists:election_periods,id'],
            'file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:10240'],
        ]);

        $period = ElectionPeriod::findOrFail($validated['election_period_id']);

        try {
            $result = $this->importExportService->import($period, $request->file('file'));
        } catch (\Throwable $e) {
            return back()->withErrors(['import' => 'Gagal mengimpor file: '.$e->getMessage()]);
        }

        AuditLogger::log(
            action: 'election.voters_imported',
            description: "Import pemilih ke {$period->title}: {$result['imported']} masuk, {$result['skipped_duplicates']} duplikat dilewati",
            user: $request->user(),
            actorType: 'admin',
            subjectType: ElectionPeriod::class,
            subjectId: $period->id,
            metadata: ['imported' => $result['imported'], 'skipped_duplicates' => $result['skipped_duplicates']],
            request: $request,
        );

        return redirect()->route('admin.election.voters.index', ['period_id' => $period->id])
            ->with('import_result', $result)
            ->with('success', "Import selesai: {$result['imported']} pemilih baru ditambahkan, {$result['skipped_duplicates']} NIM duplikat dilewati.");
    }

    public function export(Request $request): StreamedResponse
    {
        $periodId = $request->integer('period_id') ?: ElectionPeriod::current()?->id;
        $period = ElectionPeriod::findOrFail($periodId);
        $format = $request->string('format')->toString() === 'csv' ? 'csv' : 'xlsx';

        AuditLogger::log(
            action: 'election.voters_exported',
            description: "Ekspor database pemilih ({$format}) untuk {$period->title}",
            user: $request->user(),
            actorType: 'admin',
            subjectType: ElectionPeriod::class,
            subjectId: $period->id,
            request: $request,
        );

        return $this->importExportService->export($period, $format);
    }

    public function template(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['nim', 'nama_lengkap', 'program_studi', 'angkatan', 'email', 'status_kelayakan']);
            fputcsv($out, ['2401001', 'Contoh Mahasiswa Satu', 'Sistem Informasi', '2024', '2401001@student.asa.ac.id', '1']);
            fputcsv($out, ['2401002', 'Contoh Mahasiswa Dua', 'Teknik Informatika', '2024', '2401002@student.asa.ac.id', '1']);
            fclose($out);
        }, 'template-import-pemilih-hima-asa.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
