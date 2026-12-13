<?php

namespace App\Http\Controllers\Website;

use App\Enums\AspirationStatus;
use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AspirationController extends Controller
{
    public function index(Request $request): View
    {
        $tracked = null;
        if ($code = $request->string('kode')->toString()) {
            $tracked = Aspiration::query()
                ->where('tracking_code', strtoupper(trim($code)))
                ->first();
        }

        $recentPublic = Aspiration::query()
            ->whereIn('status', [AspirationStatus::Diproses->value, AspirationStatus::Selesai->value])
            ->latest()
            ->take(6)
            ->get();

        return view('website.aspirations', compact('tracked', 'recentPublic'));
    }

    public function store(Request $request): RedirectResponse
    {
        $isAnonymous = $request->boolean('is_anonymous');

        $validated = $request->validate([
            'sender_name' => [$isAnonymous ? 'nullable' : 'required', 'string', 'max:160'],
            'sender_nim' => ['nullable', 'string', 'max:32'],
            'sender_email' => ['nullable', 'email', 'max:160'],
            'study_program' => ['nullable', 'string', 'max:120'],
            'category' => ['required', 'string', 'in:Akademik,Fasilitas,Organisasi,Kemahasiswaan,Lainnya'],
            'subject' => ['required', 'string', 'min:5', 'max:191'],
            'message' => ['required', 'string', 'min:15', 'max:3000'],
        ]);

        $trackingCode = 'ASP-'.now()->format('Y').'-'.strtoupper(Str::random(6));

        Aspiration::create([
            'tracking_code' => $trackingCode,
            'sender_name' => $isAnonymous ? null : ($validated['sender_name'] ?? null),
            'sender_nim' => $isAnonymous ? null : ($validated['sender_nim'] ?? null),
            'sender_email' => $isAnonymous ? null : ($validated['sender_email'] ?? null),
            'study_program' => $validated['study_program'] ?? null,
            'is_anonymous' => $isAnonymous,
            'category' => $validated['category'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => AspirationStatus::Baru,
        ]);

        $redirectTo = $request->input('redirect_to') === 'home'
            ? route('home').'#aspirasi'
            : route('aspirations.index', ['kode' => $trackingCode]);

        return redirect($redirectTo)
            ->with('aspiration_success', 'Aspirasi berhasil dikirim! Simpan kode pelacakan Anda untuk memantau status tindak lanjut.')
            ->with('aspiration_code', $trackingCode);
    }
}
