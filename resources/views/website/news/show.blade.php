@extends('layouts.app')

@section('title', $newsPost->title . ' — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <article class="py-12 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div>
            <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#72503A] hover:underline mb-4">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Berita
            </a>
            <div class="flex flex-wrap items-center gap-3 text-xs text-[#72503A] mb-3">
                <span class="px-2.5 py-1 rounded-full bg-[#F3EBDD] text-[#352119] font-bold">{{ $newsPost->category }}</span>
                <span>{{ $newsPost->published_at?->format('d M Y, H:i') }} WIB</span>
                @if($newsPost->author)
                    <span>Oleh {{ $newsPost->author->name }}</span>
                @endif
                <span>{{ $newsPost->views_count }} kali dibaca</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#352119] leading-tight">{{ $newsPost->title }}</h1>
            <p class="text-lg text-[#493025]/80 mt-3">{{ $newsPost->excerpt }}</p>
        </div>

        @if($newsPost->thumbnail_url)
            <div class="rounded-2xl overflow-hidden border border-[#C5A46D]/30 max-h-96">
                <img src="{{ $newsPost->thumbnail_url }}" alt="{{ $newsPost->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-[#C5A46D]/30 p-6 sm:p-10 text-[#493025] leading-relaxed rich-content">
            {!! $newsPost->content !!}
        </div>

        @php
            $shareUrl = urlencode(url()->current());
            $shareText = urlencode($newsPost->title . ' — HIMA ASA');
        @endphp
        <div class="bg-[#FCF9F3] rounded-2xl border border-stone-200 p-5 flex flex-wrap items-center justify-between gap-4">
            <span class="text-sm font-bold text-[#352119]">Bagikan Berita Ini:</span>
            <div class="flex flex-wrap items-center gap-2.5 text-xs font-bold">
                <a href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition">
                    <i data-lucide="message-circle" class="w-4 h-4"></i> WhatsApp
                </a>
                <a href="https://twitter.com/intent/tweet?text={{ $shareText }}&url={{ $shareUrl }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-stone-800 text-white hover:bg-stone-900 transition">
                    <i data-lucide="share-2" class="w-4 h-4"></i> X / Twitter
                </a>
                <button type="button"
                        onclick="navigator.clipboard.writeText(window.location.href).then(() => { this.textContent = 'Link Tersalin!'; setTimeout(() => { this.textContent = 'Salin Link'; }, 2000); })"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-stone-300 bg-white text-[#352119] hover:bg-stone-100 transition cursor-pointer">
                    Salin Link
                </button>
            </div>
        </div>

        @if($related->isNotEmpty())
            <div class="pt-6 border-t border-[#C5A46D]/30">
                <h2 class="text-xl font-extrabold text-[#352119] mb-4">Berita Lainnya</h2>
                <div class="grid sm:grid-cols-3 gap-4">
                    @foreach($related as $item)
                        <a href="{{ route('news.show', $item) }}" class="bg-white rounded-2xl border border-[#C5A46D]/30 p-4 hover:shadow-sm transition">
                            <span class="text-[11px] font-bold text-[#72503A]">{{ $item->category }}</span>
                            <h3 class="font-bold text-sm text-[#352119] mt-1 line-clamp-2">{{ $item->title }}</h3>
                            <p class="text-xs text-[#72503A] mt-2">{{ $item->published_at?->format('d M Y') }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </article>
@endsection
