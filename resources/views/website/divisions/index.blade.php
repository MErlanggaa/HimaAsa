@extends('layouts.app')

@section('title', 'Divisi Organisasi — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <section class="bg-[#352119] text-white py-10 border-b border-[#C5A46D]/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-bold uppercase tracking-widest text-[#E0C995]">Pilar Organisasi</p>
            <h1 class="font-display text-3xl sm:text-4xl font-extrabold mt-1">Divisi HIMA ASA</h1>
            <p class="text-[#F3EBDD]/80 text-sm mt-1.5 max-w-2xl">Bidang gerak, fokus program, dan jajaran pengurus di setiap divisi.</p>
        </div>
    </section>

    <section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="divide-y divide-[#C5A46D]/30 border-y border-[#C5A46D]/30 bg-white rounded-2xl">
            @foreach($divisions as $idx => $division)
                <div class="p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="flex items-start gap-5">
                        <span class="font-mono text-sm font-bold text-[#C5A46D] pt-1">0{{ $idx + 1 }}</span>
                        <div class="space-y-2">
                            <h2 class="font-display text-xl font-extrabold text-[#352119]">{{ $division->name }}</h2>
                            @if($division->tagline)
                                <p class="text-xs font-bold text-[#72503A]">{{ $division->tagline }}</p>
                            @endif
                            <p class="text-sm text-[#493025]/85 max-w-3xl leading-relaxed">{{ $division->description }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-6 shrink-0 pl-9 lg:pl-0">
                        <div class="text-xs text-[#72503A] font-semibold">
                            <span>{{ $division->members_count }} Anggota</span> · <span>{{ $division->work_programs_count }} Proker</span>
                        </div>
                        <a href="{{ route('divisions.show', $division) }}" class="px-4 py-2 rounded-xl bg-[#352119] text-[#FCF9F3] text-xs font-bold hover:bg-[#493025] transition whitespace-nowrap">
                            Detail Divisi
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
