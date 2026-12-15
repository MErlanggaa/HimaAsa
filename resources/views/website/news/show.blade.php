@extends('layouts.app')

@section('title', $newsPost->title . ' — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <article class="py-12 sm:py-16 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div>
            <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white border-2 border-[#C5A46D]/35 text-xs font-bold text-[#352119] hover:border-[#352119] transition mb-5">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Berita
            </a>
            <div class="flex flex-wrap items-center gap-3 text-xs text-[#72503A] mb-3 font-semibold">
                <span class="px-3 py-1 rounded-full bg-[#F3EBDD] text-[#352119] font-extrabold">{{ $newsPost->category }}</span>
                <span>{{ $newsPost->published_at?->format('d M Y, H:i') }} WIB</span>
                @if($newsPost->author)
                    <span>Oleh {{ $newsPost->author->name }}</span>
                @endif
                <span>{{ $newsPost->views_count }} kali dibaca</span>
            </div>
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#352119] leading-tight">{{ $newsPost->title }}</h1>
            <p class="text-base sm:text-lg text-[#493025]/85 mt-3 leading-relaxed">{{ $newsPost->excerpt }}</p>
        </div>

        @if($newsPost->thumbnail_url)
            <div class="rounded-3xl overflow-hidden border-2 border-[#352119] max-h-[28rem]">
                <img src="{{ $newsPost->thumbnail_url }}" alt="{{ $newsPost->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <div class="bg-white rounded-3xl border-2 border-[#C5A46D]/30 p-6 sm:p-10 text-[#493025] leading-relaxed rich-content">
            {!! $newsPost->content !!}
        </div>

        @php
            $shareUrl = urlencode(url()->current());
            $shareText = urlencode($newsPost->title . ' — HIMA ASA');
        @endphp
        <div class="bg-[#F3EBDD] rounded-3xl border-2 border-[#C5A46D]/35 p-5 sm:p-6 flex flex-wrap items-center justify-between gap-4">
            <span class="text-sm font-extrabold text-[#352119]">Bagikan Berita Ini:</span>
            <div class="flex flex-wrap items-center gap-2.5 text-xs font-bold">
                <a href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#352119] text-[#FCF9F3] hover:bg-[#493025] transition">
                    <i data-lucide="message-circle" class="w-4 h-4"></i> WhatsApp
                </a>
                <a href="https://twitter.com/intent/tweet?text={{ $shareText }}&url={{ $shareUrl }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#72503A] text-white hover:bg-[#493025] transition">
                    <i data-lucide="share-2" class="w-4 h-4"></i> X / Twitter
                </a>
                <button type="button"
                        onclick="navigator.clipboard.writeText(window.location.href).then(() => { this.textContent = 'Link Tersalin!'; setTimeout(() => { this.textContent = 'Salin Link'; }, 2000); })"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border-2 border-[#352119]/25 bg-white text-[#352119] hover:border-[#352119] transition cursor-pointer">
                    Salin Link
                </button>
            </div>
        </div>

        @if($related->isNotEmpty())
            <div class="pt-6 border-t-2 border-[#C5A46D]/25">
                <h2 class="font-display text-xl font-extrabold text-[#352119] mb-5">Berita Lainnya</h2>
                <div class="grid sm:grid-cols-3 gap-5">
                    @foreach($related as $item)
                        <a href="{{ route('news.show', $item) }}" class="bg-white rounded-3xl border-2 border-[#C5A46D]/30 p-5 hover:border-[#352119] transition">
                            <span class="text-[11px] font-extrabold text-[#72503A]">{{ $item->category }}</span>
                            <h3 class="font-display font-bold text-sm text-[#352119] mt-1 line-clamp-2">{{ $item->title }}</h3>
                            <p class="text-xs text-[#72503A] mt-2">{{ $item->published_at?->format('d M Y') }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </article>
@endsection
