@extends('layouts.app')

@section('title', $division->name . ' — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <x-page-header
        :eyebrow="$division->tagline ?: 'Divisi HIMA ASA'"
        :title="$division->name"
        :description="$division->description"
    >
        <x-slot:actions>
            <a href="{{ route('divisions.index') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-white border-2 border-[#C5A46D]/40 text-xs font-bold text-[#352119] hover:border-[#352119] transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Semua Divisi</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    <section class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
        @if(!empty($division->focus_areas))
            <div class="bg-white rounded-3xl border-2 border-[#C5A46D]/30 p-6 sm:p-8">
                <h2 class="font-display text-lg font-extrabold text-[#352119] mb-4">Fokus Bidang</h2>
                <div class="flex flex-wrap gap-2.5">
                    @foreach($division->focus_areas as $area)
                        <span class="px-4 py-1.5 rounded-full bg-[#F3EBDD] text-[#352119] text-xs font-bold">{{ $area }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        <div>
            <h2 class="font-display text-2xl font-extrabold text-[#352119] mb-6">Anggota Divisi</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($division->members as $member)
                    <div class="bg-white rounded-3xl border-2 border-[#C5A46D]/30 p-6 text-center hover:border-[#352119] transition">
                        <div class="w-24 h-24 mx-auto rounded-full bg-[#F3EBDD] border-2 border-[#C5A46D]/50 text-[#352119] font-extrabold flex items-center justify-center overflow-hidden mb-4">
                            @if($member->photo_url)
                                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                            @else
                                {{ collect(explode(' ', $member->name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}
                            @endif
                        </div>
                        <h3 class="font-display font-extrabold text-sm text-[#352119]">{{ $member->name }}</h3>
                        <p class="text-xs font-bold text-[#72503A] mt-0.5">{{ $member->position }}</p>
                        <p class="text-[11px] text-[#493025]/75 mt-0.5">{{ $member->study_program }}</p>
                    </div>
                @empty
                    <p class="col-span-full text-[#72503A] text-sm">Data akan segera diupdate.</p>
                @endforelse
            </div>
        </div>

        <div>
            <h2 class="font-display text-2xl font-extrabold text-[#352119] mb-6">Program Kerja Divisi</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($division->workPrograms as $program)
                    <a href="{{ route('programs.show', $program) }}" class="bg-white rounded-3xl border-2 border-[#352119] p-6 hover:shadow-[6px_6px_0px_0px_#352119] hover:-translate-y-1 transition flex flex-col justify-between">
                        <div>
                            <span class="inline-block px-3 py-1 rounded-full bg-[#F3EBDD] text-[#352119] text-[11px] font-extrabold">{{ $program->statusLabel() }}</span>
                            <h3 class="font-display text-lg font-extrabold text-[#352119] mt-3">{{ $program->title }}</h3>
                            <p class="text-sm text-[#493025]/85 mt-2 line-clamp-3">{{ $program->summary }}</p>
                        </div>
                        <span class="mt-4 text-xs font-extrabold text-[#72503A]">Lihat Detail</span>
                    </a>
                @empty
                    <p class="col-span-full text-[#72503A] text-sm">Data akan segera diupdate.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
