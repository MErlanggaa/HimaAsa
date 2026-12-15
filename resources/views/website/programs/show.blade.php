@extends('layouts.app')

@section('title', $workProgram->title . ' — Program Kerja ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <x-page-header
        :eyebrow="($workProgram->division?->name ?? 'Lintas Divisi') . ' · ' . $workProgram->statusLabel()"
        :title="$workProgram->title"
        :description="$workProgram->summary"
    >
        <x-slot:actions>
            <a href="{{ route('programs.index') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-white border-2 border-[#C5A46D]/40 text-xs font-bold text-[#352119] hover:border-[#352119] transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Program Kerja</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    <section class="py-12 sm:py-16 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="grid sm:grid-cols-3 gap-5">
            <div class="bg-white rounded-3xl border-2 border-[#C5A46D]/30 p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-[#72503A]">Pelaksanaan</p>
                <p class="font-bold text-sm text-[#352119] mt-1">
                    {{ $workProgram->start_date ? $workProgram->start_date->format('d M Y') : 'Akan dijadwalkan' }}
                    {{ $workProgram->end_date ? ' – ' . $workProgram->end_date->format('d M Y') : '' }}
                </p>
            </div>
            <div class="bg-white rounded-3xl border-2 border-[#C5A46D]/30 p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-[#72503A]">Lokasi</p>
                <p class="font-bold text-sm text-[#352119] mt-1">{{ $workProgram->location ?: 'Kampus Terpadu' }}</p>
            </div>
            <div class="bg-white rounded-3xl border-2 border-[#C5A46D]/30 p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-[#72503A]">Sasaran</p>
                <p class="font-bold text-sm text-[#352119] mt-1">{{ $workProgram->target_audience ?: 'Mahasiswa HIMA ASA' }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl border-2 border-[#C5A46D]/30 p-7 sm:p-9 space-y-6">
            <div>
                <h2 class="font-display text-xl font-extrabold text-[#352119] mb-3">Deskripsi Program</h2>
                <div class="text-[#493025] leading-relaxed rich-content">{!! $workProgram->description !!}</div>
            </div>

            @if($workProgram->objectives)
                <div>
                    <h2 class="font-display text-xl font-extrabold text-[#352119] mb-3">Tujuan & Capaian</h2>
                    <div class="text-[#493025] leading-relaxed whitespace-pre-line">{{ $workProgram->objectives }}</div>
                </div>
            @endif

            @if($workProgram->documentation_notes)
                <div class="p-5 rounded-2xl bg-[#F3EBDD] border border-[#C5A46D]/40">
                    <h3 class="text-sm font-extrabold text-[#352119] mb-1">Catatan Dokumentasi</h3>
                    <p class="text-sm text-[#493025] whitespace-pre-line">{{ $workProgram->documentation_notes }}</p>
                </div>
            @endif
        </div>

        @if($workProgram->galleryItems->isNotEmpty())
            <div>
                <h2 class="font-display text-2xl font-extrabold text-[#352119] mb-5">Galeri Dokumentasi Program</h2>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($workProgram->galleryItems as $photo)
                        <div class="rounded-3xl overflow-hidden border-2 border-[#C5A46D]/30 bg-white">
                            <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" class="w-full h-48 object-cover">
                            <div class="p-4">
                                <p class="text-sm font-bold text-[#352119]">{{ $photo->title }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
