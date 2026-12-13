@extends('layouts.app')

@section('title', 'Struktur Kabinet — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <section class="bg-[#352119] text-white py-8 sm:py-10 border-b border-[#C5A46D]/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[#E0C995]">Struktur Kabinet</p>
                <h1 class="font-display text-3xl sm:text-4xl font-extrabold mt-1">{{ $orgSettings['cabinet_name'] ?? 'Kabinet HIMA ASA' }}</h1>
                <p class="text-[#F3EBDD]/80 text-sm mt-1.5 max-w-2xl">{{ $orgSettings['cabinet_philosophy'] ?? '' }}</p>
            </div>
            <span class="px-3.5 py-1.5 rounded-lg bg-[#493025] border border-[#C5A46D]/40 text-xs font-bold text-[#E0C995] self-start sm:self-auto">
                Periode {{ $orgSettings['cabinet_period'] ?? '2026/2027' }}
            </span>
        </div>
    </section>

    <section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
        @if($coreLeaders->isNotEmpty())
            <div>
                <h2 class="font-display text-xl font-extrabold text-[#352119] mb-6 pb-2 border-b border-[#C5A46D]/30">Pimpinan Inti</h2>
                <div class="grid md:grid-cols-2 gap-6">
                    @foreach($coreLeaders as $member)
                        <div class="bg-white rounded-2xl border border-[#C5A46D]/35 p-5 flex items-center gap-5">
                            <div class="w-24 h-24 rounded-xl bg-[#352119] overflow-hidden shrink-0">
                                @if($member->photo_url)
                                    <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-[#72503A]">{{ $member->position }}</p>
                                <h3 class="font-display text-lg font-extrabold text-[#352119] mt-0.5">{{ $member->name }}</h3>
                                <p class="text-xs text-[#72503A] mt-1">{{ $member->study_program }} {{ $member->batch_year ? '· ' . $member->batch_year : '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @foreach([
            ['title' => 'Sekretaris & Bendahara', 'items' => $secretariesTreasurers],
            ['title' => 'Koordinator / Kepala Divisi', 'items' => $coordinators],
            ['title' => 'Anggota Pengurus', 'items' => $staff],
        ] as $group)
            @if($group['items']->isNotEmpty())
                <div>
                    <h2 class="font-display text-xl font-extrabold text-[#352119] mb-6 pb-2 border-b border-[#C5A46D]/30">{{ $group['title'] }}</h2>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach($group['items'] as $member)
                            <div class="bg-white rounded-2xl border border-[#C5A46D]/30 p-4">
                                <div class="aspect-4/3 rounded-xl bg-[#F3EBDD] overflow-hidden mb-3">
                                    @if($member->photo_url)
                                        <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <p class="text-[11px] font-bold uppercase text-[#72503A]">{{ $member->position }}</p>
                                <h3 class="font-bold text-sm text-[#352119] mt-0.5">{{ $member->name }}</h3>
                                <p class="text-xs text-[#72503A]/80 mt-0.5">{{ $member->study_program }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </section>
@endsection
