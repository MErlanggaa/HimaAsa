@extends('layouts.admin')

@section('title', ($period->exists ? 'Edit' : 'Buat') . ' Periode Pemilihan — Admin HIMA ASA')
@section('page_title', ($period->exists ? 'Edit' : 'Buat') . ' Periode Pemilihan')

@section('content')
    <form action="{{ $period->exists ? route('admin.election.periods.update', $period) : route('admin.election.periods.store') }}"
          method="POST" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 max-w-4xl">
        @csrf
        @if($period->exists) @method('PUT') @endif

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Pemilihan</label>
                <input type="text" name="title" required value="{{ old('title', $period->title) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Label Periode</label>
                <input type="text" name="period_label" required value="{{ old('period_label', $period->period_label) }}" placeholder="2026/2027" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Waktu Mulai</label>
                <input type="datetime-local" name="starts_at" required value="{{ old('starts_at', $period->starts_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Waktu Berakhir</label>
                <input type="datetime-local" name="ends_at" required value="{{ old('ends_at', $period->ends_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Status Pemilihan</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach(['draft' => 'Draft', 'scheduled' => 'Terjadwal', 'active' => 'Sedang Berlangsung (Aktif)', 'paused' => 'Dijeda Sementara', 'closed' => 'Selesai / Ditutup', 'announced' => 'Hasil Diumumkan'] as $k => $lbl)
                        <option value="{{ $k }}" @selected(old('status', $period->status?->value ?? 'draft') === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex flex-wrap gap-6 pt-1 text-sm font-semibold">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_current" value="1" @checked(old('is_current', $period->is_current))>
                <span>Jadikan Periode Utama di Halaman /pemilihan</span>
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="results_published" value="1" @checked(old('results_published', $period->results_published))>
                <span>Publikasikan Hasil Suara di Halaman /pemilihan</span>
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="alternative_verification_enabled" value="1" @checked(old('alternative_verification_enabled', $period->alternative_verification_enabled))>
                <span>Aktifkan Verifikasi Alternatif Panitia</span>
            </label>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Singkat</label>
            <textarea name="description" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $period->description) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Tata Cara Pemilihan</label>
            <textarea name="voting_guide" rows="4" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('voting_guide', $period->voting_guide) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Pengumuman Panitia</label>
            <textarea name="announcement_text" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('announcement_text', $period->announcement_text) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Dokumentasi Prosedur Verifikasi Alternatif (Jika Email Tidak Tersedia)</label>
            <textarea name="alternative_verification_notes" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('alternative_verification_notes', $period->alternative_verification_notes) }}</textarea>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#3E2723] text-white font-bold text-sm">Simpan Periode</button>
            <a href="{{ route('admin.election.periods.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">Batal</a>
        </div>
    </form>
@endsection
