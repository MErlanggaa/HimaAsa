@extends('layouts.app')

@section('title', 'Pilih Kandidat — ' . $election->title)

@section('content')
    <section class="py-10 sm:py-14 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        {{-- Active Voter Banner --}}
        <div class="bg-[#352119] text-[#FCF9F3] rounded-3xl p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-2 border-[#352119]">
            <div class="space-y-1">
                <div class="flex items-center gap-2 text-xs text-[#E0C995] font-extrabold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-[#C5A46D]"></span>
                    <span>Sesi Pemilih Terverifikasi</span>
                </div>
                <h1 class="font-display text-xl sm:text-2xl font-extrabold text-white">{{ $election->title }}</h1>
                <p class="text-xs text-[#F3EBDD]/80">
                    Pemilih: <strong>{{ $voter->name }}</strong> ({{ $voter->maskedNim() }}) · {{ $voter->study_program }}
                </p>
            </div>
            <form action="{{ route('voting.logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-5 py-2.5 rounded-full bg-[#493025] border border-[#C5A46D]/40 text-xs font-bold text-[#E0C995] hover:bg-[#C5A46D] hover:text-[#352119] transition cursor-pointer">
                    Akhiri Sesi
                </button>
            </form>
        </div>

        @if(session('voting_welcome'))
            <div class="p-4 rounded-2xl bg-[#F3EBDD] border-2 border-[#C5A46D] text-[#352119] text-sm font-semibold">
                {{ session('voting_welcome') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($candidates as $candidate)
                <article class="bg-white rounded-3xl border-2 border-[#352119] shadow-[6px_6px_0px_0px_#352119] overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="bg-[#F3EBDD] text-[#352119] px-6 py-4 flex items-center justify-between border-b-2 border-[#352119]">
                            <div>
                                <span class="text-[11px] uppercase tracking-widest text-[#72503A] font-extrabold">Kandidat Ketua</span>
                                <p class="font-display text-xl font-extrabold">Nomor Urut {{ $candidate->order_number }}</p>
                            </div>
                            <span class="w-10 h-10 rounded-full bg-[#352119] text-[#E0C995] font-extrabold text-lg flex items-center justify-center">
                                {{ $candidate->order_number }}
                            </span>
                        </div>

                        <div class="p-6 space-y-5">
                            <div class="text-center space-y-3">
                                <div class="w-32 h-32 mx-auto rounded-full bg-[#F3EBDD] overflow-hidden flex items-center justify-center border-2 border-[#C5A46D]/50">
                                    @if($candidate->chair_photo_url)
                                        <img src="{{ $candidate->chair_photo_url }}" alt="{{ $candidate->chair_name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-2xl font-extrabold text-[#352119]">{{ mb_substr($candidate->chair_name, 0, 2) }}</span>
                                    @endif
                                </div>
                                <div>
                                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#72503A]">Calon Ketua HIMA ASA</span>
                                    <h2 class="font-display text-lg font-extrabold text-[#352119] mt-0.5">{{ $candidate->chair_name }}</h2>
                                    @if($candidate->chair_nim)
                                        <p class="text-xs text-[#72503A]">{{ $candidate->chair_nim }}</p>
                                    @endif
                                </div>
                            </div>

                            @if($candidate->pair_tagline)
                                <p class="text-xs italic text-center text-[#493025]/85 bg-[#FCF9F3] rounded-2xl py-2.5 px-3 border border-[#C5A46D]/25">"{{ $candidate->pair_tagline }}"</p>
                            @endif

                            <div class="space-y-3 text-xs text-[#493025]/85 pt-2 border-t border-[#F3EBDD]">
                                <div>
                                    <h3 class="font-extrabold text-[#352119] uppercase tracking-wide mb-1">Visi</h3>
                                    <div class="rich-content line-clamp-3">{!! $candidate->vision !!}</div>
                                </div>
                                <div>
                                    <h3 class="font-extrabold text-[#352119] uppercase tracking-wide mb-1">Misi Utama</h3>
                                    <div class="rich-content line-clamp-3">{!! $candidate->mission !!}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 pt-0 space-y-2.5">
                        <a href="{{ route('voting.candidate.show', $candidate) }}"
                           class="block w-full text-center py-2.5 rounded-full border-2 border-[#352119]/25 text-xs font-bold text-[#352119] hover:border-[#352119] hover:bg-[#FCF9F3] transition">
                            Lihat Detail Profil, Visi, Misi & Proker
                        </a>

                        <button type="button"
                                data-open-vote-modal
                                data-candidate-id="{{ $candidate->id }}"
                                data-candidate-order="Nomor Urut {{ $candidate->order_number }}"
                                data-candidate-names="{{ $candidate->chair_name }}"
                                data-candidate-tagline="{{ $candidate->pair_tagline }}"
                                class="w-full py-3.5 rounded-full bg-[#352119] text-[#FCF9F3] font-extrabold text-sm hover:bg-[#493025] transition cursor-pointer">
                            PILIH KANDIDAT INI
                        </button>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    @include('voting.partials.confirm-modal')
@endsection
