<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AspirationStatus;
use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AspirationController extends Controller
{
    public function index(Request $request): View
    {
        $aspirations = Aspiration::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $messages = ContactMessage::query()->latest()->take(20)->get();

        return view('admin.website.aspirations.index', compact('aspirations', 'messages'));
    }

    public function update(Request $request, Aspiration $aspiration): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,diproses,selesai,ditolak'],
            'admin_response' => ['nullable', 'string', 'max:2000'],
        ]);

        $aspiration->update([
            'status' => AspirationStatus::from($validated['status']),
            'admin_response' => $validated['admin_response'] ?? null,
            'responded_by' => $request->user()->id,
            'responded_at' => now(),
        ]);

        return back()->with('success', 'Status dan tanggapan aspirasi berhasil diperbarui.');
    }

    public function updateMessage(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:unread,read,replied'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $contactMessage->update($validated);

        return back()->with('success', 'Status pesan kontak berhasil diperbarui.');
    }
}
