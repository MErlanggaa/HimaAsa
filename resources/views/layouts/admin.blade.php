<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel — HIMA ASA')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-hima-asa.jpg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FCF9F3] text-[#352119] overflow-x-hidden">
    @php
        $user = auth()->user();
    @endphp

    <div class="min-h-screen flex">
        <div id="admin-sidebar-backdrop" class="hidden fixed inset-0 z-30 bg-slate-950/50 lg:hidden"></div>

        <aside id="admin-sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-72 bg-[#352119] text-[#F3EBDD] flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-200 no-print">
            <div class="p-5 border-b border-white/10 flex items-center gap-3">
                <img src="{{ asset('images/logo-hima-asa.jpg') }}" alt="HIMA ASA" class="w-10 h-10 rounded-full object-cover ring-1 ring-[#C5A46D]/60">
                <div>
                    <p class="font-extrabold text-white text-sm">Admin Panel HIMA ASA</p>
                    <p class="text-[11px] text-amber-300 font-semibold">{{ $user?->role?->label() }}</p>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto p-4 space-y-6 text-sm">
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-white/15 text-white' : 'hover:bg-white/10 text-slate-300' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 text-amber-300"></i>
                        <span>Dashboard Overview</span>
                    </a>
                </div>

                @if($user?->canManageWebsite())
                    <div class="space-y-1">
                        <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Manajemen Website</p>
                        <a href="{{ route('admin.website.settings.edit') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl {{ request()->routeIs('admin.website.settings.*') ? 'bg-white/15 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <i data-lucide="settings" class="w-4 h-4"></i><span>Profil & Pengaturan</span>
                        </a>
                        <a href="{{ route('admin.website.cabinet.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl {{ request()->routeIs('admin.website.cabinet.*') ? 'bg-white/15 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <i data-lucide="users" class="w-4 h-4"></i><span>Struktur Kabinet</span>
                        </a>
                        <a href="{{ route('admin.website.divisions.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl {{ request()->routeIs('admin.website.divisions.*') ? 'bg-white/15 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <i data-lucide="layers" class="w-4 h-4"></i><span>Divisi Organisasi</span>
                        </a>
                        <a href="{{ route('admin.website.programs.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl {{ request()->routeIs('admin.website.programs.*') ? 'bg-white/15 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <i data-lucide="briefcase" class="w-4 h-4"></i><span>Program Kerja</span>
                        </a>
                        <a href="{{ route('admin.website.news.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl {{ request()->routeIs('admin.website.news.*') ? 'bg-white/15 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <i data-lucide="newspaper" class="w-4 h-4"></i><span>Berita & Artikel</span>
                        </a>
                        <a href="{{ route('admin.website.gallery.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl {{ request()->routeIs('admin.website.gallery.*') ? 'bg-white/15 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <i data-lucide="image" class="w-4 h-4"></i><span>Galeri Dokumentasi</span>
                        </a>
                        <a href="{{ route('admin.website.aspirations.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl {{ request()->routeIs('admin.website.aspirations.*') ? 'bg-white/15 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <i data-lucide="message-square-heart" class="w-4 h-4"></i><span>Aspirasi & Kontak</span>
                        </a>
                    </div>
                @endif

                @if($user?->canManageElection())
                    <div class="space-y-1">
                        <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Manajemen E-Voting</p>
                        <a href="{{ route('admin.election.periods.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl {{ request()->routeIs('admin.election.periods.*') ? 'bg-white/15 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <i data-lucide="calendar-range" class="w-4 h-4"></i><span>Periode & Jadwal</span>
                        </a>
                        <a href="{{ route('admin.election.candidates.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl {{ request()->routeIs('admin.election.candidates.*') ? 'bg-white/15 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <i data-lucide="user-check" class="w-4 h-4"></i><span>Manajemen Kandidat</span>
                        </a>
                        <a href="{{ route('admin.election.voters.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl {{ request()->routeIs('admin.election.voters.*') ? 'bg-white/15 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <i data-lucide="database" class="w-4 h-4"></i><span>Database Pemilih</span>
                        </a>
                        <a href="{{ route('admin.election.reports.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl {{ request()->routeIs('admin.election.reports.*') ? 'bg-white/15 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <i data-lucide="bar-chart-3" class="w-4 h-4"></i><span>Hasil & Laporan</span>
                        </a>
                    </div>
                @endif

                @if($user?->isSuperAdmin())
                    <div class="space-y-1">
                        <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Sistem & Keamanan</p>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl {{ request()->routeIs('admin.users.*') ? 'bg-white/15 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <i data-lucide="shield" class="w-4 h-4"></i><span>Manajemen Admin</span>
                        </a>
                        <a href="{{ route('admin.audit-logs.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl {{ request()->routeIs('admin.audit-logs.*') ? 'bg-white/15 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <i data-lucide="scroll-text" class="w-4 h-4"></i><span>Log Aktivitas</span>
                        </a>
                    </div>
                @endif
            </nav>

            <div class="p-4 border-t border-white/10 space-y-2 text-xs">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-between px-3 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-200">
                    <span>Lihat Website Publik</span>
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 text-rose-200 font-semibold cursor-pointer">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i><span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4 no-print">
                <div class="flex items-center gap-3">
                    <button id="admin-sidebar-toggle" type="button" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-700">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <h1 class="font-extrabold text-base sm:text-lg text-[#3E2723] truncate">@yield('page_title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <span class="hidden sm:inline text-slate-500">{{ $user?->name }}</span>
                    <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-800 font-bold">{{ $user?->role?->label() }}</span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6">
                @if(session('success'))
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-semibold">
                        {{ session('success') }}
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

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
