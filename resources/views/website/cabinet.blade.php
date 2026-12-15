@extends('layouts.app')

@section('title', 'Struktur Kabinet — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <x-page-header
        eyebrow="Struktur Kabinet · Periode {{ $orgSettings['cabinet_period'] ?? '2026/2027' }}"
        :title="$orgSettings['cabinet_name'] ?? 'Kabinet HIMA ASA'"
        :description="$orgSettings['cabinet_philosophy'] ?? null"
    >
        <x-slot:actions>
            @if($coreLeaders->isNotEmpty())
                <a href="#pimpinan-inti" class="px-4 py-2 rounded-full bg-[#352119] text-[#FCF9F3] text-xs font-bold hover:bg-[#493025] transition">Pimpinan Inti</a>
            @endif
            @if($secretariesTreasurers->isNotEmpty())
                <a href="#sekretaris-bendahara" class="px-4 py-2 rounded-full bg-white border-2 border-[#C5A46D]/35 text-[#352119] text-xs font-bold hover:border-[#352119] transition">Sekretaris & Bendahara</a>
            @endif
            @if($coordinators->isNotEmpty())
                <a href="#koordinator-divisi" class="px-4 py-2 rounded-full bg-white border-2 border-[#C5A46D]/35 text-[#352119] text-xs font-bold hover:border-[#352119] transition">Koordinator Divisi</a>
            @endif
            @if($staff->isNotEmpty())
                <a href="#anggota-pengurus" class="px-4 py-2 rounded-full bg-white border-2 border-[#C5A46D]/35 text-[#352119] text-xs font-bold hover:border-[#352119] transition">Anggota Pengurus</a>
            @endif
        </x-slot:actions>
    </x-page-header>

    <section class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        @if($coreLeaders->isNotEmpty())
            <div id="pimpinan-inti" class="scroll-mt-24">
                <div class="text-center mb-8">
                    <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#72503A]">Kepengurusan</p>
                    <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#352119] mt-1">Pimpinan Inti</h2>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 justify-center">
                    @foreach($coreLeaders as $member)
                        <div class="group bg-white rounded-3xl border-2 border-[#352119] p-6 text-center hover:-translate-y-1.5 hover:shadow-[6px_6px_0px_0px_#352119] transition">
                            <div class="w-40 h-40 mx-auto rounded-full bg-[#F3EBDD] border-2 border-[#C5A46D]/60 overflow-hidden mb-5">
                                @if($member->photo_url)
                                    <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center font-display text-3xl font-extrabold text-[#352119]">
                                        {{ collect(explode(' ', $member->name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}
                                    </div>
                                @endif
                            </div>
                            <h3 class="font-display text-lg font-extrabold text-[#352119]">{{ $member->name }}</h3>
                            <p class="text-xs font-extrabold uppercase tracking-wider text-[#72503A] mt-1">{{ $member->position }}</p>
                            <p class="text-xs text-[#493025]/75 mt-1">{{ $member->study_program }}{{ $member->batch_year ? ' · ' . $member->batch_year : '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @foreach([
            ['id' => 'sekretaris-bendahara', 'title' => 'Sekretaris & Bendahara', 'items' => $secretariesTreasurers],
            ['id' => 'koordinator-divisi', 'title' => 'Koordinator / Kepala Divisi', 'items' => $coordinators],
            ['id' => 'anggota-pengurus', 'title' => 'Anggota Pengurus', 'items' => $staff],
        ] as $group)
            @if($group['items']->isNotEmpty())
                <div id="{{ $group['id'] }}" class="scroll-mt-24">
                    <div class="flex items-center justify-between border-b-2 border-[#C5A46D]/25 pb-3 mb-8">
                        <h2 class="font-display text-2xl font-extrabold text-[#352119]">{{ $group['title'] }}</h2>
                        <span class="text-xs font-bold text-[#72503A]">{{ $group['items']->count() }} Pengurus</span>
                    </div>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($group['items'] as $member)
                            <div class="group bg-white rounded-3xl border-2 border-[#C5A46D]/30 p-6 text-center hover:-translate-y-1.5 hover:border-[#352119] transition">
                                <div class="w-32 h-32 mx-auto rounded-full bg-[#F3EBDD] border-2 border-[#C5A46D]/50 overflow-hidden mb-4">
                                    @if($member->photo_url)
                                        <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center font-display text-xl font-extrabold text-[#352119]">
                                            {{ collect(explode(' ', $member->name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}
                                        </div>
                                    @endif
                                </div>
                                <h3 class="font-display font-extrabold text-sm text-[#352119]">{{ $member->name }}</h3>
                                <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#72503A] mt-1">{{ $member->position }}</p>
                                <p class="text-xs text-[#493025]/75 mt-1">{{ $member->study_program }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </section>
@endsection
