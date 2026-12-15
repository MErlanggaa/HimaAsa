@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'breadcrumb' => null,
])

<section class="relative bg-[#FCF9F3] pt-14 pb-12 sm:pt-18 sm:pb-16 border-b border-[#C5A46D]/25">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="max-w-3xl mx-auto space-y-3">
            @if($eyebrow)
                <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#72503A]">{{ $eyebrow }}</p>
            @endif

            <h1 class="font-display text-3xl sm:text-5xl font-extrabold tracking-tight text-[#352119] leading-[1.1]">
                {{ $title }}
            </h1>

            @if($description)
                <p class="text-sm sm:text-base text-[#493025]/85 leading-relaxed max-w-2xl mx-auto pt-1">
                    {{ $description }}
                </p>
            @endif

            @if(isset($actions))
                <div class="pt-4 flex flex-wrap items-center justify-center gap-2.5">
                    {{ $actions }}
                </div>
            @endif
        </div>
    </div>
</section>
