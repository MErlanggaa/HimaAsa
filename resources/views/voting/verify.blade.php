@extends('layouts.app')

@section('title', 'Verifikasi Pemilih — E-Voting HIMA ASA')

@section('content')
    <section class="py-12 lg:py-16 max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 text-center space-y-2">
            <a href="{{ route('voting.landing') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#72503A] hover:underline">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Portal Pemilihan
            </a>
            <h1 class="text-3xl font-extrabold text-[#352119]">Verifikasi Data Pemilih</h1>
            <p class="text-sm text-stone-600">
                Masukkan NIM, Nama Lengkap, dan Angkatan sesuai data mahasiswa yang terdaftar. Data yang sudah digunakan untuk memilih tidak dapat dipakai kembali.
            </p>
        </div>

        @if(! $election || ! $election->isVotingOpen())
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-8 text-center space-y-3">
                <i data-lucide="clock" class="w-10 h-10 text-amber-700 mx-auto"></i>
                <h2 class="text-lg font-extrabold text-amber-950">Pemungutan Suara Belum Aktif</h2>
                <p class="text-sm text-amber-900">
                    @if($election)
                        Status saat ini: <strong>{{ $election->status->label() }}</strong>
                        ({{ $election->starts_at->format('d M Y H:i') }} — {{ $election->ends_at->format('d M Y H:i') }} WIB).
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

            <div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 shadow-xs space-y-5">
                <form action="{{ route('voting.confirm') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">NIM / NIDN</label>
                        <input type="text" name="nim" required value="{{ old('nim') }}" placeholder="Contoh: 2401101"
                               class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm uppercase focus:outline-none focus:ring-2 focus:ring-[#72503A]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" required value="{{ old('name') }}" placeholder="Nama lengkap sesuai daftar pemilih"
                               class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#72503A]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Angkatan / Status</label>
                        <select name="batch_year" required
                                class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#72503A]">
                            <option value="">Pilih Angkatan / Status</option>
                            @foreach($batchYears as $year)
                                <option value="{{ $year }}" @selected(old('batch_year') == $year)>{{ $year === 'Dosen' ? 'Dosen / Staf' : $year }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl bg-[#352119] text-white font-bold text-sm hover:bg-[#493025] transition cursor-pointer">
                        Masuk ke Halaman Kandidat
                    </button>
                </form>
            </div>
        @endif
    </section>
@endsection
