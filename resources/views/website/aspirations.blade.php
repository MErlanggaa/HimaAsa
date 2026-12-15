@extends('layouts.app')

@section('title', 'Aspirasi Mahasiswa — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <x-page-header
        eyebrow="Kanal Suara Mahasiswa"
        title="Aspirasi Mahasiswa"
        description="Kirimkan aspirasi, kritik, atau usulan Anda dan pantau status penanganannya."
    />

    <section class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-7 bg-white rounded-3xl border-2 border-[#352119] shadow-[6px_6px_0px_0px_#352119] p-6 sm:p-9">
            <h2 class="font-display text-2xl font-extrabold text-[#352119] mb-6">Formulir Aspirasi</h2>

            @if(session('aspiration_success'))
                <div class="mb-6 p-4 rounded-2xl bg-[#F3EBDD] border-2 border-[#C5A46D] text-[#352119]">
                    <p class="font-bold text-sm">{{ session('aspiration_success') }}</p>
                    @if(session('aspiration_code'))
                        <p class="text-sm mt-1">Kode Pelacakan Anda: <span class="font-mono font-extrabold">{{ session('aspiration_code') }}</span></p>
                    @endif
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('aspirations.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#493025] mb-1.5">Nama Lengkap</label>
                        <input type="text" name="sender_name" value="{{ old('sender_name') }}" class="w-full rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2.5 text-sm focus:border-[#352119] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#493025] mb-1.5">NIM (Opsional)</label>
                        <input type="text" name="sender_nim" value="{{ old('sender_nim') }}" class="w-full rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2.5 text-sm focus:border-[#352119] focus:outline-none">
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#493025] mb-1.5">Email (Opsional)</label>
                        <input type="email" name="sender_email" value="{{ old('sender_email') }}" class="w-full rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2.5 text-sm focus:border-[#352119] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#493025] mb-1.5">Program Studi</label>
                        <input type="text" name="study_program" value="{{ old('study_program', 'Akuntansi') }}" class="w-full rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2.5 text-sm focus:border-[#352119] focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#493025] mb-1.5">Kategori</label>
                    <select name="category" class="w-full rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2.5 text-sm focus:border-[#352119] focus:outline-none">
                        @foreach(['Akademik', 'Fasilitas', 'Organisasi', 'Kemahasiswaan', 'Lainnya'] as $cat)
                            <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#493025] mb-1.5">Topik / Judul Aspirasi</label>
                    <input type="text" name="subject" required value="{{ old('subject') }}" class="w-full rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2.5 text-sm focus:border-[#352119] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#493025] mb-1.5">Isi Aspirasi</label>
                    <textarea name="message" rows="5" required class="w-full rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2.5 text-sm focus:border-[#352119] focus:outline-none">{{ old('message') }}</textarea>
                </div>
                <label class="inline-flex items-center gap-2 text-xs font-medium text-[#493025] cursor-pointer">
                    <input type="checkbox" name="is_anonymous" value="1" class="rounded border-[#C5A46D]">
                    <span>Kirim secara anonim</span>
                </label>
                <div>
                    <button type="submit" class="px-6 py-3 rounded-full bg-[#352119] text-[#FCF9F3] font-bold text-sm hover:bg-[#493025] transition cursor-pointer">
                        Kirim Aspirasi
                    </button>
                </div>
            </form>
        </div>

        <div class="lg:col-span-5 space-y-8">
            <div class="bg-[#F3EBDD] rounded-3xl border-2 border-[#C5A46D]/35 p-6 sm:p-7 space-y-4">
                <h2 class="font-display text-lg font-extrabold text-[#352119]">Lacak Status Aspirasi</h2>
                <form method="GET" action="{{ route('aspirations.index') }}" class="flex gap-2">
                    <input type="text" name="kode" value="{{ request('kode') }}" placeholder="Kode (ASP-2026-...)" class="flex-1 rounded-xl border-2 border-[#C5A46D]/35 bg-white px-3.5 py-2.5 text-sm focus:border-[#352119] focus:outline-none">
                    <button type="submit" class="px-5 py-2.5 rounded-full bg-[#352119] text-white text-sm font-bold hover:bg-[#493025] transition cursor-pointer">Cek</button>
                </form>

                @if(request()->filled('kode'))
                    @if($tracked)
                        <div class="p-4 rounded-2xl bg-white border-2 border-[#C5A46D]/30 space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-mono font-extrabold text-[#72503A]">{{ $tracked->tracking_code }}</span>
                                <span class="font-extrabold text-[#352119]">{{ $tracked->status->label() }}</span>
                            </div>
                            <h3 class="font-bold text-sm text-[#352119]">{{ $tracked->subject }}</h3>
                            <p class="text-xs text-[#493025]/85">{{ $tracked->message }}</p>
                            @if($tracked->admin_response)
                                <p class="text-xs text-[#352119] pt-2 border-t border-[#F3EBDD]"><strong>Tanggapan:</strong> {{ $tracked->admin_response }}</p>
                            @endif
                        </div>
                    @else
                        <p class="text-sm text-rose-700 font-semibold">Kode pelacakan tidak ditemukan.</p>
                    @endif
                @endif
            </div>

            <div class="space-y-4">
                <h2 class="font-display text-lg font-extrabold text-[#352119]">Aspirasi yang Ditindaklanjuti</h2>
                <div class="divide-y divide-[#C5A46D]/25 border-2 border-[#C5A46D]/30 bg-white rounded-3xl overflow-hidden">
                    @forelse($recentPublic as $item)
                        <div class="p-5 space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-extrabold text-[#72503A]">{{ $item->category }}</span>
                                <span class="font-bold text-[#352119]">{{ $item->status->label() }}</span>
                            </div>
                            <h3 class="font-bold text-sm text-[#352119]">{{ $item->subject }}</h3>
                            @if($item->admin_response)
                                <p class="text-xs text-[#493025]/85">{{ $item->admin_response }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="p-6 text-sm text-[#72503A] text-center">Data akan segera diupdate.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
