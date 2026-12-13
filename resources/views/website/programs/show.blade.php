@extends('layouts.app')

@section('title', $workProgram->title . ' — Program Kerja ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <section class="bg-[#352119] text-white py-14">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('programs.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#E0C995] hover:underline mb-4">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Program Kerja
            </a>
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="px-3 py-1 rounded-full bg-white/15 text-xs font-bold">{{ $workProgram->statusLabel() }}</span>
                @if($workProgram->division)
                    <span class="px-3 py-1 rounded-full bg-[#F3EBDD]0/25 text-teal-200 text-xs font-semibold">{{ $workProgram->division->name }}</span>
                @endif
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold">{{ $workProgram->title }}</h1>
            <p class="text-slate-300 mt-3">{{ $workProgram->summary }}</p>
        </div>
    </section>

    <section class="py-12 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="grid sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-[#C5A46D]/30 p-4">
                <p class="text-xs text-[#72503A]">Pelaksanaan</p>
                <p class="font-bold text-sm text-[#352119] mt-1">
                    {{ $workProgram->start_date ? $workProgram->start_date->format('d M Y') : 'Akan dijadwalkan' }}
                    {{ $workProgram->end_date ? ' – ' . $workProgram->end_date->format('d M Y') : '' }}
                </p>
            </div>
            <div class="bg-white rounded-2xl border border-[#C5A46D]/30 p-4">
                <p class="text-xs text-[#72503A]">Lokasi</p>
                <p class="font-bold text-sm text-[#352119] mt-1">{{ $workProgram->location ?: 'Kampus Terpadu' }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-[#C5A46D]/30 p-4">
                <p class="text-xs text-[#72503A]">Sasaran</p>
                <p class="font-bold text-sm text-[#352119] mt-1">{{ $workProgram->target_audience ?: 'Mahasiswa HIMA ASA' }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#C5A46D]/30 p-8 space-y-6">
            <div>
                <h2 class="text-xl font-bold text-[#352119] mb-2">Deskripsi Program</h2>
                <div class="text-[#493025] leading-relaxed rich-content">{!! $workProgram->description !!}</div>
            </div>

            @if($workProgram->objectives)
                <div>
                    <h2 class="text-xl font-bold text-[#352119] mb-2">Tujuan & Capaian</h2>
                    <div class="text-[#493025] leading-relaxed whitespace-pre-line">{{ $workProgram->objectives }}</div>
                </div>
            @endif

            @if($workProgram->documentation_notes)
                <div class="p-5 rounded-2xl bg-[#FCF9F3] border border-[#C5A46D]/30">
                    <h3 class="text-sm font-bold text-[#352119] mb-1">Catatan Dokumentasi</h3>
                    <p class="text-sm text-[#493025]/80 whitespace-pre-line">{{ $workProgram->documentation_notes }}</p>
                </div>
            @endif
        </div>

        @if($workProgram->galleryItems->isNotEmpty())
            <div>
                <h2 class="text-2xl font-extrabold text-[#352119] mb-4">Galeri Dokumentasi Program</h2>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($workProgram->galleryItems as $photo)
                        <div class="rounded-2xl overflow-hidden border border-[#C5A46D]/30 bg-white">
                            <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" class="w-full h-48 object-cover">
                            <div class="p-3">
                                <p class="text-sm font-bold text-[#352119]">{{ $photo->title }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
