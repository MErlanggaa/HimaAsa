@extends('layouts.app')

@section('title', 'Divisi Organisasi — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <x-page-header
        eyebrow="Pilar Organisasi"
        title="Divisi HIMA ASA"
        description="Bidang gerak, fokus program, dan jajaran pengurus di setiap divisi."
    />

    <section class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($divisions->isEmpty())
            <p class="text-center text-[#72503A] py-12">Data akan segera diupdate.</p>
        @else
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($divisions as $idx => $division)
                    <a href="{{ route('divisions.show', $division) }}" class="group bg-white rounded-3xl border-2 border-[#352119]/20 p-7 flex flex-col justify-between hover:border-[#352119] hover:shadow-[6px_6px_0px_0px_#352119] hover:-translate-y-1 transition">
                        <div>
                            <div class="flex items-center justify-between gap-3 mb-5">
                                <span class="w-10 h-10 rounded-2xl bg-[#352119] text-[#E0C995] font-mono text-xs font-extrabold flex items-center justify-center">
                                    0{{ $idx + 1 }}
                                </span>
                                <span class="text-xs font-bold text-[#72503A]">{{ $division->members_count }} Anggota · {{ $division->work_programs_count }} Proker</span>
                            </div>
                            <h2 class="font-display text-xl font-extrabold text-[#352119] group-hover:text-[#72503A] transition">{{ $division->name }}</h2>
                            @if($division->tagline)
                                <p class="text-xs font-bold text-[#72503A] mt-1">{{ $division->tagline }}</p>
                            @endif
                            <p class="text-sm text-[#493025]/85 mt-3 leading-relaxed line-clamp-3">{{ $division->description }}</p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-[#F3EBDD] flex items-center justify-between text-xs font-extrabold text-[#352119]">
                            <span>Detail Divisi</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 text-[#72503A] group-hover:translate-x-1 transition"></i>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection
