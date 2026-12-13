@extends('layouts.app')

@section('title', $division->name . ' — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <section class="bg-[#352119] text-white py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('divisions.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#E0C995] hover:underline mb-4">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Daftar Divisi
            </a>
            <h1 class="text-3xl sm:text-4xl font-extrabold">{{ $division->name }}</h1>
            @if($division->tagline)
                <p class="text-teal-300 font-semibold mt-2">{{ $division->tagline }}</p>
            @endif
            <p class="text-slate-300 mt-3 max-w-3xl leading-relaxed">{{ $division->description }}</p>
        </div>
    </section>

    <section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        @if(!empty($division->focus_areas))
            <div class="bg-white rounded-2xl border border-[#C5A46D]/30 p-6">
                <h2 class="text-lg font-bold text-[#352119] mb-4">Fokus Bidang</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($division->focus_areas as $area)
                        <span class="px-3 py-1.5 rounded-xl bg-[#F3EBDD] text-[#352119] text-xs font-semibold">{{ $area }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        <div>
            <h2 class="text-2xl font-extrabold text-[#352119] mb-6">Anggota Divisi</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @forelse($division->members as $member)
                    <div class="bg-white rounded-2xl border border-[#C5A46D]/30 p-5 shadow-xs">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-[#352119] text-[#E0C995] font-bold flex items-center justify-center shrink-0 overflow-hidden">
                                @if($member->photo_url)
                                    <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                @else
                                    {{ collect(explode(' ', $member->name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}
                                @endif
                            </div>
                            <div>
                                <h3 class="font-bold text-sm text-[#352119]">{{ $member->name }}</h3>
                                <p class="text-xs font-semibold text-[#72503A]">{{ $member->position }}</p>
                                <p class="text-[11px] text-[#72503A]">{{ $member->study_program }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-[#72503A] text-sm">Belum ada anggota terdaftar pada divisi ini.</p>
                @endforelse
            </div>
        </div>

        <div>
            <h2 class="text-2xl font-extrabold text-[#352119] mb-6">Program Kerja Divisi</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($division->workPrograms as $program)
                    <a href="{{ route('programs.show', $program) }}" class="bg-white rounded-2xl border border-[#C5A46D]/30 p-6 hover:shadow-md transition">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#F3EBDD] text-[#493025] text-[11px] font-bold">{{ $program->statusLabel() }}</span>
                        <h3 class="text-lg font-bold text-[#352119] mt-2">{{ $program->title }}</h3>
                        <p class="text-sm text-[#493025]/80 mt-2 line-clamp-3">{{ $program->summary }}</p>
                    </a>
                @empty
                    <p class="text-[#72503A] text-sm">Belum ada program kerja tercatat untuk divisi ini.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
