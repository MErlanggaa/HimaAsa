@extends('layouts.app')

@section('title', 'Verifikasi Pemilih — E-Voting HIMA ASA')

@section('content')
    <x-page-header
        eyebrow="Portal E-Voting"
        title="Verifikasi Data Pemilih"
        description="Masukkan NIM/NIDN, Nama Lengkap, dan Angkatan sesuai daftar pemilih. Data yang sudah digunakan tidak dapat dipakai kembali."
    >
        <x-slot:actions>
            <a href="{{ route('voting.landing') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-white border-2 border-[#C5A46D]/40 text-xs font-bold text-[#352119] hover:border-[#352119] transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Portal Pemilihan
            </a>
        </x-slot:actions>
    </x-page-header>

    <section class="py-12 sm:py-16 max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(! $election || ! $election->isVotingOpen())
            <div class="bg-[#F3EBDD] border-2 border-[#C5A46D]/50 rounded-3xl p-8 text-center space-y-3">
                <i data-lucide="clock" class="w-10 h-10 text-[#72503A] mx-auto"></i>
                <h2 class="font-display text-lg font-extrabold text-[#352119]">Pemungutan Suara Belum Aktif</h2>
                <p class="text-sm text-[#493025]">
                    @if($election)
                        Status saat ini: <strong>{{ $election->status->label() }}</strong>
                        ({{ $election->starts_at->format('d M Y H:i') }} - {{ $election->ends_at->format('d M Y H:i') }} WIB).
                    @else
                        Belum ada periode pemilihan yang sedang berlangsung.
                    @endif
                </p>
            </div>
        @else
            @if($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-3xl border-2 border-[#352119] shadow-[6px_6px_0px_0px_#352119] p-6 sm:p-8 space-y-5">
                <form action="{{ route('voting.confirm') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-[#493025] mb-1.5">NIM / NIDN</label>
                        <input type="text" name="nim" required value="{{ old('nim') }}" placeholder="Contoh: 2401101"
                               class="w-full rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2.5 text-sm uppercase focus:border-[#352119] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#493025] mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" required value="{{ old('name') }}" placeholder="Nama lengkap sesuai daftar pemilih"
                               class="w-full rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2.5 text-sm focus:border-[#352119] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#493025] mb-1.5">Angkatan / Status</label>
                        <select name="batch_year" required
                                class="w-full rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2.5 text-sm focus:border-[#352119] focus:outline-none">
                            <option value="">Pilih Angkatan / Status</option>
                            @foreach($batchYears as $year)
                                <option value="{{ $year }}" @selected(old('batch_year') == $year)>{{ $year === 'Dosen' ? 'Dosen / Staf' : $year }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-full bg-[#352119] text-[#FCF9F3] font-bold text-sm hover:bg-[#493025] transition cursor-pointer">
                        Masuk ke Halaman Kandidat
                    </button>
                </form>
            </div>
        @endif
    </section>
@endsection
