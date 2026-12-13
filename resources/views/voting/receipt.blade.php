@extends('layouts.app')

@section('title', 'Suara Berhasil Direkam — HIMA ASA')

@section('content')
    <section class="py-16 max-w-lg mx-auto px-4 sm:px-6">
        <div class="bg-white rounded-2xl border border-stone-200 p-8 text-center space-y-5">
            <div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto">
                <i data-lucide="check" class="w-7 h-7"></i>
            </div>

            <div class="space-y-2">
                <h1 class="text-2xl font-extrabold text-[#352119]">Suara Anda Berhasil Direkam</h1>
                <p class="text-sm text-stone-600">
                    Terima kasih telah berpartisipasi dalam <strong>{{ $electionTitle }}</strong>.
                </p>
                <p class="text-xs text-stone-400">Dicatat pada {{ $castTimestamp }}</p>
            </div>

            <div class="p-4 rounded-xl bg-[#FAF7F2] border border-stone-200 text-xs text-stone-600">
                Hak pilih Anda telah digunakan dan sesi pemilihan otomatis ditutup. Pilihan Anda tersimpan secara rahasia tanpa terhubung dengan identitas NIM.
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <a href="{{ route('voting.landing') }}" class="flex-1 py-2.5 rounded-xl bg-[#352119] text-white text-sm font-bold hover:bg-[#493025]">
                    Halaman Pemilihan
                </a>
                <a href="{{ route('home') }}" class="flex-1 py-2.5 rounded-xl border border-stone-300 text-stone-700 text-sm font-semibold hover:bg-stone-50">
                    Beranda HIMA ASA
                </a>
            </div>
        </div>
    </section>
@endsection
