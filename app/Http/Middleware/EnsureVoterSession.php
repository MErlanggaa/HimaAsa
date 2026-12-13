<?php

namespace App\Http\Middleware;

use App\Services\VoterVerificationService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureVoterSession
{
    public function __construct(
        private readonly VoterVerificationService $verificationService,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $voterSession = $this->verificationService->resolveActiveSession($request);

        if (! $voterSession) {
            return redirect()->route('voting.verify')
                ->withErrors(['nim' => 'Sesi pemilihan tidak ditemukan atau sudah berakhir. Silakan verifikasi NIM Anda terlebih dahulu.']);
        }

        $request->attributes->set('voter_session', $voterSession);

        return $next($request);
    }
}
