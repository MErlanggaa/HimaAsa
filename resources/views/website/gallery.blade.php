@extends('layouts.app')

@section('title', 'Galeri Dokumentasi — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <x-page-header
        eyebrow="Arsip Visual"
        title="Galeri & Dokumentasi Kegiatan"
        description="Album foto kegiatan, pelatihan, dan pengabdian mahasiswa HIMA ASA."
    />

    <section class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="flex flex-wrap items-center justify-center gap-2.5">
            <a href="{{ route('gallery') }}" class="px-5 py-2 rounded-full text-xs sm:text-sm font-bold transition {{ !request('kategori') ? 'bg-[#352119] text-[#FCF9F3]' : 'bg-white border-2 border-[#C5A46D]/35 text-[#493025] hover:border-[#352119]' }}">Semua</a>
            @foreach($categories as $cat)
                <a href="{{ route('gallery', ['kategori' => $cat]) }}" class="px-5 py-2 rounded-full text-xs sm:text-sm font-bold transition {{ request('kategori') === $cat ? 'bg-[#352119] text-[#FCF9F3]' : 'bg-white border-2 border-[#C5A46D]/35 text-[#493025] hover:border-[#352119]' }}">{{ $cat }}</a>
            @endforeach
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($albums as $album)
                <button type="button"
                        data-gallery-album='@json($album->photos)'
                        class="group bg-white rounded-3xl border-2 border-[#352119]/20 overflow-hidden text-left hover:border-[#352119] hover:shadow-[6px_6px_0px_0px_#352119] hover:-translate-y-1 transition cursor-pointer">
                    <div class="aspect-16/10 bg-[#F3EBDD] overflow-hidden relative border-b-2 border-[#352119]/15">
                        <img src="{{ $album->cover_url }}" alt="{{ $album->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @if($album->count > 1)
                            <span class="absolute bottom-3 right-3 px-3 py-1 rounded-full bg-[#352119]/90 text-[#E0C995] text-[11px] font-bold">
                                {{ $album->count }} Foto
                            </span>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between text-xs text-[#72503A] mb-1.5">
                            <span class="font-extrabold uppercase tracking-wider">{{ $album->category }}</span>
                            <span class="font-medium">{{ $album->event_date?->format('d M Y') }}</span>
                        </div>
                        <h2 class="font-display text-lg font-extrabold text-[#352119]">{{ $album->title }}</h2>
                        @if($album->caption)
                            <p class="text-xs text-[#493025]/80 mt-2 line-clamp-2 leading-relaxed">{{ $album->caption }}</p>
                        @endif
                    </div>
                </button>
            @empty
                <p class="col-span-full text-center text-[#72503A] py-10">Data akan segera diupdate.</p>
            @endforelse
        </div>
    </section>
@endsection
