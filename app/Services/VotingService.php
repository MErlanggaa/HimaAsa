<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\ElectionPeriod;
use App\Models\Vote;
use App\Models\Voter;
use App\Models\VoterParticipation;
use App\Models\VoterSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VotingService
{
    public function __construct(
        private readonly VoterVerificationService $verificationService,
    ) {}

    /**
     * Record a vote atomically while strictly preserving ballot secrecy.
     *
     * @return array{receipt_code: string, election_period: ElectionPeriod}
     */
    public function castVote(VoterSession $voterSession, Candidate $candidate, Request $request): array
    {
        $receiptCode = DB::transaction(function () use ($voterSession, $candidate, $request) {
            /** @var VoterSession $lockedSession */
            $lockedSession = VoterSession::query()
                ->whereKey($voterSession->id)
                ->lockForUpdate()
                ->firstOrFail();

            /** @var Voter $lockedVoter */
            $lockedVoter = Voter::query()
                ->whereKey($lockedSession->voter_id)
                ->lockForUpdate()
                ->firstOrFail();

            /** @var ElectionPeriod $period */
            $period = ElectionPeriod::query()
                ->whereKey($lockedSession->election_period_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $period->isVotingOpen()) {
                throw ValidationException::withMessages([
                    'vote' => 'Periode pemungutan suara tidak sedang aktif atau sudah berakhir.',
                ]);
            }

            if ($candidate->election_period_id !== $period->id) {
                throw ValidationException::withMessages([
                    'vote' => 'Kandidat tidak terdaftar pada periode pemilihan ini.',
                ]);
            }

            if (! $lockedSession->isActive()) {
                throw ValidationException::withMessages([
                    'vote' => 'Sesi pemilihan Anda sudah tidak valid atau telah digunakan.',
                ]);
            }

            if (! $lockedVoter->is_eligible || $lockedVoter->has_voted) {
                throw ValidationException::withMessages([
                    'vote' => 'Hak pilih Anda sudah digunakan atau tidak lagi memenuhi syarat.',
                ]);
            }

            $alreadyParticipated = VoterParticipation::query()
                ->where('election_period_id', $period->id)
                ->where('voter_id', $lockedVoter->id)
                ->exists();

            if ($alreadyParticipated) {
                throw ValidationException::withMessages([
                    'vote' => 'Pemilih ini tercatat sudah memberikan suara pada periode ini.',
                ]);
            }

            // 1. Lock participation per (election_period_id, voter_id) with DB unique constraint
            VoterParticipation::create([
                'election_period_id' => $period->id,
                'voter_id' => $lockedVoter->id,
                'verification_method' => $lockedSession->verification_method,
                'participated_at' => now(),
            ]);

            // 2. Mark voter participation without storing any candidate or receipt reference
            $lockedVoter->update([
                'has_voted' => true,
                'voted_at' => now(),
            ]);

            // 3. Consume current voting session immediately
            $lockedSession->update([
                'consumed_at' => now(),
            ]);

            // 4. Generate random receipt code and store ONLY its hash in anonymous votes table
            $receiptCode = $this->generateReceiptCode();
            $receiptHash = hash('sha256', $receiptCode);

            // Coarsen timestamp to 5-minute bucket to mitigate timing correlation
            $now = now();
            $bucketMinute = (int) (floor($now->minute / 5) * 5);
            $bucketAt = $now->copy()->setMinute($bucketMinute)->setSecond(0);

            Vote::create([
                'election_period_id' => $period->id,
                'candidate_id' => $candidate->id,
                'receipt_hash' => $receiptHash,
                'cast_bucket_at' => $bucketAt,
            ]);

            // 5. Log non-identifying audit record (never records candidate_id)
            AuditLogger::log(
                action: 'voter.ballot_cast',
                description: 'Suara sah berhasil direkam untuk pemilih '.$lockedVoter->maskedNim(),
                actorType: 'voter',
                actorIdentifier: $lockedVoter->maskedNim(),
                subjectType: ElectionPeriod::class,
                subjectId: $period->id,
                metadata: ['verification_method' => $lockedSession->verification_method],
                request: $request,
            );

            return $receiptCode;
        });

        // Terminate browser voting session after vote transaction commits
        $this->verificationService->clearBrowserVotingSession($request);

        return [
            'receipt_code' => $receiptCode,
            'election_period' => $voterSession->electionPeriod,
        ];
    }

    public function verifyReceipt(ElectionPeriod $period, string $receiptCode): bool
    {
        $normalized = strtoupper(trim($receiptCode));
        if ($normalized === '') {
            return false;
        }

        return Vote::query()
            ->where('election_period_id', $period->id)
            ->where('receipt_hash', hash('sha256', $normalized))
            ->exists();
    }

    private function generateReceiptCode(): string
    {
        return sprintf(
            'ASA-%s-%s-%s',
            strtoupper(bin2hex(random_bytes(2))),
            strtoupper(bin2hex(random_bytes(2))),
            strtoupper(bin2hex(random_bytes(2)))
        );
    }
}
