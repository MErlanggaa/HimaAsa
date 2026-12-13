@extends('layouts.app')

@section('title', 'Pasangan Calon #' . $candidate->order_number . ' — ' . $election->title)

@section('content')
    <section class="py-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <a href="{{ route('voting.candidates') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#72503A] hover:underline">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Daftar Pasangan Calon
        </a>

        <div class="bg-white rounded-2xl border border-[#C5A46D]/30 overflow-hidden shadow-sm">
            <div class="bg-[#352119] text-white p-6 sm:p-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-[#E0C995]">Pasangan Calon Nomor Urut {{ $candidate->order_number }}</span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold mt-1">{{ $candidate->chair_name }} & {{ $candidate->vice_name }}</h1>
                    @if($candidate->pair_tagline)
                        <p class="text-sm text-teal-300 mt-1">"{{ $candidate->pair_tagline }}"</p>
                    @endif
                </div>

                <button type="button"
                        data-open-vote-modal
                        data-candidate-id="{{ $candidate->id }}"
                        data-candidate-order="Nomor Urut {{ $candidate->order_number }}"
                        data-candidate-names="{{ $candidate->chair_name }} & {{ $candidate->vice_name }}"
                        data-candidate-tagline="{{ $candidate->pair_tagline }}"
                        class="px-6 py-3.5 rounded-xl bg-[#C5A46D] text-[#352119] font-extrabold text-sm hover:bg-amber-300 transition cursor-pointer">
                    PILIH PASANGAN INI
                </button>
            </div>

            <div class="p-6 sm:p-8 space-y-8">
                <div class="grid sm:grid-cols-2 gap-6">
                    <div class="p-5 rounded-2xl bg-[#FAF7F2] border border-[#C5A46D]/30 flex items-center gap-4">
                        <div class="w-20 h-20 rounded-2xl bg-[#F3EBDD] overflow-hidden shrink-0 flex items-center justify-center">
                            @if($candidate->chair_photo_url)
                                <img src="{{ $candidate->chair_photo_url }}" alt="{{ $candidate->chair_name }}" class="w-full h-full object-cover">
                            @else
                                <span class="font-extrabold text-xl text-[#352119]">{{ mb_substr($candidate->chair_name, 0, 2) }}</span>
                            @endif
                        </div>
                        <div>
                            <span class="text-[11px] font-bold uppercase text-[#72503A]">Calon Ketua</span>
                            <h2 class="font-extrabold text-[#352119]">{{ $candidate->chair_name }}</h2>
                            @if($candidate->chair_nim)<p class="text-xs text-[#493025]/80">NIM: {{ $candidate->chair_nim }}</p>@endif
                            @if($candidate->chair_study_program)<p class="text-xs text-[#72503A]">{{ $candidate->chair_study_program }}</p>@endif
                        </div>
                    </div>

                    <div class="p-5 rounded-2xl bg-[#FAF7F2] border border-[#C5A46D]/30 flex items-center gap-4">
                        <div class="w-20 h-20 rounded-2xl bg-[#F3EBDD] overflow-hidden shrink-0 flex items-center justify-center">
                            @if($candidate->vice_photo_url)
                                <img src="{{ $candidate->vice_photo_url }}" alt="{{ $candidate->vice_name }}" class="w-full h-full object-cover">
                            @else
                                <span class="font-extrabold text-xl text-[#352119]">{{ mb_substr($candidate->vice_name, 0, 2) }}</span>
                            @endif
                        </div>
                        <div>
                            <span class="text-[11px] font-bold uppercase text-[#72503A]">Calon Wakil Ketua</span>
                            <h2 class="font-extrabold text-[#352119]">{{ $candidate->vice_name }}</h2>
                            @if($candidate->vice_nim)<p class="text-xs text-[#493025]/80">NIM: {{ $candidate->vice_nim }}</p>@endif
                            @if($candidate->vice_study_program)<p class="text-xs text-[#72503A]">{{ $candidate->vice_study_program }}</p>@endif
                        </div>
                    </div>
                </div>

                @if($candidate->biography)
                    <div>
                        <h3 class="text-lg font-extrabold text-[#352119] mb-2">Profil Singkat Pasangan</h3>
                        <p class="text-sm text-[#493025] leading-relaxed whitespace-pre-line">{{ $candidate->biography }}</p>
                    </div>
                @endif

                <div class="p-6 rounded-2xl bg-blue-50/70 border border-blue-200">
                    <h3 class="text-base font-extrabold text-[#352119] mb-2">Visi</h3>
                    <p class="text-slate-800 leading-relaxed whitespace-pre-line">{{ $candidate->vision }}</p>
                </div>

                <div>
                    <h3 class="text-lg font-extrabold text-[#352119] mb-2">Misi</h3>
                    <div class="text-sm text-[#493025] leading-relaxed whitespace-pre-line">{{ $candidate->mission }}</div>
                </div>

                <div>
                    <h3 class="text-lg font-extrabold text-[#352119] mb-2">Program Kerja Unggulan</h3>
                    <div class="text-sm text-[#493025] leading-relaxed whitespace-pre-line">{{ $candidate->work_programs }}</div>
                </div>
            </div>
        </div>
    </section>

    @include('voting.partials.confirm-modal')
@endsection
