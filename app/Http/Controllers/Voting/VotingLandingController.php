<?php

namespace App\Http\Controllers\Voting;

use App\Http\Controllers\Controller;
use App\Models\ElectionPeriod;
use App\Services\VoterVerificationService;
use App\Services\VotingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VotingLandingController extends Controller
{
    public function __construct(
        private readonly VoterVerificationService $verificationService,
        private readonly VotingService $votingService,
    ) {}

    public function index(Request $request): View
    {
        $election = ElectionPeriod::current();
        $activeSession = $this->verificationService->resolveActiveSession($request);

        $stats = null;
        $publishedResults = collect();
        $candidates = collect();

        if ($election) {
            $election->loadCount('candidates');
            $candidates = $election->candidates()->orderBy('order_number')->get();

            $totalVoters = $election->voters()->count();
            $eligibleVoters = $election->voters()->where('is_eligible', true)->count();
            $votedCount = $election->voters()->where('has_voted', true)->count();

            $stats = [
                'total_voters' => $totalVoters,
                'eligible_voters' => $eligibleVoters,
                'voted_count' => $votedCount,
                'participation_rate' => $eligibleVoters > 0 ? round(($votedCount / $eligibleVoters) * 100, 1) : 0,
            ];

            if ($election->results_published) {
                $publishedResults = $election->candidates()
                    ->withCount('votes')
                    ->orderBy('order_number')
                    ->get();
            }
        }

        return view('voting.landing', compact(
            'election',
            'activeSession',
            'stats',
            'publishedResults',
            'candidates',
        ));
    }

    public function verifyReceipt(Request $request): RedirectResponse
    {
        $request->validate([
            'receipt_code' => ['required', 'string', 'max:64'],
        ]);

        $election = ElectionPeriod::current();
        if (! $election) {
            return back()->with('receipt_check_result', [
                'found' => false,
                'message' => 'Tidak ada periode pemilihan aktif.',
            ]);
        }

        $code = strtoupper(trim($request->string('receipt_code')->toString()));
        $found = $this->votingService->verifyReceipt($election, $code);

        return redirect()->route('voting.landing')->with('receipt_check_result', [
            'found' => $found,
            'code' => $code,
            'message' => $found
                ? 'Terverifikasi: Nomor referensi suara tercatat sah dalam kotak suara anonim periode ini.'
                : 'Nomor referensi tidak ditemukan pada kotak suara periode ini.',
        ]);
    }
}
