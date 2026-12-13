<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($orgSettings['org_name'] ?? 'HIMA ASA') . ' — Accounting Student Association')</title>
    <meta name="description" content="@yield('meta_description', $orgSettings['hero_description'] ?? 'Platform digital resmi Himpunan Mahasiswa Akuntansi (HIMA ASA).')">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-hima-asa.jpg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#FCF9F3] text-[#352119] overflow-x-hidden">
    @php
        $logoUrl = !empty($orgSettings['logo_path'])
            ? (str_starts_with($orgSettings['logo_path'], '/') ? $orgSettings['logo_path'] : asset('storage/' . $orgSettings['logo_path']))
            : asset('images/logo-hima-asa.jpg');
        $orgName = $orgSettings['org_name'] ?? 'HIMA ASA';
        $orgFullName = $orgSettings['org_full_name'] ?? 'Accounting Student Association';
        $electionOpen = isset($currentElection) && $currentElection && $currentElection->isVotingOpen();
    @endphp

    @if($electionOpen)
        <div class="bg-[#352119] text-[#F3EBDD] border-b border-[#C5A46D]/30 text-xs py-2 px-4">
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2 font-medium">
                    <span class="inline-flex h-2 w-2 rounded-full bg-[#C5A46D] animate-pulse"></span>
                    <span>{{ $currentElection->title }} sedang berlangsung.</span>
                </div>
                <a href="{{ route('voting.landing') }}" class="inline-flex items-center gap-1 font-bold text-[#E0C995] hover:text-white transition">
                    <span>Masuk Bilik E-Voting</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </div>
    @endif

    <header class="sticky top-0 z-40 bg-[#FCF9F3]/90 backdrop-blur-md border-b border-[#C5A46D]/25">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                    <img src="{{ $logoUrl }}" alt="{{ $orgName }}" style="width: 36px; height: 36px;" class="w-9 h-9 rounded-full object-cover ring-1 ring-[#C5A46D]/60 shrink-0">
                    <div class="leading-tight">
                        <span class="block font-display text-sm sm:text-base font-extrabold tracking-tight text-[#352119]">{{ $orgName }}</span>
                        <span class="hidden sm:block text-[10px] font-medium text-[#72503A]">{{ $orgSettings['cabinet_name'] ?? 'Kabinet Sinergi Asa' }}</span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-6 text-sm font-medium text-[#493025]" aria-label="Navigasi Utama">
                    <a href="{{ route('home') }}" class="py-1 border-b-2 transition {{ request()->routeIs('home') ? 'border-[#C5A46D] text-[#352119] font-bold' : 'border-transparent hover:text-[#352119]' }}">Beranda</a>

                    <div class="relative group">
                        <button type="button" class="inline-flex items-center gap-1 py-1 border-b-2 transition cursor-pointer {{ request()->routeIs('about', 'cabinet', 'divisions.*', 'programs.*') ? 'border-[#C5A46D] text-[#352119] font-bold' : 'border-transparent hover:text-[#352119]' }}">
                            <span>Organisasi</span>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </button>
                        <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 absolute left-0 top-full pt-2 w-48 z-50">
                            <div class="bg-[#FCF9F3] border border-[#C5A46D]/35 rounded-xl shadow-lg py-1.5 text-sm">
                                <a href="{{ route('about') }}" class="block px-4 py-2 hover:bg-[#F3EBDD] {{ request()->routeIs('about') ? 'font-bold text-[#352119]' : '' }}">Tentang Kami</a>
                                <a href="{{ route('cabinet') }}" class="block px-4 py-2 hover:bg-[#F3EBDD] {{ request()->routeIs('cabinet') ? 'font-bold text-[#352119]' : '' }}">Kabinet</a>
                                <a href="{{ route('divisions.index') }}" class="block px-4 py-2 hover:bg-[#F3EBDD] {{ request()->routeIs('divisions.*') ? 'font-bold text-[#352119]' : '' }}">Divisi</a>
                                <a href="{{ route('programs.index') }}" class="block px-4 py-2 hover:bg-[#F3EBDD] {{ request()->routeIs('programs.*') ? 'font-bold text-[#352119]' : '' }}">Program Kerja</a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('news.index') }}" class="py-1 border-b-2 transition {{ request()->routeIs('news.*') ? 'border-[#C5A46D] text-[#352119] font-bold' : 'border-transparent hover:text-[#352119]' }}">Berita</a>
                    <a href="{{ route('gallery') }}" class="py-1 border-b-2 transition {{ request()->routeIs('gallery') ? 'border-[#C5A46D] text-[#352119] font-bold' : 'border-transparent hover:text-[#352119]' }}">Dokumentasi</a>
                    <a href="{{ route('aspirations.index') }}" class="py-1 border-b-2 transition {{ request()->routeIs('aspirations.*') ? 'border-[#C5A46D] text-[#352119] font-bold' : 'border-transparent hover:text-[#352119]' }}">Aspirasi</a>
                    <a href="{{ route('contact') }}" class="py-1 border-b-2 transition {{ request()->routeIs('contact') ? 'border-[#C5A46D] text-[#352119] font-bold' : 'border-transparent hover:text-[#352119]' }}">Kontak</a>
                </nav>

                <div class="flex items-center gap-2">
                    <a href="{{ route('voting.landing') }}"
                       class="inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-2 rounded-lg text-xs sm:text-sm font-bold text-[#352119] bg-[#C5A46D] hover:bg-[#E0C995] transition whitespace-nowrap">
                        <i data-lucide="vote" class="w-4 h-4 shrink-0"></i>
                        <span>E-Voting</span>
                    </a>

                    <button id="mobile-nav-toggle" type="button" aria-expanded="false" aria-label="Buka menu navigasi"
                            class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg border border-[#C5A46D]/40 text-[#352119] hover:bg-[#F3EBDD]">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <div id="mobile-nav-menu" class="hidden lg:hidden pb-4 pt-2 border-t border-[#C5A46D]/20">
                <div class="grid grid-cols-2 gap-1 text-sm font-medium">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg hover:bg-[#F3EBDD] {{ request()->routeIs('home') ? 'bg-[#F3EBDD] text-[#352119] font-bold' : 'text-[#493025]' }}">Beranda</a>
                    <a href="{{ route('about') }}" class="px-3 py-2 rounded-lg hover:bg-[#F3EBDD] {{ request()->routeIs('about') ? 'bg-[#F3EBDD] text-[#352119] font-bold' : 'text-[#493025]' }}">Tentang Kami</a>
                    <a href="{{ route('cabinet') }}" class="px-3 py-2 rounded-lg hover:bg-[#F3EBDD] {{ request()->routeIs('cabinet') ? 'bg-[#F3EBDD] text-[#352119] font-bold' : 'text-[#493025]' }}">Kabinet</a>
                    <a href="{{ route('divisions.index') }}" class="px-3 py-2 rounded-lg hover:bg-[#F3EBDD] {{ request()->routeIs('divisions.*') ? 'bg-[#F3EBDD] text-[#352119] font-bold' : 'text-[#493025]' }}">Divisi</a>
                    <a href="{{ route('programs.index') }}" class="px-3 py-2 rounded-lg hover:bg-[#F3EBDD] {{ request()->routeIs('programs.*') ? 'bg-[#F3EBDD] text-[#352119] font-bold' : 'text-[#493025]' }}">Program Kerja</a>
                    <a href="{{ route('news.index') }}" class="px-3 py-2 rounded-lg hover:bg-[#F3EBDD] {{ request()->routeIs('news.*') ? 'bg-[#F3EBDD] text-[#352119] font-bold' : 'text-[#493025]' }}">Berita</a>
                    <a href="{{ route('gallery') }}" class="px-3 py-2 rounded-lg hover:bg-[#F3EBDD] {{ request()->routeIs('gallery') ? 'bg-[#F3EBDD] text-[#352119] font-bold' : 'text-[#493025]' }}">Dokumentasi</a>
                    <a href="{{ route('aspirations.index') }}" class="px-3 py-2 rounded-lg hover:bg-[#F3EBDD] {{ request()->routeIs('aspirations.*') ? 'bg-[#F3EBDD] text-[#352119] font-bold' : 'text-[#493025]' }}">Aspirasi</a>
                    <a href="{{ route('contact') }}" class="px-3 py-2 rounded-lg hover:bg-[#F3EBDD] {{ request()->routeIs('contact') ? 'bg-[#F3EBDD] text-[#352119] font-bold' : 'text-[#493025]' }}">Kontak</a>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Gallery Album Lightbox Modal --}}
    <div id="gallery-lightbox" class="hidden fixed inset-0 z-50 bg-[#2A1814]/95 items-center justify-center p-4">
        <button id="lightbox-close" type="button" aria-label="Tutup album" class="absolute top-4 right-4 p-2.5 rounded-full bg-white/10 text-white hover:bg-white/20 cursor-pointer">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>

        <button id="lightbox-prev" type="button" aria-label="Foto sebelumnya" class="absolute left-3 sm:left-6 p-3 rounded-full bg-white/10 text-white hover:bg-white/20 cursor-pointer">
            <i data-lucide="chevron-left" class="w-6 h-6"></i>
        </button>

        <div class="max-w-4xl w-full space-y-3 text-center">
            <img id="lightbox-img" src="" alt="" class="max-h-[70vh] w-auto mx-auto rounded-xl object-contain bg-black/20">
            <div class="text-white space-y-1 px-4">
                <p id="lightbox-meta" class="text-xs font-bold uppercase tracking-wider text-[#E0C995]"></p>
                <h3 id="lightbox-title" class="font-display text-lg font-bold"></h3>
                <p id="lightbox-caption" class="text-xs text-[#F3EBDD]/80 max-w-2xl mx-auto"></p>
                <p id="lightbox-counter" class="text-[11px] font-mono text-[#C5A46D] pt-1"></p>
            </div>
        </div>

        <button id="lightbox-next" type="button" aria-label="Foto berikutnya" class="absolute right-3 sm:right-6 p-3 rounded-full bg-white/10 text-white hover:bg-white/20 cursor-pointer">
            <i data-lucide="chevron-right" class="w-6 h-6"></i>
        </button>
    </div>

    <footer class="bg-[#352119] text-[#F3EBDD]/80 border-t border-[#C5A46D]/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $logoUrl }}" alt="{{ $orgName }}" class="w-12 h-12 rounded-full object-cover ring-2 ring-[#C5A46D]/60">
                        <div>
                            <h3 class="font-display text-white font-bold text-lg">{{ $orgName }}</h3>
                            <p class="text-xs text-[#E0C995]">{{ $orgFullName }}</p>
                        </div>
                    </div>
                    <p class="text-sm text-[#F3EBDD]/70 leading-relaxed">
                        {{ $orgSettings['footer_text'] ?? 'Wadah resmi aspirasi, pengembangan potensi, dan kolaborasi mahasiswa akuntansi.' }}
                    </p>
                </div>

                <div>
                    <h4 class="text-[#E0C995] font-semibold text-xs uppercase tracking-widest mb-4">Navigasi Organisasi</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('about') }}" class="hover:text-[#E0C995] transition">Tentang HIMA ASA</a></li>
                        <li><a href="{{ route('cabinet') }}" class="hover:text-[#E0C995] transition">Struktur Kabinet</a></li>
                        <li><a href="{{ route('divisions.index') }}" class="hover:text-[#E0C995] transition">Divisi & Anggota</a></li>
                        <li><a href="{{ route('programs.index') }}" class="hover:text-[#E0C995] transition">Program Kerja</a></li>
                        <li><a href="{{ route('news.index') }}" class="hover:text-[#E0C995] transition">Berita & Artikel</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-[#E0C995] font-semibold text-xs uppercase tracking-widest mb-4">Layanan Digital</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('voting.landing') }}" class="text-[#E0C995] font-semibold hover:text-white transition">Sistem E-Voting HIMA ASA</a></li>
                        <li><a href="{{ route('aspirations.index') }}" class="hover:text-[#E0C995] transition">Aspirasi Mahasiswa</a></li>
                        <li><a href="{{ route('gallery') }}" class="hover:text-[#E0C995] transition">Galeri Dokumentasi</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-[#E0C995] transition">Kontak Sekretariat</a></li>
                        <li><a href="{{ route('admin.login') }}" class="text-[#F3EBDD]/50 hover:text-white transition">Portal Pengurus (Admin)</a></li>
                    </ul>
                </div>

                <div class="space-y-3 text-sm">
                    <h4 class="text-[#E0C995] font-semibold text-xs uppercase tracking-widest mb-4">Kontak & Media Sosial</h4>
                    <p class="flex items-start gap-2.5 text-[#F3EBDD]/75">
                        <i data-lucide="map-pin" class="w-4 h-4 text-[#C5A46D] shrink-0 mt-0.5"></i>
                        <span>{{ $orgSettings['address'] ?? 'Gedung Kemahasiswaan Lantai 2, Kampus Terpadu' }}</span>
                    </p>
                    <p class="flex items-center gap-2.5 text-[#F3EBDD]/75">
                        <i data-lucide="mail" class="w-4 h-4 text-[#C5A46D] shrink-0"></i>
                        <span>{{ $orgSettings['email'] ?? 'sekretariat@hima-asa.org' }}</span>
                    </p>
                    @if(!empty($orgSettings['phone']))
                        <p class="flex items-center gap-2.5 text-[#F3EBDD]/75">
                            <i data-lucide="phone" class="w-4 h-4 text-[#C5A46D] shrink-0"></i>
                            <span>{{ $orgSettings['phone'] }}</span>
                        </p>
                    @endif
                    <div class="flex items-center gap-2.5 pt-2">
                        @if(!empty($orgSettings['instagram_url']))
                            <a href="{{ $orgSettings['instagram_url'] }}" target="_blank" rel="noopener" aria-label="Instagram" class="p-2 rounded-lg bg-[#493025] border border-[#C5A46D]/30 hover:bg-[#C5A46D] hover:text-[#352119] text-[#E0C995] transition">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                            </a>
                        @endif
                        @if(!empty($orgSettings['youtube_url']))
                            <a href="{{ $orgSettings['youtube_url'] }}" target="_blank" rel="noopener" aria-label="YouTube" class="p-2 rounded-lg bg-[#493025] border border-[#C5A46D]/30 hover:bg-[#C5A46D] hover:text-[#352119] text-[#E0C995] transition">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3v6Z"/></svg>
                            </a>
                        @endif
                        @if(!empty($orgSettings['linkedin_url']))
                            <a href="{{ $orgSettings['linkedin_url'] }}" target="_blank" rel="noopener" aria-label="LinkedIn" class="p-2 rounded-lg bg-[#493025] border border-[#C5A46D]/30 hover:bg-[#C5A46D] hover:text-[#352119] text-[#E0C995] transition">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-[#493025] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#F3EBDD]/60">
                <p>{{ $orgSettings['copyright_text'] ?? '© ' . date('Y') . ' HIMA ASA. Seluruh hak cipta dilindungi.' }}</p>
                <p class="text-[#C5A46D]">Accounting Student Association — Digital Platform</p>
            </div>
        </div>
    </footer>
</body>
</html>
