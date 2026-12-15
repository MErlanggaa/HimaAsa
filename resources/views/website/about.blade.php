@extends('layouts.app')

@section('title', 'Tentang Kami — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    @php
        $missionLines = collect(preg_split('/\r\n|\r|\n/', (string) ($orgSettings['mission'] ?? '')))->map(fn ($l) => trim($l))->filter();
    @endphp

    <x-page-header
        eyebrow="Tentang Organisasi"
        :title="$orgSettings['org_full_name'] ?? 'Accounting Student Association'"
        :description="$orgSettings['tagline'] ?? null"
    >
        <x-slot:actions>
            <a href="#profil" class="px-4 py-2 rounded-full bg-[#352119] text-[#FCF9F3] text-xs font-bold hover:bg-[#493025] transition">01. Profil</a>
            <a href="#sejarah" class="px-4 py-2 rounded-full bg-white border-2 border-[#C5A46D]/35 text-[#352119] text-xs font-bold hover:border-[#352119] transition">02. Sejarah</a>
            <a href="#visi-misi" class="px-4 py-2 rounded-full bg-white border-2 border-[#C5A46D]/35 text-[#352119] text-xs font-bold hover:border-[#352119] transition">03. Visi & Misi</a>
        </x-slot:actions>
    </x-page-header>

    <section class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 items-start">
            <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-5">
                <div class="bg-white rounded-3xl p-6 border-2 border-[#C5A46D]/30 space-y-3 text-sm">
                    <p class="text-xs font-extrabold uppercase tracking-widest text-[#72503A]">Navigasi Halaman</p>
                    <ul class="space-y-2.5 font-semibold text-[#352119]">
                        <li><a href="#profil" class="hover:text-[#72503A] transition">01. Profil Organisasi</a></li>
                        <li><a href="#sejarah" class="hover:text-[#72503A] transition">02. Sejarah HIMA ASA</a></li>
                        <li><a href="#visi-misi" class="hover:text-[#72503A] transition">03. Visi & Misi</a></li>
                    </ul>
                </div>
                <div class="bg-[#352119] text-[#FCF9F3] rounded-3xl p-6 space-y-2">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#E0C995]">Kabinet Aktif</p>
                    <p class="font-display text-lg font-bold">{{ $orgSettings['cabinet_name'] ?? 'Kabinet Sinergi Asa' }}</p>
                    <p class="text-xs text-[#F3EBDD]/75">Periode {{ $orgSettings['cabinet_period'] ?? '2026/2027' }}</p>
                </div>
            </aside>

            <div class="lg:col-span-8 space-y-12">
                <article id="profil" class="scroll-mt-24 bg-white rounded-3xl border-2 border-[#C5A46D]/25 p-7 sm:p-9 space-y-3">
                    <p class="text-xs font-extrabold uppercase tracking-widest text-[#72503A]">01 / Profil</p>
                    <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#352119]">Profil Organisasi</h2>
                    <div class="text-[#493025] leading-relaxed whitespace-pre-line">{{ $orgSettings['about_profile'] ?? '' }}</div>
                </article>

                <article id="sejarah" class="scroll-mt-24 bg-white rounded-3xl border-2 border-[#C5A46D]/25 p-7 sm:p-9 space-y-3">
                    <p class="text-xs font-extrabold uppercase tracking-widest text-[#72503A]">02 / Sejarah</p>
                    <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#352119]">Sejarah HIMA ASA</h2>
                    <div class="text-[#493025] leading-relaxed whitespace-pre-line">{{ $orgSettings['about_history'] ?? '' }}</div>
                </article>

                <article id="visi-misi" class="scroll-mt-24 space-y-6">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-widest text-[#72503A]">03 / Arah Gerak</p>
                        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#352119] mt-1">Visi & Misi</h2>
                    </div>

                    <div class="bg-[#352119] text-white rounded-3xl p-7 sm:p-8">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-[#E0C995] mb-2">Visi</p>
                        <p class="font-display text-xl sm:text-2xl font-bold leading-relaxed">{{ $orgSettings['vision'] ?? '' }}</p>
                    </div>

                    <div class="bg-white rounded-3xl border-2 border-[#C5A46D]/30 p-7 sm:p-8">
                        <p class="text-xs font-extrabold uppercase tracking-widest text-[#72503A] mb-5">Misi Organisasi</p>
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
                </article>
            </div>
        </div>
    </section>
@endsection
