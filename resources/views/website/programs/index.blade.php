@extends('layouts.app')

@section('title', 'Program Kerja — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <x-page-header
        eyebrow="Rencana & Realisasi"
        title="Program Kerja HIMA ASA"
        description="Daftar program kerja strategis seluruh divisi beserta status pelaksanaan dan dokumentasinya."
    />

    <section class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <form method="GET" class="bg-white rounded-3xl border-2 border-[#C5A46D]/30 p-4 sm:p-5 flex flex-wrap items-center gap-3">
            <select name="division" class="rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2 text-sm text-[#352119]">
                <option value="">Semua Divisi</option>
                @foreach($divisions as $div)
                    <option value="{{ $div->id }}" @selected(request('division') == $div->id)>{{ $div->name }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-xl border-2 border-[#C5A46D]/35 bg-[#FCF9F3] px-3.5 py-2 text-sm text-[#352119]">
                <option value="">Semua Status</option>
                <option value="planned" @selected(request('status') === 'planned')>Direncanakan</option>
                <option value="ongoing" @selected(request('status') === 'ongoing')>Sedang Berjalan</option>
                <option value="completed" @selected(request('status') === 'completed')>Terlaksana</option>
            </select>
            <button type="submit" class="px-5 py-2 rounded-full bg-[#352119] text-[#FCF9F3] text-sm font-bold hover:bg-[#493025] transition cursor-pointer">Filter</button>
            @if(request()->hasAny(['division', 'status']))
                <a href="{{ route('programs.index') }}" class="text-sm font-bold text-[#72503A] hover:underline">Reset</a>
            @endif
        </form>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($programs as $program)
                <article class="group bg-white rounded-3xl border-2 border-[#352119] overflow-hidden hover:shadow-[6px_6px_0px_0px_#352119] hover:-translate-y-1 transition flex flex-col">
                    <div class="aspect-4/3 bg-[#F3EBDD] relative border-b-2 border-[#352119] overflow-hidden">
                        @if($program->cover_url)
                            <img src="{{ $program->cover_url }}" alt="{{ $program->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @endif
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white border border-[#352119]/20 text-[#352119] text-[11px] font-extrabold">
                            {{ $program->statusLabel() }}
                        </span>
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-wider text-[#72503A]">{{ $program->division?->name ?? 'Lintas Divisi' }}</p>
                            <h2 class="font-display text-lg font-extrabold text-[#352119] mt-1.5">
                                <a href="{{ route('programs.show', $program) }}" class="hover:text-[#72503A]">{{ $program->title }}</a>
                            </h2>
                            <p class="text-sm text-[#493025]/85 mt-2 line-clamp-3 leading-relaxed">{{ $program->summary }}</p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-[#F3EBDD] flex items-center justify-between text-xs text-[#72503A]">
                            <span class="font-medium">{{ $program->location ?: 'Kampus Terpadu' }}</span>
                            <a href="{{ route('programs.show', $program) }}" class="font-extrabold text-[#352119] hover:text-[#72503A]">Lihat Detail</a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-center text-[#72503A] py-10">Data akan segera diupdate.</p>
            @endforelse
        </div>

        <div>{{ $programs->links() }}</div>
    </section>
@endsection
