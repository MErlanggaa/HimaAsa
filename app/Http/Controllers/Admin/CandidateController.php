<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\ElectionPeriod;
use App\Services\AuditLogger;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CandidateController extends Controller
{
    public function __construct(
        private readonly FileUploadService $fileUploadService,
    ) {}

    public function index(Request $request): View
    {
        $periods = ElectionPeriod::orderByDesc('is_current')->orderByDesc('id')->get();
        $selectedPeriodId = $request->integer('period_id') ?: ElectionPeriod::current()?->id;
        $selectedPeriod = $periods->firstWhere('id', $selectedPeriodId);

        $candidates = $selectedPeriod
            ? $selectedPeriod->candidates()->orderBy('order_number')->get()
            : collect();

        return view('admin.election.candidates.index', compact('periods', 'selectedPeriod', 'candidates'));
    }

    public function create(Request $request): View
    {
        $periods = ElectionPeriod::orderByDesc('is_current')->orderByDesc('id')->get();
        $periodId = $request->integer('period_id') ?: ElectionPeriod::current()?->id;

        return view('admin.election.candidates.form', [
            'candidate' => new Candidate(['election_period_id' => $periodId, 'order_number' => 1]),
            'periods' => $periods,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('chair_photo')) {
            $data['chair_photo_path'] = $this->fileUploadService->uploadImage($request->file('chair_photo'), 'candidates');
        }
        if ($request->hasFile('vice_photo')) {
            $data['vice_photo_path'] = $this->fileUploadService->uploadImage($request->file('vice_photo'), 'candidates');
        }

        $candidate = Candidate::create($data);

        AuditLogger::log(
            action: 'election.candidate_created',
            description: "Pasangan calon #{$candidate->order_number} ({$candidate->chair_name} & {$candidate->vice_name}) ditambahkan",
            user: $request->user(),
            actorType: 'admin',
            subjectType: Candidate::class,
            subjectId: $candidate->id,
            request: $request,
        );

        return redirect()->route('admin.election.candidates.index', ['period_id' => $candidate->election_period_id])
            ->with('success', 'Pasangan calon berhasil ditambahkan.');
    }

    public function edit(Candidate $candidate): View
    {
        $periods = ElectionPeriod::orderByDesc('is_current')->orderByDesc('id')->get();

        return view('admin.election.candidates.form', compact('candidate', 'periods'));
    }

    public function update(Request $request, Candidate $candidate): RedirectResponse
    {
        $data = $this->validatedData($request, $candidate->id);

        if ($request->hasFile('chair_photo')) {
            $data['chair_photo_path'] = $this->fileUploadService->uploadImage($request->file('chair_photo'), 'candidates', $candidate->chair_photo_path);
        }
        if ($request->hasFile('vice_photo')) {
            $data['vice_photo_path'] = $this->fileUploadService->uploadImage($request->file('vice_photo'), 'candidates', $candidate->vice_photo_path);
        }

        $candidate->update($data);

        AuditLogger::log(
            action: 'election.candidate_updated',
            description: "Pasangan calon #{$candidate->order_number} diperbarui",
            user: $request->user(),
            actorType: 'admin',
            subjectType: Candidate::class,
            subjectId: $candidate->id,
            request: $request,
        );

        return redirect()->route('admin.election.candidates.index', ['period_id' => $candidate->election_period_id])
            ->with('success', 'Data pasangan calon berhasil diperbarui.');
    }

    public function destroy(Request $request, Candidate $candidate): RedirectResponse
    {
        if (! $request->user()->can('deleteCandidate', $candidate)) {
            return back()->withErrors([
                'candidate' => 'Pasangan calon tidak dapat dihapus setelah pemilihan dimulai atau setelah suara masuk.',
            ]);
        }

        $periodId = $candidate->election_period_id;
        $this->fileUploadService->deleteIfStored($candidate->chair_photo_path);
        $this->fileUploadService->deleteIfStored($candidate->vice_photo_path);

        AuditLogger::log(
            action: 'election.candidate_deleted',
            description: "Pasangan calon #{$candidate->order_number} ({$candidate->chair_name} & {$candidate->vice_name}) dihapus",
            user: $request->user(),
            actorType: 'admin',
            subjectType: Candidate::class,
            subjectId: $candidate->id,
            request: $request,
        );

        $candidate->delete();

        return redirect()->route('admin.election.candidates.index', ['period_id' => $periodId])
            ->with('success', 'Pasangan calon berhasil dihapus.');
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $periodId = $request->integer('election_period_id');

        $validated = $request->validate([
            'election_period_id' => ['required', 'exists:election_periods,id'],
            'order_number' => [
                'required',
                'integer',
                'min:1',
                'max:99',
                Rule::unique('candidates', 'order_number')
                    ->where('election_period_id', $periodId)
                    ->ignore($ignoreId),
            ],
            'pair_tagline' => ['nullable', 'string', 'max:191'],
            'chair_name' => ['required', 'string', 'max:160'],
            'chair_nim' => ['nullable', 'string', 'max:32'],
            'chair_study_program' => ['nullable', 'string', 'max:120'],
            'chair_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'vice_name' => ['required', 'string', 'max:160'],
            'vice_nim' => ['nullable', 'string', 'max:32'],
            'vice_study_program' => ['nullable', 'string', 'max:120'],
            'vice_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'work_programs' => ['required', 'string'],
            'biography' => ['nullable', 'string'],
        ]);

        unset($validated['chair_photo'], $validated['vice_photo']);

        return $validated;
    }
}
