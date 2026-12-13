<?php

namespace App\Services;

use App\Models\ElectionPeriod;
use App\Models\Voter;
use App\Models\VoterParticipation;
use App\Models\VoterSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class VoterVerificationService
{
    public const SESSION_TOKEN_KEY = 'voting_session_token';
    public const SESSION_PERIOD_KEY = 'voting_period_id';
    public const SESSION_TTL_MINUTES = 25;

    public function verifyIdentityAndStartSession(
        ElectionPeriod $period,
        string $rawNim,
        string $rawName,
        string $rawBatchYear,
        Request $request
    ): VoterSession {
        $nim = $this->normalizeNim($rawNim);
        $name = $this->normalizeText($rawName);
        $batchYear = trim($rawBatchYear);

        $rateKey = 'voter-verify:'.$period->id.':'.$request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 10)) {
            $seconds = RateLimiter::availableIn($rateKey);
            throw ValidationException::withMessages([
                'nim' => "Terlalu banyak percobaan verifikasi. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        $voter = Voter::query()
            ->where('election_period_id', $period->id)
            ->where('nim', $nim)
            ->first();

        if (! $voter) {
            RateLimiter::hit($rateKey, 300);
            throw ValidationException::withMessages([
                'nim' => 'Data NIM tidak ditemukan dalam Daftar Pemilih Tetap periode ini.',
            ]);
        }

        $dbName = $this->normalizeText($voter->name);
        $dbBatch = trim((string) $voter->batch_year);

        if ($dbName !== $name || ($dbBatch !== '' && $dbBatch !== $batchYear)) {
            RateLimiter::hit($rateKey, 300);
            throw ValidationException::withMessages([
                'name' => 'Kombinasi NIM, Nama Lengkap, dan Angkatan tidak cocok dengan data pemilih.',
            ]);
        }

        if (! $voter->is_eligible || $voter->verification_status === 'suspended') {
            throw ValidationException::withMessages([
                'nim' => 'Status NIM Anda saat ini tidak memenuhi syarat untuk memilih pada periode ini.',
            ]);
        }

        if ($voter->has_voted || VoterParticipation::where('election_period_id', $period->id)->where('voter_id', $voter->id)->exists()) {
            throw ValidationException::withMessages([
                'nim' => 'NIM dan Nama ini sudah menggunakan hak pilihnya dan tidak dapat digunakan lagi.',
            ]);
        }

        RateLimiter::clear($rateKey);

        $voter->update([
            'verification_status' => 'identity_verified',
            'verified_at' => now(),
        ]);

        VoterSession::query()
            ->where('voter_id', $voter->id)
            ->where('election_period_id', $period->id)
            ->whereNull('consumed_at')
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);

        $rawToken = bin2hex(random_bytes(32));

        $session = VoterSession::create([
            'voter_id' => $voter->id,
            'election_period_id' => $period->id,
            'token_hash' => $this->hashSecret($rawToken),
            'verification_method' => 'nim_name_batch',
            'ip_hash' => $this->hashSecret($request->ip() ?? ''),
            'user_agent_hash' => $this->hashSecret((string) $request->userAgent()),
            'expires_at' => now()->addMinutes(self::SESSION_TTL_MINUTES),
        ]);

        $request->session()->regenerate();
        $request->session()->put([
            self::SESSION_TOKEN_KEY => $rawToken,
            self::SESSION_PERIOD_KEY => $period->id,
        ]);

        AuditLogger::log(
            action: 'voter.verified',
            description: 'Pemilih '.$voter->maskedNim().' terverifikasi melalui NIM, Nama, dan Angkatan',
            actorType: 'voter',
            actorIdentifier: $voter->maskedNim(),
            subjectType: Voter::class,
            subjectId: $voter->id,
            metadata: ['channel' => 'nim_name_batch'],
            request: $request,
        );

        return $session;
    }

    public function resolveActiveSession(Request $request): ?VoterSession
    {
        $rawToken = $request->session()->get(self::SESSION_TOKEN_KEY);
        $periodId = $request->session()->get(self::SESSION_PERIOD_KEY);

        if (! is_string($rawToken) || $rawToken === '' || ! $periodId) {
            return null;
        }

        $session = VoterSession::query()
            ->with(['voter', 'electionPeriod'])
            ->where('token_hash', $this->hashSecret($rawToken))
            ->where('election_period_id', $periodId)
            ->first();

        if (! $session || ! $session->isActive()) {
            $this->clearBrowserVotingSession($request);

            return null;
        }

        $uaHash = $this->hashSecret((string) $request->userAgent());
        if ($session->user_agent_hash && ! hash_equals($session->user_agent_hash, $uaHash)) {
            $session->update(['revoked_at' => now()]);
            $this->clearBrowserVotingSession($request);

            return null;
        }

        if (! $session->voter || ! $session->voter->is_eligible || $session->voter->has_voted) {
            $session->update(['revoked_at' => now()]);
            $this->clearBrowserVotingSession($request);

            return null;
        }

        if (! $session->electionPeriod || ! $session->electionPeriod->isVotingOpen()) {
            return null;
        }

        return $session;
    }

    public function clearBrowserVotingSession(Request $request): void
    {
        $request->session()->forget([self::SESSION_TOKEN_KEY, self::SESSION_PERIOD_KEY]);
    }

    public function normalizeNim(string $nim): string
    {
        return strtoupper(preg_replace('/\s+/', '', trim($nim)) ?? '');
    }

    private function normalizeText(string $value): string
    {
        return mb_strtolower(preg_replace('/\s+/', ' ', trim($value)) ?? '');
    }

    private function hashSecret(string $value): string
    {
        return hash_hmac('sha256', $value, (string) config('app.key'));
    }
}
