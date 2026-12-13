@extends('layouts.app')

@section('title', 'Tentang Kami — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    @php
        $missionLines = collect(preg_split('/\r\n|\r|\n/', (string) ($orgSettings['mission'] ?? '')))->map(fn ($l) => trim($l))->filter();
    @endphp

    <section class="bg-[#352119] text-white py-10 border-b border-[#C5A46D]/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-bold uppercase tracking-widest text-[#E0C995]">Tentang Organisasi</p>
            <h1 class="font-display text-3xl sm:text-4xl font-extrabold mt-1">{{ $orgSettings['org_full_name'] ?? 'Accounting Student Association' }}</h1>
        </div>
    </section>

    <section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 items-start">
            <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-4">
                <div class="bg-[#F3EBDD] rounded-2xl p-6 border border-[#C5A46D]/30 space-y-3 text-sm">
                    <p class="text-xs font-bold uppercase tracking-widest text-[#72503A]">Navigasi Halaman</p>
                    <ul class="space-y-2 font-semibold text-[#352119]">
                        <li><a href="#profil" class="hover:text-[#72503A]">01. Profil Organisasi</a></li>
                        <li><a href="#sejarah" class="hover:text-[#72503A]">02. Sejarah HIMA ASA</a></li>
                        <li><a href="#visi-misi" class="hover:text-[#72503A]">03. Visi & Misi</a></li>
                    </ul>
                </div>
                <div class="bg-[#352119] text-[#FCF9F3] rounded-2xl p-6 space-y-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#E0C995]">Kabinet Aktif</p>
                    <p class="font-display text-lg font-bold">{{ $orgSettings['cabinet_name'] ?? 'Kabinet Sinergi Asa' }}</p>
                    <p class="text-xs text-[#F3EBDD]/70">Periode {{ $orgSettings['cabinet_period'] ?? '2026/2027' }}</p>
                </div>
            </aside>

            <div class="lg:col-span-8 space-y-12">
                <article id="profil" class="scroll-mt-24 space-y-3">
                    <p class="text-xs font-bold uppercase tracking-widest text-[#72503A]">01 / Profil</p>
                    <h2 class="font-display text-2xl font-extrabold text-[#352119]">Profil Organisasi</h2>
                    <div class="text-[#493025] leading-relaxed whitespace-pre-line">{{ $orgSettings['about_profile'] ?? '' }}</div>
                </article>

                <hr class="border-[#C5A46D]/30">

                <article id="sejarah" class="scroll-mt-24 space-y-3">
                    <p class="text-xs font-bold uppercase tracking-widest text-[#72503A]">02 / Sejarah</p>
                    <h2 class="font-display text-2xl font-extrabold text-[#352119]">Sejarah HIMA ASA</h2>
                    <div class="text-[#493025] leading-relaxed whitespace-pre-line">{{ $orgSettings['about_history'] ?? '' }}</div>
                </article>

                <hr class="border-[#C5A46D]/30">

                <article id="visi-misi" class="scroll-mt-24 space-y-6">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-[#72503A]">03 / Arah Gerak</p>
                        <h2 class="font-display text-2xl font-extrabold text-[#352119] mt-1">Visi & Misi</h2>
                    </div>

                    <div class="bg-[#352119] text-white rounded-2xl p-7">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#E0C995] mb-2">Visi</p>
                        <p class="font-display text-xl font-semibold leading-relaxed">{{ $orgSettings['vision'] ?? '' }}</p>
                    </div>

                    <ol class="space-y-3 divide-y divide-[#C5A46D]/25 bg-[#F3EBDD] rounded-2xl p-6">
                        @foreach($missionLines as $idx => $line)
                            <li class="flex items-start gap-3 text-sm text-[#352119] pt-3 first:pt-0">
                                <span class="font-mono text-xs font-bold text-[#72503A] pt-0.5">0{{ $idx + 1 }}</span>
                                <span>{{ ltrim($line, "0123456789.- ") }}</span>
                            </li>
                        @endforeach
                    </ol>
                </article>
            </div>
        </div>
    </section>
@endsection
