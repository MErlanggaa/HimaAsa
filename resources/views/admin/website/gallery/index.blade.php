@extends('layouts.admin')

@section('title', 'Galeri Dokumentasi — Admin HIMA ASA')
@section('page_title', 'Manajemen Galeri Dokumentasi')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau keterangan..." class="rounded-xl border border-[#C5A46D]/40 bg-white px-3.5 py-2 text-sm">
            <select name="kategori" class="rounded-xl border border-[#C5A46D]/40 bg-white px-3 py-2 text-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" @selected(request('kategori') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#352119] text-white text-sm font-semibold cursor-pointer">Cari</button>
            @if(request()->hasAny(['q', 'kategori']))
                <a href="{{ route('admin.website.gallery.index') }}" class="text-xs text-[#72503A] hover:underline">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.website.gallery.create') }}" class="px-4 py-2.5 rounded-xl bg-[#352119] text-white text-sm font-bold">+ Unggah Foto</a>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @forelse($albums as $album)
            <div class="bg-white rounded-2xl border border-[#C5A46D]/30 overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="relative h-40 bg-[#F3EBDD]">
                        <img src="{{ $album->cover_url }}" alt="{{ $album->title }}" class="w-full h-full object-cover">
                        @if($album->count > 1)
                            <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded bg-[#352119]/90 text-[#E0C995] text-[11px] font-bold">
                                {{ $album->count }} Foto
                            </span>
                        @endif
                    </div>
                    <div class="p-4">
                        <span class="text-[11px] font-bold text-[#72503A]">{{ $album->category }}</span>
                        <h3 class="font-bold text-sm text-[#352119] mt-0.5">{{ $album->title }}</h3>
                        <p class="text-xs text-[#72503A]/80 mt-1">{{ $album->event_date?->format('d M Y') }}</p>
                    </div>
                </div>
                <div class="px-4 pb-4 flex items-center justify-between text-xs border-t border-[#F3EBDD] pt-3">
                    <a href="{{ route('admin.website.gallery.edit', $album->id) }}" class="text-[#72503A] font-semibold hover:underline">Edit Cover</a>
                    <form action="{{ route('admin.website.gallery.destroy', $album->id) }}" method="POST" onsubmit="return confirm('Hapus foto cover ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-rose-600 font-semibold hover:underline cursor-pointer">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="col-span-full text-center text-[#72503A] py-10">Belum ada foto dokumentasi.</p>
        @endforelse
    </div>
@endsection
