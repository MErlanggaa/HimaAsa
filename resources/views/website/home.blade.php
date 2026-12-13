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

    {{-- 1. HERO: Clean Deep Chocolate & Champagne Gold (No stock grid, no blur orbs, no pill eyebrow) --}}
    <section class="bg-[#352119] text-[#FCF9F3] border-b border-[#C5A46D]/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-22">
            <div class="grid lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-5" data-reveal>
                    <p class="text-xs font-bold uppercase tracking-widest text-[#E0C995]">
                        {{ $orgSettings['org_full_name'] ?? 'Accounting Student Association — Universitas Media Nusantara Citra' }}
                    </p>

                    <h1 class="font-display text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-[1.08]">
                        {{ $orgSettings['tagline'] ?? 'Akuntabel dalam Gerak, Berintegritas dalam Karya.' }}
                    </h1>

                    <p class="text-[#F3EBDD]/85 text-base sm:text-lg leading-relaxed max-w-2xl">
                        {{ $orgSettings['hero_description'] ?? '' }}
                    </p>

                    <div class="flex items-center gap-3 pt-2">
                        <a href="#tentang" class="px-5 py-3 rounded-xl bg-[#FCF9F3] text-[#352119] font-bold text-xs sm:text-sm hover:bg-[#F3EBDD] transition whitespace-nowrap">
                            Tentang HIMA ASA
                        </a>
                        @if($electionOpen)
                            <a href="{{ route('voting.landing') }}" class="px-5 py-3 rounded-xl bg-[#C5A46D] text-[#352119] font-extrabold text-xs sm:text-sm hover:bg-[#E0C995] transition whitespace-nowrap">
                                Buka E-Voting
                            </a>
                        @elseif($currentElection)
                            <a href="{{ route('voting.landing') }}" class="px-5 py-3 rounded-xl border border-[#C5A46D]/60 text-[#E0C995] font-semibold text-xs sm:text-sm hover:bg-[#493025] transition whitespace-nowrap">
                                Info E-Voting
                            </a>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-5 grid grid-cols-2 gap-4" data-reveal>
                    <div class="col-span-2 bg-[#493025] border border-[#C5A46D]/35 rounded-2xl p-5 flex items-center gap-4">
                        <img src="{{ $logoUrl }}" alt="HIMA ASA" class="w-16 h-16 rounded-full object-cover ring-2 ring-[#C5A46D] shrink-0">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-widest text-[#E0C995]">Kabinet Aktif</p>
                            <h2 class="font-display text-lg font-extrabold text-white">{{ $orgSettings['cabinet_name'] ?? 'Kabinet Sinergi Asa' }}</h2>
                            <p class="text-xs text-[#F3EBDD]/70">Periode {{ $orgSettings['cabinet_period'] ?? '2026/2027' }}</p>
                        </div>
                    </div>

                    <div class="bg-[#493025] border border-[#C5A46D]/25 rounded-2xl p-5">
                        <p class="font-display text-3xl font-extrabold text-[#E0C995]">{{ $divisions->count() }}</p>
                        <p class="text-xs text-[#F3EBDD]/75 mt-1">Divisi Strategis</p>
                    </div>

                    <div class="bg-[#493025] border border-[#C5A46D]/25 rounded-2xl p-5">
                        <p class="font-display text-3xl font-extrabold text-white">{{ $featuredPrograms->count() }}+</p>
                        <p class="text-xs text-[#F3EBDD]/75 mt-1">Program Kerja</p>
                    </div>

                    @if($currentElection)
                        <a href="{{ route('voting.landing') }}" class="col-span-2 bg-[#2A1814] border border-[#C5A46D]/45 hover:border-[#E0C995] transition rounded-2xl p-5 block">
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-bold text-[#E0C995] uppercase tracking-wider">Pemira HIMA ASA</span>
                                <span class="text-[#F3EBDD]/80 font-semibold">{{ $currentElection->status->label() }}</span>
                            </div>
                            <p class="text-sm font-bold text-white">{{ $currentElection->title }}</p>
                            <p class="text-xs text-[#F3EBDD]/60 mt-1">{{ $currentElection->starts_at->format('d M Y') }} – {{ $currentElection->ends_at->format('d M Y') }}</p>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- 2. TENTANG & VISI MISI (Flat hierarchy, no nested boxes, no decorative left stripe) --}}
    <section id="tentang" class="py-16 lg:py-22 bg-[#FCF9F3] border-b border-[#C5A46D]/25">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-6 space-y-5" data-reveal>
                    <p class="text-xs font-bold uppercase tracking-widest text-[#72503A]">Tentang Kami</p>
                    <h2 class="font-display text-3xl font-extrabold text-[#352119]">Profil & Sejarah HIMA ASA</h2>
                    <div class="space-y-4 text-sm sm:text-base text-[#493025]/90 leading-relaxed">
                        <p class="whitespace-pre-line">{{ $orgSettings['about_profile'] ?? '' }}</p>
                        <p class="whitespace-pre-line text-[#493025]/75">{{ Str::limit($orgSettings['about_history'] ?? '', 360) }}</p>
                    </div>
                    <a href="{{ route('about') }}" class="inline-block text-xs font-bold uppercase tracking-wider text-[#72503A] border-b border-[#C5A46D] pb-0.5 hover:text-[#352119]">
                        Baca Profil Lengkap
                    </a>
                </div>

                <div class="lg:col-span-6 space-y-6" data-reveal>
                    <div class="bg-[#352119] text-[#FCF9F3] rounded-2xl p-7">
                        <p class="text-xs font-bold uppercase tracking-widest text-[#E0C995] mb-2">Visi Organisasi</p>
                        <p class="font-display text-xl font-bold leading-snug">{{ $orgSettings['vision'] ?? '' }}</p>
                    </div>

                    <div class="bg-[#F3EBDD] rounded-2xl p-6 sm:p-7">
                        <p class="text-xs font-bold uppercase tracking-widest text-[#72503A] mb-4">Misi Strategis</p>
                        <ol class="space-y-3 divide-y divide-[#C5A46D]/25">
                            @foreach($missionLines as $idx => $line)
                                <li class="flex items-start gap-3 text-sm text-[#352119] pt-3 first:pt-0">
                                    <span class="font-mono text-xs font-bold text-[#72503A] pt-0.5">0{{ $idx + 1 }}</span>
                                    <span>{{ ltrim($line, "0123456789.- ") }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. KABINET --}}
    <section class="py-16 lg:py-20 bg-[#352119] text-[#FCF9F3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10 pb-5 border-b border-[#493025]" data-reveal>
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-[#C5A46D]">Kepengurusan</p>
                    <h2 class="font-display text-3xl font-extrabold text-white mt-1">{{ $orgSettings['cabinet_name'] ?? 'Kabinet Sinergi Asa' }}</h2>
                </div>
                <a href="{{ route('cabinet') }}" class="text-xs font-bold uppercase tracking-wider text-[#E0C995] hover:text-white">
                    Lihat Struktur Lengkap
                </a>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6" data-reveal>
                @foreach($coreCabinet as $member)
                    <div class="group border border-[#C5A46D]/25 bg-[#493025] rounded-2xl overflow-hidden">
                        <div class="aspect-4/3 bg-[#2A1814] overflow-hidden">
                            @if($member->photo_url)
                                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @endif
                        </div>
                        <div class="p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#E0C995]">{{ $member->position }}</p>
                            <h3 class="font-display font-bold text-base text-white mt-0.5">{{ $member->name }}</h3>
                            <p class="text-xs text-[#F3EBDD]/70 mt-0.5">{{ $member->study_program }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if($electionCandidates->isNotEmpty())
        <section class="py-16 lg:py-20 bg-[#FCF9F3] border-b border-[#C5A46D]/25">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-[#72503A]">Pemira HIMA ASA</p>
                        <h2 class="font-display text-3xl font-extrabold text-[#352119] mt-1">Pasangan Calon Ketua & Wakil Ketua</h2>
                    </div>
                    <a href="{{ route('voting.landing') }}" class="text-xs font-bold uppercase tracking-wider text-[#72503A] hover:text-[#352119]">
                        Menuju Portal Pemilihan
                    </a>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($electionCandidates as $candidate)
                        <div class="bg-white rounded-2xl border border-[#C5A46D]/35 overflow-hidden flex flex-col">
                            <div class="bg-[#352119] text-white px-5 py-3 flex items-center justify-between">
                                <span class="font-display font-bold text-sm">Pasangan Calon #{{ $candidate->order_number }}</span>
                            </div>
                            <div class="p-5 space-y-4 flex-1">
                                <div class="grid grid-cols-2 gap-3 text-center text-xs">
                                    <div>
                                        <div class="aspect-square rounded-xl bg-[#F3EBDD] overflow-hidden mb-2">
                                            @if($candidate->chair_photo_url)
                                                <img src="{{ $candidate->chair_photo_url }}" alt="{{ $candidate->chair_name }}" class="w-full h-full object-cover">
                                            @endif
                                        </div>
                                        <p class="font-bold text-[#352119]">{{ $candidate->chair_name }}</p>
                                        <p class="text-[#72503A]">Calon Ketua</p>
                                    </div>
                                    <div>
                                        <div class="aspect-square rounded-xl bg-[#F3EBDD] overflow-hidden mb-2">
                                            @if($candidate->vice_photo_url)
                                                <img src="{{ $candidate->vice_photo_url }}" alt="{{ $candidate->vice_name }}" class="w-full h-full object-cover">
                                            @endif
                                        </div>
                                        <p class="font-bold text-[#352119]">{{ $candidate->vice_name }}</p>
                                        <p class="text-[#72503A]">Calon Wakil</p>
                                    </div>
                                </div>
                                <div class="space-y-2 text-xs text-[#493025]/85 pt-2 border-t border-[#F3EBDD]">
                                    <div>
                                        <p class="font-bold text-[#352119]">Visi:</p>
                                        <div class="rich-content line-clamp-3">{!! $candidate->vision !!}</div>
                                    </div>
                                    <div>
                                        <p class="font-bold text-[#352119]">Misi:</p>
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

    {{-- 4. DIVISI (Clean Directory List, distinct from Kabinet cards) --}}
    <section class="py-16 lg:py-20 bg-[#F3EBDD] border-b border-[#C5A46D]/25">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10" data-reveal>
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-[#72503A]">Divisi</p>
                    <h2 class="font-display text-3xl font-extrabold text-[#352119] mt-1">Bidang Gerak Organisasi</h2>
                </div>
                <a href="{{ route('divisions.index') }}" class="text-xs font-bold uppercase tracking-wider text-[#72503A] hover:text-[#352119]">
                    Semua Divisi
                </a>
            </div>

            <div class="divide-y divide-[#C5A46D]/30 border-y border-[#C5A46D]/30 bg-[#FCF9F3] rounded-2xl" data-reveal>
                @foreach($divisions as $idx => $division)
                    <a href="{{ route('divisions.show', $division) }}" class="group flex flex-col md:flex-row md:items-center justify-between gap-4 p-5 sm:p-6 hover:bg-white transition">
                        <div class="flex items-start gap-4">
                            <span class="font-mono text-xs font-bold text-[#72503A] pt-1">0{{ $idx + 1 }}</span>
                            <div>
                                <h3 class="font-display text-lg font-bold text-[#352119] group-hover:text-[#72503A]">{{ $division->name }}</h3>
                                <p class="text-sm text-[#493025]/80 mt-1 max-w-2xl">{{ $division->description }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 text-xs font-semibold text-[#72503A] shrink-0 pl-8 md:pl-0">
                            <span>{{ $division->members_count }} Anggota</span>
                            <span>·</span>
                            <span>{{ $division->work_programs_count }} Proker</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. PROGRAM KERJA & 6. BERITA --}}
    <section class="py-16 lg:py-20 bg-[#FCF9F3] border-b border-[#C5A46D]/25">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-10">
            <div class="lg:col-span-7 space-y-6" data-reveal>
                <div class="flex items-end justify-between border-b border-[#C5A46D]/30 pb-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-[#72503A]">Program Kerja</p>
                        <h2 class="font-display text-2xl font-extrabold text-[#352119] mt-1">Agenda Unggulan</h2>
                    </div>
                    <a href="{{ route('programs.index') }}" class="text-xs font-bold text-[#72503A] hover:text-[#352119]">Semua Proker</a>
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    @foreach($featuredPrograms as $program)
                        <a href="{{ route('programs.show', $program) }}" class="group rounded-2xl bg-white border border-[#C5A46D]/30 overflow-hidden hover:border-[#352119] transition flex flex-col">
                            @if($program->cover_url)
                                <div class="h-36 bg-[#352119] overflow-hidden relative">
                                    <img src="{{ $program->cover_url }}" alt="{{ $program->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded bg-[#352119]/90 text-[#E0C995] text-[10px] font-bold">{{ $program->statusLabel() }}</span>
                                </div>
                            @endif
                            <div class="p-4 flex-1">
                                <p class="text-[11px] font-bold uppercase text-[#72503A]">{{ $program->division?->short_name ?? 'HIMA ASA' }}</p>
                                <h3 class="font-display font-bold text-sm text-[#352119] mt-1">{{ $program->title }}</h3>
                                <p class="text-xs text-[#493025]/75 mt-1 line-clamp-2">{{ $program->summary }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 space-y-6" data-reveal>
                <div class="flex items-end justify-between border-b border-[#C5A46D]/30 pb-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-[#72503A]">Publikasi</p>
                        <h2 class="font-display text-2xl font-extrabold text-[#352119] mt-1">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('news.index') }}" class="text-xs font-bold text-[#72503A] hover:text-[#352119]">Semua Berita</a>
                </div>

                <div class="space-y-4">
                    @foreach($latestNews as $post)
                        <a href="{{ route('news.show', $post) }}" class="flex gap-4 items-start p-4 rounded-2xl bg-white border border-[#C5A46D]/30 hover:border-[#352119] transition">
                            @if($post->thumbnail_url)
                                <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" class="w-20 h-20 rounded-xl object-cover shrink-0">
                            @endif
                            <div class="min-w-0">
                                <p class="text-[11px] font-bold uppercase text-[#72503A]">{{ $post->category }} · {{ $post->published_at?->format('d M Y') }}</p>
                                <h3 class="font-display font-bold text-sm text-[#352119] mt-0.5">{{ $post->title }}</h3>
                                <p class="text-xs text-[#493025]/75 mt-1 line-clamp-2">{{ $post->excerpt }}</p>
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
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-[#72503A]">Dokumentasi</p>
                        <h2 class="font-display text-3xl font-extrabold text-[#352119] mt-1">Galeri Kegiatan</h2>
                    </div>
                    <a href="{{ route('gallery') }}" class="text-xs font-bold uppercase tracking-wider text-[#72503A] hover:text-[#352119]">Buka Galeri</a>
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
                                class="group relative rounded-2xl overflow-hidden border border-[#C5A46D]/35 bg-[#352119] {{ $idx === 0 ? 'sm:col-span-2' : '' }} h-56 text-left cursor-pointer">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#352119]/90 via-[#352119]/20 to-transparent flex flex-col justify-end p-5">
                                <p class="text-[10px] font-bold uppercase tracking-widest text-[#E0C995]">{{ $item->category }}</p>
                                <h3 class="font-display font-bold text-sm text-white mt-0.5">{{ $item->title }}</h3>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <div id="aspirasi" class="bg-[#FCF9F3] rounded-2xl border border-[#C5A46D]/40 p-6 sm:p-10 grid lg:grid-cols-12 gap-8 items-start" data-reveal>
                <div class="lg:col-span-5 space-y-3">
                    <p class="text-xs font-bold uppercase tracking-widest text-[#72503A]">Aspirasi</p>
                    <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#352119]">Sampaikan Aspirasi Anda</h2>
                    <p class="text-sm text-[#493025]/80 leading-relaxed">
                        Masukan, usulan program kerja, maupun kendala perkuliahan mahasiswa Akuntansi dapat disampaikan langsung melalui formulir ini.
                    </p>
                </div>

                <div class="lg:col-span-7">
                    @if(session('aspiration_success'))
                        <div class="mb-4 p-4 rounded-xl bg-white border border-[#C5A46D] text-[#352119] text-sm font-semibold">
                            {{ session('aspiration_success') }}
                        </div>
                    @endif

                    <form action="{{ route('aspirations.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="redirect_to" value="home">
                        <div class="grid sm:grid-cols-2 gap-4">
                            <input type="text" name="sender_name" value="{{ old('sender_name') }}" placeholder="Nama Lengkap" class="w-full rounded-xl border border-[#C5A46D]/40 bg-white px-3.5 py-2.5 text-sm">
                            <input type="text" name="sender_nim" value="{{ old('sender_nim') }}" placeholder="NIM (Opsional)" class="w-full rounded-xl border border-[#C5A46D]/40 bg-white px-3.5 py-2.5 text-sm">
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <select name="category" class="w-full rounded-xl border border-[#C5A46D]/40 bg-white px-3.5 py-2.5 text-sm">
                                @foreach(['Akademik', 'Fasilitas', 'Organisasi', 'Kemahasiswaan', 'Lainnya'] as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="subject" required value="{{ old('subject') }}" placeholder="Topik Aspirasi" class="w-full rounded-xl border border-[#C5A46D]/40 bg-white px-3.5 py-2.5 text-sm">
                        </div>
                        <textarea name="message" rows="3" required placeholder="Tuliskan aspirasi Anda..." class="w-full rounded-xl border border-[#C5A46D]/40 bg-white px-3.5 py-2.5 text-sm">{{ old('message') }}</textarea>
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <label class="inline-flex items-center gap-2 text-xs text-[#493025] cursor-pointer">
                                <input type="checkbox" name="is_anonymous" value="1" class="rounded border-[#C5A46D]">
                                <span>Kirim sebagai Anonim</span>
                            </label>
                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#352119] text-[#FCF9F3] font-bold text-sm hover:bg-[#493025] transition cursor-pointer">
                                Kirim Aspirasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
