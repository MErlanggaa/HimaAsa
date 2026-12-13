<?php

namespace App\Http\Controllers\Voting;

use App\Http\Controllers\Controller;
use App\Models\ElectionPeriod;
use App\Models\Voter;
use App\Services\VoterVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VoterVerificationController extends Controller
{
    public function __construct(
        private readonly VoterVerificationService $verificationService,
    ) {}

    public function show(Request $request): View|RedirectResponse
    {
        $election = ElectionPeriod::current();

        if ($this->verificationService->resolveActiveSession($request)) {
            return redirect()->route('voting.candidates');
        }

        $batchYears = $election
            ? Voter::query()
                ->where('election_period_id', $election->id)
                ->whereNotNull('batch_year')
                ->where('batch_year', '!=', '')
                ->distinct()
                ->orderBy('batch_year')
                ->pluck('batch_year')
            : collect();

        if ($batchYears->isEmpty()) {
            $batchYears = collect(['2022', '2023', '2024', '2025', '2026']);
        }

        if (! $batchYears->contains('Dosen')) {
            $batchYears->push('Dosen');
        }

        return view('voting.verify', [
            'election' => $election,
            'batchYears' => $batchYears,
        ]);
    }

    public function confirm(Request $request): RedirectResponse
    {
        $election = ElectionPeriod::current();

        if (! $election || ! $election->isVotingOpen()) {
            return back()->withErrors([
                'nim' => 'Pemungutan suara belum dibuka atau sudah berakhir.',
            ]);
        }

        $validated = $request->validate([
            'nim' => ['required', 'string', 'min:4', 'max:32'],
            'name' => ['required', 'string', 'min:2', 'max:160'],
            'batch_year' => ['required', 'string', 'min:4', 'max:16'],
        ]);

        $this->verificationService->verifyIdentityAndStartSession(
            $election,
            $validated['nim'],
            $validated['name'],
            $validated['batch_year'],
            $request,
        );

        return redirect()->route('voting.candidates')
            ->with('voting_welcome', 'Verifikasi berhasil. Silakan pelajari visi, misi, dan program kerja sebelum memilih.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $session = $this->verificationService->resolveActiveSession($request);
        if ($session) {
            $session->update(['revoked_at' => now()]);
        }

        $this->verificationService->clearBrowserVotingSession($request);

        return redirect()->route('voting.landing')
            ->with('status', 'Sesi pemilihan Anda telah ditutup.');
    }
}
