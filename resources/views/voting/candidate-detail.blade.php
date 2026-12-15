@extends('layouts.app')

@section('title', 'Kandidat #' . $candidate->order_number . ' — ' . $election->title)

@section('content')
    <section class="py-10 sm:py-14 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <a href="{{ route('voting.candidates') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white border-2 border-[#C5A46D]/35 text-xs font-bold text-[#352119] hover:border-[#352119] transition">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Daftar Kandidat
        </a>

        <div class="bg-white rounded-3xl border-2 border-[#352119] shadow-[6px_6px_0px_0px_#352119] overflow-hidden">
            <div class="bg-[#352119] text-white p-6 sm:p-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-[#E0C995]">Kandidat Nomor Urut {{ $candidate->order_number }}</span>
                    <h1 class="font-display text-2xl sm:text-3xl font-extrabold mt-1">{{ $candidate->chair_name }}</h1>
                    @if($candidate->pair_tagline)
                        <p class="text-sm text-[#E0C995] mt-1">"{{ $candidate->pair_tagline }}"</p>
                    @endif
                </div>

                <button type="button"
                        data-open-vote-modal
                        data-candidate-id="{{ $candidate->id }}"
                        data-candidate-order="Nomor Urut {{ $candidate->order_number }}"
                        data-candidate-names="{{ $candidate->chair_name }}"
                        data-candidate-tagline="{{ $candidate->pair_tagline }}"
                        class="px-6 py-3.5 rounded-full bg-[#C5A46D] text-[#352119] font-extrabold text-sm hover:bg-[#E0C995] transition cursor-pointer">
                    PILIH KANDIDAT INI
                </button>
            </div>

            <div class="p-6 sm:p-8 space-y-8">
                <div class="p-5 rounded-3xl bg-[#FCF9F3] border-2 border-[#C5A46D]/30 flex items-center gap-5">
                    <div class="w-24 h-24 rounded-full bg-[#F3EBDD] border-2 border-[#C5A46D]/50 overflow-hidden shrink-0 flex items-center justify-center">
                        @if($candidate->chair_photo_url)
                            <img src="{{ $candidate->chair_photo_url }}" alt="{{ $candidate->chair_name }}" class="w-full h-full object-cover">
                        @else
                            <span class="font-extrabold text-2xl text-[#352119]">{{ mb_substr($candidate->chair_name, 0, 2) }}</span>
                        @endif
                    </div>
                    <div>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#72503A]">Calon Ketua HIMA ASA</span>
                        <h2 class="font-display text-xl font-extrabold text-[#352119]">{{ $candidate->chair_name }}</h2>
                        @if($candidate->chair_nim)<p class="text-xs text-[#493025]/80 mt-0.5">NIM: {{ $candidate->chair_nim }}</p>@endif
                        @if($candidate->chair_study_program)<p class="text-xs text-[#72503A] font-semibold">{{ $candidate->chair_study_program }}</p>@endif
                    </div>
                </div>

                @if($candidate->biography)
                    <div>
                        <h3 class="font-display text-lg font-extrabold text-[#352119] mb-2">Profil Singkat</h3>
                        <p class="text-sm text-[#493025] leading-relaxed whitespace-pre-line">{{ $candidate->biography }}</p>
                    </div>
                @endif

                <div class="p-6 rounded-3xl bg-[#F3EBDD] border-2 border-[#C5A46D]/40">
                    <h3 class="font-display text-base font-extrabold text-[#352119] mb-2">Visi</h3>
                    <div class="text-[#352119] leading-relaxed rich-content">{!! $candidate->vision !!}</div>
                </div>

                <div>
                    <h3 class="font-display text-lg font-extrabold text-[#352119] mb-2">Misi</h3>
                    <div class="text-sm text-[#493025] leading-relaxed rich-content">{!! $candidate->mission !!}</div>
                </div>

                @if(filled(trim(strip_tags((string) $candidate->work_programs))))
                    <div>
                        <h3 class="font-display text-lg font-extrabold text-[#352119] mb-2">Program Kerja Unggulan</h3>
                        <div class="text-sm text-[#493025] leading-relaxed rich-content">{!! $candidate->work_programs !!}</div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @include('voting.partials.confirm-modal')
@endsection
