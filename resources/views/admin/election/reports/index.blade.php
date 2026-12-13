@extends('layouts.admin')

@section('title', 'Hasil & Laporan Pemilihan — Admin HIMA ASA')
@section('page_title', 'Hasil & Laporan Pemilihan')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-3 no-print">
        <form method="GET">
            <select name="period_id" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-semibold">
                @foreach($periods as $p)
                    <option value="{{ $p->id }}" @selected($period?->id === $p->id)>{{ $p->title }} ({{ $p->period_label }})</option>
                @endforeach
            </select>
        </form>

        @if($period)
            <div class="flex flex-wrap gap-2">
                <form action="{{ route('admin.election.reports.toggle-publish', $period) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold cursor-pointer {{ $period->results_published ? 'bg-amber-500 text-[#3E2723]' : 'bg-emerald-700 text-white' }}">
                        {{ $period->results_published ? 'Sembunyikan Publikasi Hasil' : 'Publikasikan Hasil ke /pemilihan' }}
                    </button>
                </form>
                <a href="{{ route('admin.election.reports.export-csv', $period) }}" class="px-4 py-2 rounded-xl bg-[#3E2723] text-white text-xs font-bold">Export Rekap CSV</a>
                <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold">Cetak Laporan</button>
            </div>
        @endif
    </div>

    @if($period && $stats)
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-6">
            <div class="border-b border-slate-200 pb-4">
                <h2 class="text-xl font-extrabold text-[#3E2723]">{{ $period->title }}</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Periode {{ $period->period_label }} · Status: {{ $period->status->label() }} ·
                    Kerahasiaan Suara: Identitas pemilih terpisah total dari pilihan kandidat.
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div class="p-4 rounded-xl bg-[#FAF7F2] border border-slate-200">
                    <p class="text-xs text-slate-500">Pemilih Layak</p>
                    <p class="text-2xl font-extrabold text-[#3E2723]">{{ $stats['eligible_voters'] }}</p>
                </div>
                <div class="p-4 rounded-xl bg-[#FAF7F2] border border-slate-200">
                    <p class="text-xs text-slate-500">Sudah Memilih</p>
                    <p class="text-2xl font-extrabold text-emerald-700">{{ $stats['voted_count'] }}</p>
                </div>
                <div class="p-4 rounded-xl bg-[#FAF7F2] border border-slate-200">
                    <p class="text-xs text-slate-500">Belum Memilih</p>
                    <p class="text-2xl font-extrabold text-amber-600">{{ $stats['not_voted_count'] }}</p>
                </div>
                <div class="p-4 rounded-xl bg-[#FAF7F2] border border-slate-200">
                    <p class="text-xs text-slate-500">Partisipasi</p>
                    <p class="text-2xl font-extrabold text-[#78350F]">{{ $stats['participation_rate'] }}%</p>
                </div>
                <div class="p-4 rounded-xl bg-[#FAF7F2] border border-slate-200">
                    <p class="text-xs text-slate-500">Total Suara Sah</p>
                    <p class="text-2xl font-extrabold text-[#78350F]">{{ $stats['total_ballots'] }}</p>
                </div>
            </div>

            @php
                $totalBallots = max(1, $stats['total_ballots']);
                $resultChart = [
                    'type' => 'bar',
                    'data' => [
                        'labels' => $candidateResults->map(fn ($c) => "No. {$c->order_number}: {$c->chair_name} & {$c->vice_name}")->values(),
                        'datasets' => [[
                            'label' => 'Perolehan Suara',
                            'data' => $candidateResults->pluck('votes_count')->values(),
                            'backgroundColor' => ['#3E2723', '#92400E', '#D97706', '#78350F'],
                            'borderRadius' => 8,
                        ]],
                    ],
                    'options' => ['responsive' => true, 'plugins' => ['legend' => ['display' => false]]],
                ];
            @endphp

            <div class="grid lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-6 space-y-3">
                    <h3 class="font-bold text-sm text-[#3E2723]">Perolehan Suara Pasangan Calon (Agregat Anonim)</h3>
                    @foreach($candidateResults as $candidate)
                        @php $pct = $stats['total_ballots'] > 0 ? round(($candidate->votes_count / $totalBallots) * 100, 1) : 0; @endphp
                        <div class="p-4 rounded-xl bg-[#FAF7F2] border border-slate-200">
                            <div class="flex justify-between items-center mb-1.5">
                                <span class="font-bold text-sm text-[#3E2723]">#{{ $candidate->order_number }} — {{ $candidate->chair_name }} & {{ $candidate->vice_name }}</span>
                                <span class="font-extrabold text-sm text-[#3E2723]">{{ $candidate->votes_count }} suara ({{ $pct }}%)</span>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-slate-200 overflow-hidden">
                                <div class="h-full bg-[#3E2723]" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="lg:col-span-6">
                    <canvas data-chart-config='@json($resultChart)' class="max-h-72"></canvas>
                </div>
            </div>

            <div>
                <h3 class="font-bold text-sm text-[#3E2723] mb-3">Partisipasi Pemilih per Program Studi</h3>
                <table class="w-full text-sm text-left border border-slate-200 rounded-xl overflow-hidden">
                    <thead class="bg-[#FAF7F2] text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-2.5">Program Studi</th>
                            <th class="px-4 py-2.5">Pemilih Layak</th>
                            <th class="px-4 py-2.5">Sudah Memilih</th>
                            <th class="px-4 py-2.5">Persentase</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($prodiBreakdown as $row)
                            @php $prodiPct = $row->eligible_total > 0 ? round(($row->voted_total / $row->eligible_total) * 100, 1) : 0; @endphp
                            <tr>
                                <td class="px-4 py-2.5 font-semibold">{{ $row->study_program }}</td>
                                <td class="px-4 py-2.5">{{ $row->eligible_total }}</td>
                                <td class="px-4 py-2.5">{{ $row->voted_total }}</td>
                                <td class="px-4 py-2.5 font-bold text-[#78350F]">{{ $prodiPct }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
