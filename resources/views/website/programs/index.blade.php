@extends('layouts.app')

@section('title', 'Program Kerja — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <section class="bg-[#352119] text-white py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-widest text-[#E0C995]">Rencana & Realisasi</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-2">Program Kerja HIMA ASA</h1>
            <p class="text-slate-300 mt-2 max-w-2xl">Daftar program kerja strategis seluruh divisi beserta status pelaksanaan dan dokumentasinya.</p>
        </div>
    </section>

    <section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <form method="GET" class="bg-white rounded-2xl border border-[#C5A46D]/30 p-4 flex flex-wrap items-center gap-3">
            <select name="division" class="rounded-xl border border-[#C5A46D]/40 px-3.5 py-2 text-sm">
                <option value="">Semua Divisi</option>
                @foreach($divisions as $div)
                    <option value="{{ $div->id }}" @selected(request('division') == $div->id)>{{ $div->name }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-xl border border-[#C5A46D]/40 px-3.5 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="planned" @selected(request('status') === 'planned')>Direncanakan</option>
                <option value="ongoing" @selected(request('status') === 'ongoing')>Sedang Berjalan</option>
                <option value="completed" @selected(request('status') === 'completed')>Terlaksana</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#352119] text-white text-sm font-semibold">Filter</button>
            @if(request()->hasAny(['division', 'status']))
                <a href="{{ route('programs.index') }}" class="text-sm text-[#72503A] hover:underline">Reset</a>
            @endif
        </form>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($programs as $program)
                <article class="bg-white rounded-2xl border border-[#C5A46D]/30 overflow-hidden shadow-xs flex flex-col">
                    <div class="h-44 bg-gradient-to-br from-[#352119] to-[#72503A] relative">
                        @if($program->cover_url)
                            <img src="{{ $program->cover_url }}" alt="{{ $program->title }}" class="w-full h-full object-cover">
                        @endif
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-white text-[#352119] text-[11px] font-bold">
                            {{ $program->statusLabel() }}
                        </span>
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-xs font-semibold text-[#72503A]">{{ $program->division?->name ?? 'Lintas Divisi' }}</p>
                            <h2 class="text-lg font-bold text-[#352119] mt-1">
                                <a href="{{ route('programs.show', $program) }}" class="hover:text-[#72503A]">{{ $program->title }}</a>
                            </h2>
                            <p class="text-sm text-[#493025]/80 mt-2 line-clamp-3">{{ $program->summary }}</p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-[#72503A]">
                            <span>{{ $program->location ?: 'Kampus Terpadu' }}</span>
                            <a href="{{ route('programs.show', $program) }}" class="font-bold text-[#72503A] hover:underline">Lihat Detail</a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-center text-[#72503A] py-10">Belum ada program kerja yang cocok dengan filter.</p>
            @endforelse
        </div>

        <div>{{ $programs->links() }}</div>
    </section>
@endsection
