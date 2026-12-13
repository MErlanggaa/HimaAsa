<?php

namespace App\Http\Controllers\Voting;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\VoterSession;
use App\Services\VotingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BallotController extends Controller
{
    public function __construct(
        private readonly VotingService $votingService,
    ) {}

    public function index(Request $request): View
    {
        /** @var VoterSession $voterSession */
        $voterSession = $request->attributes->get('voter_session');
        $election = $voterSession->electionPeriod;
        $voter = $voterSession->voter;
        $candidates = $election->candidates()->orderBy('order_number')->get();

        return view('voting.candidates', compact('election', 'voter', 'candidates', 'voterSession'));
    }

    public function show(Request $request, Candidate $candidate): View
    {
        /** @var VoterSession $voterSession */
        $voterSession = $request->attributes->get('voter_session');
        $election = $voterSession->electionPeriod;
        $voter = $voterSession->voter;

        abort_unless($candidate->election_period_id === $election->id, 404);

        return view('voting.candidate-detail', compact('election', 'voter', 'candidate', 'voterSession'));
    }

    public function castVote(Request $request): RedirectResponse
    {
        /** @var VoterSession $voterSession */
        $voterSession = $request->attributes->get('voter_session');

        $validated = $request->validate([
            'candidate_id' => ['required', 'integer', 'exists:candidates,id'],
            'confirmed' => ['required', 'accepted'],
        ], [
            'confirmed.accepted' => 'Anda harus mengonfirmasi pilihan pada modal konfirmasi sebelum mengirim suara.',
        ]);

        $candidate = Candidate::query()->findOrFail($validated['candidate_id']);
        $result = $this->votingService->castVote($voterSession, $candidate, $request);

        return redirect()->route('voting.receipt')->with([
            'vote_receipt_code' => $result['receipt_code'],
            'vote_election_title' => $result['election_period']->title,
            'vote_cast_timestamp' => now()->format('d M Y, H:i').' WIB',
        ]);
    }

    public function receipt(): View|RedirectResponse
    {
        $receiptCode = session('vote_receipt_code');

        if (! $receiptCode) {
            return redirect()->route('voting.landing');
        }

        return view('voting.receipt', [
            'receiptCode' => $receiptCode,
            'electionTitle' => session('vote_election_title', 'Pemilihan Ketua & Wakil Ketua HIMA ASA'),
            'castTimestamp' => session('vote_cast_timestamp', now()->format('d M Y, H:i').' WIB'),
        ]);
    }
}
