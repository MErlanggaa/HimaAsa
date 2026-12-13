@extends('layouts.app')

@section('title', 'Berita & Artikel — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <section class="bg-[#352119] text-white py-10 border-b border-[#C5A46D]/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-bold uppercase tracking-widest text-[#E0C995]">Publikasi Resmi</p>
            <h1 class="font-display text-3xl sm:text-4xl font-extrabold mt-1">Berita & Artikel Kegiatan</h1>
        </div>
    </section>

    <section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <form method="GET" class="bg-white rounded-2xl border border-[#C5A46D]/30 p-4 flex flex-wrap items-center gap-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul berita..."
                   class="flex-1 min-w-52 rounded-xl border border-[#C5A46D]/40 px-3.5 py-2 text-sm">
            <select name="kategori" class="rounded-xl border border-[#C5A46D]/40 px-3.5 py-2 text-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" @selected(request('kategori') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#352119] text-white text-sm font-semibold">Cari</button>
            @if(request()->hasAny(['q', 'kategori']))
                <a href="{{ route('news.index') }}" class="text-sm text-[#72503A] hover:underline">Reset</a>
            @endif
        </form>

        @if($posts->isNotEmpty() && !request()->hasAny(['q', 'kategori']) && $posts->currentPage() === 1)
            @php $lead = $posts->first(); @endphp
            <article class="bg-white rounded-2xl border border-[#C5A46D]/35 overflow-hidden grid lg:grid-cols-12">
                <div class="lg:col-span-6 h-64 lg:h-auto bg-[#352119]">
                    @if($lead->thumbnail_url)
                        <img src="{{ $lead->thumbnail_url }}" alt="{{ $lead->title }}" class="w-full h-full object-cover">
                    @endif
                </div>
                <div class="lg:col-span-6 p-6 sm:p-8 flex flex-col justify-between space-y-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-[#72503A]">{{ $lead->category }} · {{ $lead->published_at?->format('d M Y') }}</p>
                        <h2 class="font-display text-2xl font-extrabold text-[#352119] mt-2">
                            <a href="{{ route('news.show', $lead) }}" class="hover:text-[#72503A]">{{ $lead->title }}</a>
                        </h2>
                        <p class="text-sm text-[#493025]/80 mt-3 leading-relaxed">{{ $lead->excerpt }}</p>
                    </div>
                    <a href="{{ route('news.show', $lead) }}" class="inline-block text-xs font-bold uppercase tracking-wider text-[#72503A] hover:text-[#352119]">
                        Baca Selengkapnya
                    </a>
                </div>
            </article>
        @endif

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $idx => $post)
                @if($idx === 0 && !request()->hasAny(['q', 'kategori']) && $posts->currentPage() === 1) @continue @endif
                <article class="bg-white rounded-2xl border border-[#C5A46D]/30 overflow-hidden flex flex-col">
                    <div class="h-44 bg-[#352119] relative">
                        @if($post->thumbnail_url)
                            <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-xs text-[#72503A] font-semibold">{{ $post->category }} · {{ $post->published_at?->format('d M Y') }}</p>
                            <h2 class="font-display text-lg font-bold text-[#352119] mt-1.5">
                                <a href="{{ route('news.show', $post) }}" class="hover:text-[#72503A]">{{ $post->title }}</a>
                            </h2>
                            <p class="text-sm text-[#493025]/80 mt-2 line-clamp-3">{{ $post->excerpt }}</p>
                        </div>
                        <a href="{{ route('news.show', $post) }}" class="mt-4 text-xs font-bold text-[#72503A] hover:underline">Baca Artikel</a>
                    </div>
                </article>
            @endforeach
        </div>

        <div>{{ $posts->links() }}</div>
    </section>
@endsection
