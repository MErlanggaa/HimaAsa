@extends('layouts.admin')

@section('title', 'Dashboard Overview — Admin HIMA ASA')
@section('page_title', 'Dashboard Overview')

@section('content')
    @if($electionStats)
        <div class="space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#78350F]">Ringkasan Sistem E-Voting</span>
                    <h2 class="text-xl font-extrabold text-[#3E2723]">{{ $election->title }}</h2>
                </div>
                <span class="px-3.5 py-1.5 rounded-full bg-blue-100 text-blue-900 text-xs font-bold">
                    Status: {{ $electionStats['status']->label() }}
                </span>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Total Terdaftar</p>
                    <p class="text-2xl font-extrabold text-[#3E2723] mt-1">{{ $electionStats['total_registered'] }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Memenuhi Syarat</p>
                    <p class="text-2xl font-extrabold text-[#78350F] mt-1">{{ $electionStats['eligible_voters'] }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Sudah Voting</p>
                    <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $electionStats['voted_count'] }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Belum Voting</p>
                    <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $electionStats['not_voted_count'] }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Partisipasi</p>
                    <p class="text-2xl font-extrabold text-[#78350F] mt-1">{{ $electionStats['participation_rate'] }}%</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Pasangan Calon</p>
                    <p class="text-2xl font-extrabold text-[#3E2723] mt-1">{{ $electionStats['candidates_count'] }}</p>
                </div>
            </div>

            @php
                $participationDonut = [
                    'type' => 'doughnut',
                    'data' => [
                        'labels' => ['Sudah Voting', 'Belum Voting'],
                        'datasets' => [[
                            'data' => [$electionStats['voted_count'], $electionStats['not_voted_count']],
                            'backgroundColor' => ['#92400E', '#CBD5E1'],
                        ]],
                    ],
                    'options' => ['responsive' => true, 'cutout' => '68%'],
                ];

                $prodiChart = [
                    'type' => 'bar',
                    'data' => [
                        'labels' => $prodiParticipation->pluck('study_program')->values(),
                        'datasets' => [
                            [
                                'label' => 'Pemilih Layak',
                                'data' => $prodiParticipation->pluck('eligible_total')->values(),
                                'backgroundColor' => '#CBD5E1',
                                'borderRadius' => 6,
                            ],
                            [
                                'label' => 'Sudah Memilih',
                                'data' => $prodiParticipation->pluck('voted_total')->values(),
                                'backgroundColor' => '#3E2723',
                                'borderRadius' => 6,
                            ],
                        ],
                    ],
                    'options' => ['responsive' => true],
                ];
            @endphp

            <div class="grid lg:grid-cols-12 gap-6">
                <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5">
                    <h3 class="font-bold text-sm text-[#3E2723] mb-4">Rasio Partisipasi Pemilih</h3>
                    <div class="max-w-64 mx-auto">
                        <canvas data-chart-config='@json($participationDonut)'></canvas>
                    </div>
                </div>
                <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-5">
                    <h3 class="font-bold text-sm text-[#3E2723] mb-4">Partisipasi per Program Studi</h3>
                    <canvas data-chart-config='@json($prodiChart)' class="max-h-64"></canvas>
                </div>
            </div>
        </div>
    @endif

    @if($websiteStats)
        <div class="space-y-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#78350F]">Ringkasan Konten Website</span>
                <h2 class="text-xl font-extrabold text-[#3E2723]">Informasi Organisasi & Layanan</h2>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-7 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Divisi</p>
                    <p class="text-2xl font-extrabold text-[#3E2723] mt-1">{{ $websiteStats['divisions_count'] }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Pengurus Aktif</p>
                    <p class="text-2xl font-extrabold text-[#3E2723] mt-1">{{ $websiteStats['cabinet_count'] }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Program Kerja</p>
                    <p class="text-2xl font-extrabold text-[#3E2723] mt-1">{{ $websiteStats['programs_count'] }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Berita Terbit</p>
                    <p class="text-2xl font-extrabold text-[#3E2723] mt-1">{{ $websiteStats['news_count'] }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Foto Galeri</p>
                    <p class="text-2xl font-extrabold text-[#3E2723] mt-1">{{ $websiteStats['gallery_count'] }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Aspirasi Baru</p>
                    <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $websiteStats['new_aspirations'] }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs text-slate-500">Pesan Kontak</p>
                    <p class="text-2xl font-extrabold text-[#78350F] mt-1">{{ $websiteStats['unread_messages'] }}</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-sm text-[#3E2723]">Aspirasi Mahasiswa Terbaru</h3>
                    <a href="{{ route('admin.website.aspirations.index') }}" class="text-xs font-bold text-[#78350F] hover:underline">Kelola Semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs uppercase text-slate-500 border-b border-slate-200">
                            <tr>
                                <th class="py-2 pr-4">Kode</th>
                                <th class="py-2 pr-4">Pengirim</th>
                                <th class="py-2 pr-4">Topik</th>
                                <th class="py-2 pr-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentAspirations as $asp)
                                <tr>
                                    <td class="py-2.5 pr-4 font-mono text-xs">{{ $asp->tracking_code }}</td>
                                    <td class="py-2.5 pr-4">{{ $asp->displaySender() }}</td>
                                    <td class="py-2.5 pr-4 font-medium">{{ $asp->subject }}</td>
                                    <td class="py-2.5 pr-4"><span class="px-2 py-0.5 rounded-full bg-slate-100 text-xs font-semibold">{{ $asp->status->label() }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-4 text-center text-slate-400">Belum ada aspirasi masuk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection
