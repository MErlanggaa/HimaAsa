@extends('layouts.app')

@section('title', 'Galeri Dokumentasi — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <section class="bg-[#352119] text-white py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-widest text-[#E0C995]">Arsip Visual</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-2">Galeri & Dokumentasi Kegiatan</h1>
            <p class="text-slate-300 mt-2 max-w-2xl">Momen-momen kolaborasi, pengabdian, dan pengembangan mahasiswa HIMA ASA.</p>
        </div>
    </section>

    <section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('gallery') }}" class="px-4 py-2 rounded-xl text-sm font-semibold {{ !request('kategori') ? 'bg-[#352119] text-white' : 'bg-white border border-[#C5A46D]/30 text-[#493025]' }}">Semua</a>
            @foreach($categories as $cat)
                <a href="{{ route('gallery', ['kategori' => $cat]) }}" class="px-4 py-2 rounded-xl text-sm font-semibold {{ request('kategori') === $cat ? 'bg-[#352119] text-white' : 'bg-white border border-[#C5A46D]/30 text-[#493025]' }}">{{ $cat }}</a>
            @endforeach
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($albums as $album)
                <button type="button"
                        data-gallery-album='@json($album->photos)'
                        class="bg-white rounded-2xl border border-[#C5A46D]/30 overflow-hidden shadow-xs text-left hover:border-[#352119] transition cursor-pointer">
                    <div class="aspect-16/10 bg-[#F3EBDD] overflow-hidden relative">
                        <img src="{{ $album->cover_url }}" alt="{{ $album->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                        @if($album->count > 1)
                            <span class="absolute bottom-2.5 right-2.5 px-2.5 py-1 rounded-lg bg-[#352119]/90 text-[#E0C995] text-[11px] font-bold">
                                {{ $album->count }} Foto
                            </span>
                        @endif
                    </div>
                    <div class="p-5">
                        <div class="flex items-center justify-between text-xs text-[#72503A] mb-1">
                            <span class="font-bold text-[#72503A]">{{ $album->category }}</span>
                            <span>{{ $album->event_date?->format('d M Y') }}</span>
                        </div>
                        <h2 class="font-bold text-[#352119]">{{ $album->title }}</h2>
                        @if($album->caption)
                            <p class="text-xs text-[#493025]/80 mt-1.5">{{ $album->caption }}</p>
                        @endif
                    </div>
                </button>
            @empty
                <p class="col-span-full text-center text-[#72503A] py-10">Belum ada foto dokumentasi.</p>
            @endforelse
        </div>
    </section>
@endsection
