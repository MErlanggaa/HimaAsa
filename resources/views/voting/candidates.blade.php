@extends('layouts.app')

@section('title', 'Pilih Kandidat — ' . $election->title)

@section('content')
    <section class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        {{-- Active Voter Banner --}}
        <div class="bg-[#352119] text-white rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-md">
            <div class="space-y-1">
                <div class="flex items-center gap-2 text-xs text-emerald-300 font-bold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Sesi Pemilih Terverifikasi</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold">{{ $election->title }}</h1>
                <p class="text-xs text-slate-300">
                    Pemilih: <strong>{{ $voter->name }}</strong> ({{ $voter->maskedNim() }}) · {{ $voter->study_program }}
                </p>
            </div>
            <form action="{{ route('voting.logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl bg-white/10 border border-white/20 text-xs font-semibold hover:bg-white/20 transition">
                    Akhiri Sesi
                </button>
            </form>
        </div>

        @if(session('voting_welcome'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-semibold">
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
                <article class="bg-white rounded-2xl border border-[#C5A46D]/30 shadow-sm overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="bg-[#352119] text-white px-6 py-4 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] uppercase tracking-widest text-[#E0C995] font-bold">Pasangan Calon</span>
                                <p class="text-2xl font-extrabold">Nomor Urut {{ $candidate->order_number }}</p>
                            </div>
                            <span class="w-11 h-11 rounded-2xl bg-[#C5A46D] text-[#352119] font-extrabold text-xl flex items-center justify-center">
                                {{ $candidate->order_number }}
                            </span>
                        </div>

                        <div class="p-6 space-y-5">
                            <div class="grid grid-cols-2 gap-3">
                                <div class="text-center space-y-2">
                                    <div class="aspect-square rounded-2xl bg-[#F3EBDD] overflow-hidden flex items-center justify-center border border-[#C5A46D]/30">
                                        @if($candidate->chair_photo_url)
                                            <img src="{{ $candidate->chair_photo_url }}" alt="{{ $candidate->chair_name }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-xl font-extrabold text-[#352119]">{{ mb_substr($candidate->chair_name, 0, 2) }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#72503A]">Calon Ketua</span>
                                        <h2 class="text-sm font-bold text-[#352119]">{{ $candidate->chair_name }}</h2>
                                        @if($candidate->chair_nim)
                                            <p class="text-[11px] text-[#72503A]">{{ $candidate->chair_nim }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="text-center space-y-2">
                                    <div class="aspect-square rounded-2xl bg-[#F3EBDD] overflow-hidden flex items-center justify-center border border-[#C5A46D]/30">
                                        @if($candidate->vice_photo_url)
                                            <img src="{{ $candidate->vice_photo_url }}" alt="{{ $candidate->vice_name }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-xl font-extrabold text-[#352119]">{{ mb_substr($candidate->vice_name, 0, 2) }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#72503A]">Calon Wakil Ketua</span>
                                        <h2 class="text-sm font-bold text-[#352119]">{{ $candidate->vice_name }}</h2>
                                        @if($candidate->vice_nim)
                                            <p class="text-[11px] text-[#72503A]">{{ $candidate->vice_nim }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if($candidate->pair_tagline)
                                <p class="text-xs italic text-center text-[#493025]/80 bg-[#FAF7F2] rounded-xl py-2 px-3">"{{ $candidate->pair_tagline }}"</p>
                            @endif

                            <div class="space-y-3 text-xs text-[#493025]/80">
                                <div>
                                    <h3 class="font-bold text-[#352119] uppercase tracking-wide mb-1">Visi</h3>
                                    <p class="line-clamp-3">{{ $candidate->vision }}</p>
                                </div>
                                <div>
                                    <h3 class="font-bold text-[#352119] uppercase tracking-wide mb-1">Misi Utama</h3>
                                    <p class="line-clamp-3 whitespace-pre-line">{{ $candidate->mission }}</p>
                                </div>
                                <div>
                                    <h3 class="font-bold text-[#352119] uppercase tracking-wide mb-1">Program Kerja Unggulan</h3>
                                    <p class="line-clamp-3 whitespace-pre-line">{{ $candidate->work_programs }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 pt-0 space-y-2.5">
                        <a href="{{ route('voting.candidate.show', $candidate) }}"
                           class="block w-full text-center py-2.5 rounded-xl border border-[#C5A46D]/40 text-xs font-bold text-[#493025] hover:bg-[#FAF7F2] transition">
                            Lihat Detail Profil, Visi, Misi & Proker
                        </a>

                        <button type="button"
                                data-open-vote-modal
                                data-candidate-id="{{ $candidate->id }}"
                                data-candidate-order="Nomor Urut {{ $candidate->order_number }}"
                                data-candidate-names="{{ $candidate->chair_name }} & {{ $candidate->vice_name }}"
                                data-candidate-tagline="{{ $candidate->pair_tagline }}"
                                class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[#352119] to-[#72503A] text-white font-extrabold text-sm shadow-sm hover:opacity-95 transition cursor-pointer">
                            PILIH PASANGAN INI
                        </button>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    @include('voting.partials.confirm-modal')
@endsection
