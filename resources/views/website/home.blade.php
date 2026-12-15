@extends('layouts.app')

@section('title', ($orgSettings['org_name'] ?? 'HIMA ASA') . ' — Accounting Student Association')

@section('content')
    @php
        $logoUrl = !empty($orgSettings['logo_path'])
            ? (str_starts_with($orgSettings['logo_path'], '/') ? $orgSettings['logo_path'] : asset('storage/' . $orgSettings['logo_path']))
            : asset('images/logo-hima-asa.jpg');
        $electionOpen = $currentElection && $currentElection->isVotingOpen();
        $missionLines = collect(preg_split('/\r\n|\r|\n/', (string) ($orgSettings['mission'] ?? '')))->map(fn ($l) => trim($l))->filter();
    @endphp

    {{-- 1. HERO (Split Asymmetric + Circular Emblem + Wave Divider) --}}
    <section class="relative bg-[#FCF9F3] pt-10 pb-20 sm:pt-14 sm:pb-28 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <p class="text-xs sm:text-sm font-extrabold uppercase tracking-[0.16em] text-[#72503A]">
                        {{ $orgSettings['org_full_name'] ?? 'Accounting Student Association — Universitas Media Nusantara Citra' }}
                    </p>

                    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-[#352119] leading-[1.08]">
                        {{ $orgSettings['tagline'] ?? 'Akuntabel dalam Gerak, Berintegritas dalam Karya.' }}
                    </h1>

                    @if(!empty($orgSettings['hero_description']))
                        <p class="text-[#493025]/85 text-base sm:text-lg leading-relaxed max-w-2xl">
                            {{ $orgSettings['hero_description'] }}
                        </p>
                    @endif

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="#tentang" class="px-6 py-3.5 rounded-full bg-[#352119] text-[#FCF9F3] font-bold text-xs sm:text-sm hover:bg-[#493025] transition whitespace-nowrap shadow-sm">
                            Jelajahi HIMA ASA
                        </a>
                        @if($electionOpen)
                            <a href="{{ route('voting.landing') }}" class="px-6 py-3.5 rounded-full bg-[#C5A46D] text-[#352119] font-extrabold text-xs sm:text-sm hover:bg-[#E0C995] transition whitespace-nowrap shadow-sm">
                                Buka E-Voting
                            </a>
                        @elseif($currentElection)
                            <a href="{{ route('voting.landing') }}" class="px-6 py-3.5 rounded-full border-2 border-[#352119]/25 text-[#352119] font-bold text-xs sm:text-sm hover:border-[#352119] hover:bg-[#F3EBDD] transition whitespace-nowrap">
                                Info E-Voting
                            </a>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-5 flex justify-center lg:justify-end">
                    <div class="relative w-64 h-64 sm:w-76 sm:h-76 flex items-center justify-center">
                        <div class="absolute inset-0 rounded-full bg-[#F3EBDD] border-2 border-[#C5A46D]/30"></div>
                        <img src="{{ $logoUrl }}" alt="{{ $orgSettings['org_name'] ?? 'HIMA ASA' }}" width="260" height="260" fetchpriority="high"
                             class="relative w-56 h-56 sm:w-64 sm:h-64 rounded-full object-cover border-4 border-white shadow-xl">

                        <div class="absolute -bottom-3 -left-3 sm:left-0 bg-white border-2 border-[#352119] rounded-2xl px-4 py-3 shadow-[4px_4px_0px_0px_#352119]">
                            <p class="text-[10px] font-extrabold uppercase tracking-widest text-[#72503A]">Kabinet Aktif</p>
                            <p class="font-display text-sm font-extrabold text-[#352119]">{{ $orgSettings['cabinet_name'] ?? 'Kabinet Sinergi Asa' }}</p>
                            <p class="text-[11px] font-semibold text-[#72503A]">Periode {{ $orgSettings['cabinet_period'] ?? '2026/2027' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-0 inset-x-0 leading-none pointer-events-none" aria-hidden="true">
            <svg viewBox="0 0 1440 72" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-10 sm:h-16" preserveAspectRatio="none">
                <path d="M0 32C240 72 480 72 720 40C960 8 1200 8 1440 44V72H0V32Z" fill="#F3EBDD"/>
            </svg>
        </div>
    </section>

    {{-- 2. TENTANG & VISI MISI --}}
    <section id="tentang" class="py-16 lg:py-20 bg-[#F3EBDD]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-6 space-y-5" data-reveal>
                    <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#72503A]">Tentang Kami</p>
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-[#352119]">Profil & Sejarah HIMA ASA</h2>
                    <div class="space-y-4 text-sm sm:text-base text-[#493025] leading-relaxed">
                        <p class="whitespace-pre-line">{{ $orgSettings['about_profile'] ?? '' }}</p>
                        <p class="whitespace-pre-line text-[#493025]/80">{{ Str::limit($orgSettings['about_history'] ?? '', 340) }}</p>
                    </div>
                    <div class="pt-1">
                        <a href="{{ route('about') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border-2 border-[#352119] text-xs font-extrabold text-[#352119] hover:bg-[#352119] hover:text-[#FCF9F3] transition">
                            <span>Baca Profil Lengkap</span>
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6 space-y-6" data-reveal>
                    <div class="bg-[#352119] text-[#FCF9F3] rounded-3xl p-7 sm:p-8 shadow-sm">
                        <p class="text-xs font-extrabold uppercase tracking-widest text-[#E0C995] mb-2">Visi Organisasi</p>
                        <p class="font-display text-xl sm:text-2xl font-bold leading-snug">{{ $orgSettings['vision'] ?? '' }}</p>
                    </div>

                    <div class="bg-white rounded-3xl border-2 border-[#C5A46D]/30 p-6 sm:p-8 shadow-sm">
                        <p class="text-xs font-extrabold uppercase tracking-widest text-[#72503A] mb-5">Misi Strategis</p>
                        <ol class="space-y-4">
                            @foreach($missionLines as $idx => $line)
                                <li class="flex items-start gap-3.5 text-sm text-[#352119]">
                                    <span class="w-7 h-7 rounded-full bg-[#352119] text-[#E0C995] font-mono text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">
                                        {{ $idx + 1 }}
                                    </span>
                                    <span class="leading-relaxed">{{ ltrim($line, "0123456789.- ") }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. KABINET --}}
    <section class="relative py-16 lg:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10" data-reveal>
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#72503A]">Kepengurusan Inti</p>
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-[#352119] mt-1">{{ $orgSettings['cabinet_name'] ?? 'Kabinet Sinergi Asa' }}</h2>
                </div>
                <a href="{{ route('cabinet') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full border-2 border-[#352119]/20 text-xs font-bold text-[#352119] hover:border-[#352119] hover:bg-[#FCF9F3] transition self-start sm:self-auto">
                    <span>Lihat Struktur Lengkap</span>
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6" data-reveal>
                @foreach($coreCabinet as $member)
                    <div class="group bg-[#FCF9F3] border-2 border-[#C5A46D]/25 rounded-3xl p-6 text-center hover:-translate-y-1.5 hover:border-[#352119] transition">
                        <div class="w-36 h-36 mx-auto rounded-full bg-[#F3EBDD] border-2 border-[#C5A46D]/50 overflow-hidden mb-5">
                            @if($member->photo_url)
                                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center font-display text-2xl font-extrabold text-[#352119]">
                                    {{ collect(explode(' ', $member->name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}
                                </div>
                            @endif
                        </div>
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#72503A]">{{ $member->position }}</p>
                        <h3 class="font-display font-extrabold text-base text-[#352119] mt-1">{{ $member->name }}</h3>
                        <p class="text-xs text-[#493025]/75 mt-1">{{ $member->study_program }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if($electionCandidates->isNotEmpty())
        <section class="py-16 lg:py-20 bg-[#FCF9F3] border-y border-[#C5A46D]/25">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#72503A]">Pemira HIMA ASA</p>
                        <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-[#352119] mt-1">Calon Ketua HIMA ASA</h2>
                    </div>
                    <a href="{{ route('voting.landing') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#352119] text-[#FCF9F3] text-xs font-bold hover:bg-[#493025] transition self-start sm:self-auto">
                        <span>Menuju Portal Pemilihan</span>
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </a>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($electionCandidates as $candidate)
                        <div class="bg-white rounded-3xl border-2 border-[#352119] overflow-hidden flex flex-col hover:shadow-[6px_6px_0px_0px_#352119] transition">
                            <div class="bg-[#F3EBDD] text-[#352119] px-6 py-3.5 flex items-center justify-between border-b-2 border-[#352119]">
                                <span class="font-display font-extrabold text-sm">Nomor Urut {{ $candidate->order_number }}</span>
                            </div>
                            <div class="p-6 space-y-5 flex-1">
                                <div class="flex items-center gap-4">
                                    <div class="w-20 h-20 rounded-full bg-[#F3EBDD] border-2 border-[#C5A46D]/50 overflow-hidden shrink-0">
                                        @if($candidate->chair_photo_url)
                                            <img src="{{ $candidate->chair_photo_url }}" alt="{{ $candidate->chair_name }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#72503A]">Calon Ketua HIMA ASA</p>
                                        <p class="font-display font-extrabold text-lg text-[#352119]">{{ $candidate->chair_name }}</p>
                                    </div>
                                </div>
                                <div class="space-y-3 text-xs text-[#493025]/90 pt-4 border-t border-[#C5A46D]/25">
                                    <div>
                                        <p class="font-extrabold text-[#352119] uppercase tracking-wider mb-1">Visi</p>
                                        <div class="rich-content line-clamp-3">{!! $candidate->vision !!}</div>
                                    </div>
                                    <div>
                                        <p class="font-extrabold text-[#352119] uppercase tracking-wider mb-1">Misi</p>
                                        <div class="rich-content line-clamp-3">{!! $candidate->mission !!}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 4. DIVISI --}}
    <section class="py-16 lg:py-20 bg-[#F3EBDD]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10" data-reveal>
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#72503A]">Divisi Organisasi</p>
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-[#352119] mt-1">Bidang Gerak Organisasi</h2>
                </div>
                <a href="{{ route('divisions.index') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full border-2 border-[#352119]/25 bg-white text-xs font-bold text-[#352119] hover:border-[#352119] transition self-start sm:self-auto">
                    <span>Semua Divisi</span>
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6" data-reveal>
                @foreach($divisions as $idx => $division)
                    <a href="{{ route('divisions.show', $division) }}" class="group bg-white rounded-3xl border-2 border-[#352119]/20 p-6 sm:p-7 flex flex-col justify-between hover:border-[#352119] hover:shadow-[6px_6px_0px_0px_#352119] hover:-translate-y-1 transition">
                        <div>
                            <div class="flex items-center justify-between gap-3 mb-4">
                                <span class="w-9 h-9 rounded-2xl bg-[#352119] text-[#E0C995] font-mono text-xs font-extrabold flex items-center justify-center">
                                    0{{ $idx + 1 }}
                                </span>
                                <span class="text-xs font-bold text-[#72503A]">{{ $division->members_count }} Anggota · {{ $division->work_programs_count }} Proker</span>
                            </div>
                            <h3 class="font-display text-xl font-extrabold text-[#352119] group-hover:text-[#72503A] transition">{{ $division->name }}</h3>
                            <p class="text-sm text-[#493025]/85 mt-2 line-clamp-3 leading-relaxed">{{ $division->description }}</p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-[#F3EBDD] flex items-center justify-between text-xs font-extrabold text-[#352119]">
                            <span>Lihat Detail Divisi</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 text-[#72503A] group-hover:translate-x-1 transition"></i>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. PROGRAM KERJA & 6. BERITA --}}
    <section class="py-16 lg:py-20 bg-white border-t border-[#C5A46D]/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-12">
            <div class="lg:col-span-7 space-y-6" data-reveal>
                <div class="flex items-end justify-between border-b-2 border-[#F3EBDD] pb-4">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#72503A]">Program Kerja</p>
                        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#352119] mt-1">Agenda Unggulan</h2>
                    </div>
                    <a href="{{ route('programs.index') }}" class="text-xs font-extrabold text-[#72503A] hover:text-[#352119]">Semua Proker</a>
                </div>

                <div class="grid sm:grid-cols-2 gap-6">
                    @foreach($featuredPrograms as $program)
                        <a href="{{ route('programs.show', $program) }}" class="group rounded-3xl bg-white border-2 border-[#352119] overflow-hidden hover:shadow-[6px_6px_0px_0px_#352119] hover:-translate-y-1 transition flex flex-col">
                            <div class="aspect-4/3 bg-[#F3EBDD] overflow-hidden relative border-b-2 border-[#352119]">
                                @if($program->cover_url)
                                    <img src="{{ $program->cover_url }}" alt="{{ $program->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @endif
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white border border-[#352119]/20 text-[#352119] text-[11px] font-extrabold shadow-xs">{{ $program->statusLabel() }}</span>
                            </div>
                            <div class="p-5 flex-1">
                                <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#72503A]">{{ $program->division?->short_name ?? 'HIMA ASA' }}</p>
                                <h3 class="font-display font-extrabold text-base text-[#352119] mt-1">{{ $program->title }}</h3>
                                <p class="text-xs text-[#493025]/80 mt-2 line-clamp-2 leading-relaxed">{{ $program->summary }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 space-y-6" data-reveal>
                <div class="flex items-end justify-between border-b-2 border-[#F3EBDD] pb-4">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#72503A]">Publikasi</p>
                        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#352119] mt-1">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('news.index') }}" class="text-xs font-extrabold text-[#72503A] hover:text-[#352119]">Semua Berita</a>
                </div>

                <div class="space-y-4">
                    @foreach($latestNews as $post)
                        <a href="{{ route('news.show', $post) }}" class="group flex gap-4 items-start p-4 rounded-3xl bg-[#FCF9F3] border-2 border-[#C5A46D]/25 hover:border-[#352119] transition">
                            @if($post->thumbnail_url)
                                <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" class="w-22 h-22 rounded-2xl object-cover shrink-0 border border-[#C5A46D]/30">
                            @endif
                            <div class="min-w-0">
                                <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#72503A]">{{ $post->category }} · {{ $post->published_at?->format('d M Y') }}</p>
                                <h3 class="font-display font-extrabold text-sm sm:text-base text-[#352119] mt-1 group-hover:text-[#72503A] transition">{{ $post->title }}</h3>
                                <p class="text-xs text-[#493025]/80 mt-1 line-clamp-2">{{ $post->excerpt }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 7. DOKUMENTASI & 8. ASPIRASI --}}
    <section class="py-16 lg:py-20 bg-[#F3EBDD]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div data-reveal>
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#72503A]">Dokumentasi</p>
                        <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-[#352119] mt-1">Galeri Kegiatan</h2>
                    </div>
                    <a href="{{ route('gallery') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full border-2 border-[#352119]/25 bg-white text-xs font-bold text-[#352119] hover:border-[#352119] transition self-start sm:self-auto">
                        <span>Buka Galeri</span>
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </a>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($galleryItems as $idx => $item)
                        <button type="button"
                                data-gallery-item
                                data-image="{{ $item->image_url }}"
                                data-title="{{ $item->title }}"
                                data-category="{{ $item->category }}"
                                data-date="{{ $item->event_date?->format('d M Y') }}"
                                data-caption="{{ $item->caption }}"
                                class="group relative rounded-3xl overflow-hidden border-2 border-[#352119]/20 hover:border-[#352119] bg-[#352119] {{ $idx === 0 ? 'sm:col-span-2' : '' }} h-60 text-left cursor-pointer transition">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#352119]/90 via-[#352119]/25 to-transparent flex flex-col justify-end p-5">
                                <p class="text-[10px] font-extrabold uppercase tracking-widest text-[#E0C995]">{{ $item->category }}</p>
                                <h3 class="font-display font-bold text-sm sm:text-base text-white mt-0.5">{{ $item->title }}</h3>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <div id="aspirasi" class="bg-white rounded-3xl border-2 border-[#352119] shadow-[6px_6px_0px_0px_#352119] p-6 sm:p-10 grid lg:grid-cols-12 gap-8 items-start" data-reveal>
                <div class="lg:col-span-5 space-y-3">
                    <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#72503A]">Aspirasi</p>
                    <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#352119]">Sampaikan Aspirasi Anda</h2>
                    <p class="text-sm text-[#493025]/85 leading-relaxed">
                        Masukan, usulan program kerja, maupun kendala perkuliahan mahasiswa Akuntansi dapat disampaikan langsung melalui formulir ini.
                    </p>
                </div>

                <div class="lg:col-span-7">
                    @if(session('aspiration_success'))
                        <div class="mb-4 p-4 rounded-2xl bg-[#F3EBDD] border border-[#C5A46D] text-[#352119] text-sm font-semibold">
                            {{ session('aspiration_success') }}
                        </div>
                    @endif

                    <form action="{{ route('aspirations.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="redirect_to" value="home">
                        <div class="grid sm:grid-cols-2 gap-4">
                            <input type="text" name="sender_name" value="{{ old('sender_name') }}" placeholder="Nama Lengkap" class="w-full rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2.5 text-sm focus:border-[#352119] focus:outline-none">
                            <input type="text" name="sender_nim" value="{{ old('sender_nim') }}" placeholder="NIM (Opsional)" class="w-full rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2.5 text-sm focus:border-[#352119] focus:outline-none">
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <select name="category" class="w-full rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2.5 text-sm focus:border-[#352119] focus:outline-none">
                                @foreach(['Akademik', 'Fasilitas', 'Organisasi', 'Kemahasiswaan', 'Lainnya'] as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="subject" required value="{{ old('subject') }}" placeholder="Topik Aspirasi" class="w-full rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2.5 text-sm focus:border-[#352119] focus:outline-none">
                        </div>
                        <textarea name="message" rows="3" required placeholder="Tuliskan aspirasi Anda..." class="w-full rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2.5 text-sm focus:border-[#352119] focus:outline-none">{{ old('message') }}</textarea>
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <label class="inline-flex items-center gap-2 text-xs font-medium text-[#493025] cursor-pointer">
                                <input type="checkbox" name="is_anonymous" value="1" class="rounded border-[#C5A46D]">
                                <span>Kirim sebagai Anonim</span>
                            </label>
                            <button type="submit" class="px-6 py-3 rounded-full bg-[#352119] text-[#FCF9F3] font-bold text-sm hover:bg-[#493025] transition cursor-pointer">
                                Kirim Aspirasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
