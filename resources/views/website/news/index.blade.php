@extends('layouts.app')

@section('title', 'Berita & Artikel — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <x-page-header
        eyebrow="Publikasi Resmi"
        title="Berita & Artikel Kegiatan"
        description="Informasi terbaru seputar kegiatan, prestasi mahasiswa, pengumuman, dan opini organisasi."
    />

    <section class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <form method="GET" class="bg-white rounded-3xl border-2 border-[#C5A46D]/30 p-4 sm:p-5 flex flex-wrap items-center gap-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul berita..."
                   class="flex-1 min-w-52 rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2 text-sm text-[#352119]">
            <select name="kategori" class="rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2 text-sm text-[#352119]">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" @selected(request('kategori') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-5 py-2 rounded-full bg-[#352119] text-[#FCF9F3] text-sm font-bold hover:bg-[#493025] transition cursor-pointer">Cari</button>
            @if(request()->hasAny(['q', 'kategori']))
                <a href="{{ route('news.index') }}" class="text-sm font-bold text-[#72503A] hover:underline">Reset</a>
            @endif
        </form>

        @if($posts->isNotEmpty() && !request()->hasAny(['q', 'kategori']) && $posts->currentPage() === 1)
            @php $lead = $posts->first(); @endphp
            <article class="bg-white rounded-3xl border-2 border-[#352119] shadow-[6px_6px_0px_0px_#352119] overflow-hidden grid lg:grid-cols-12">
                <div class="lg:col-span-6 h-64 lg:h-auto bg-[#F3EBDD] border-b-2 lg:border-b-0 lg:border-r-2 border-[#352119]">
                    @if($lead->thumbnail_url)
                        <img src="{{ $lead->thumbnail_url }}" alt="{{ $lead->title }}" class="w-full h-full object-cover">
                    @endif
                </div>
                <div class="lg:col-span-6 p-7 sm:p-9 flex flex-col justify-between space-y-5">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full bg-[#F3EBDD] text-[#352119] text-xs font-extrabold">{{ $lead->category }} · {{ $lead->published_at?->format('d M Y') }}</span>
                        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#352119] mt-3 leading-snug">
                            <a href="{{ route('news.show', $lead) }}" class="hover:text-[#72503A]">{{ $lead->title }}</a>
                        </h2>
                        <p class="text-sm text-[#493025]/85 mt-3 leading-relaxed">{{ $lead->excerpt }}</p>
                    </div>
                    <div>
                        <a href="{{ route('news.show', $lead) }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#352119] text-[#FCF9F3] text-xs font-bold hover:bg-[#493025] transition">
                            <span>Baca Selengkapnya</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>
            </article>
        @endif

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($posts as $idx => $post)
                @if($idx === 0 && !request()->hasAny(['q', 'kategori']) && $posts->currentPage() === 1) @continue @endif
                <article class="group bg-white rounded-3xl border-2 border-[#352119] overflow-hidden hover:shadow-[6px_6px_0px_0px_#352119] hover:-translate-y-1 transition flex flex-col">
                    <div class="aspect-4/3 bg-[#F3EBDD] relative border-b-2 border-[#352119] overflow-hidden">
                        @if($post->thumbnail_url)
                            <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @endif
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white border border-[#352119]/20 text-[#352119] text-[11px] font-extrabold">
                            {{ $post->category }}
                        </span>
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-xs text-[#72503A] font-bold">{{ $post->published_at?->format('d M Y') }}</p>
                            <h2 class="font-display text-lg font-extrabold text-[#352119] mt-1.5">
                                <a href="{{ route('news.show', $post) }}" class="hover:text-[#72503A]">{{ $post->title }}</a>
                            </h2>
                            <p class="text-sm text-[#493025]/85 mt-2 line-clamp-3">{{ $post->excerpt }}</p>
                        </div>
                        <a href="{{ route('news.show', $post) }}" class="mt-4 text-xs font-extrabold text-[#352119] hover:text-[#72503A]">Baca Artikel</a>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-center text-[#72503A] py-10">Data akan segera diupdate.</p>
            @endforelse
        </div>

        <div>{{ $posts->links() }}</div>
    </section>
@endsection
