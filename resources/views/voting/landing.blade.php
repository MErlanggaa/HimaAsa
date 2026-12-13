@extends('layouts.app')

@section('title', ($election?->title ?? 'E-Voting HIMA ASA') . ' — Portal Pemilihan')

@section('content')
    @php
        $logoUrl = !empty($orgSettings['logo_path'])
            ? (str_starts_with($orgSettings['logo_path'], '/') ? $orgSettings['logo_path'] : asset('storage/' . $orgSettings['logo_path']))
            : asset('images/logo-hima-asa.jpg');
    @endphp

    <section class="bg-[#352119] text-[#FCF9F3] border-b border-[#C5A46D]/30 py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ $logoUrl }}" alt="HIMA ASA" class="w-12 h-12 rounded-full object-cover ring-2 ring-[#C5A46D]">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-[#E0C995]">Sistem E-Voting Resmi</p>
                            <p class="text-xs text-[#F3EBDD]/75">{{ $orgSettings['org_full_name'] ?? 'Accounting Student Association' }}</p>
                        </div>
                    </div>

                    <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight text-white">
                        {{ $election?->title ?? 'Pemilihan Ketua dan Wakil Ketua HIMA ASA' }}
                    </h1>

                    @if($election)
                        <p class="text-[#F3EBDD]/80 text-sm sm:text-base leading-relaxed max-w-2xl">{{ $election->description }}</p>

                        <p class="text-xs font-semibold text-[#E0C995]">
                            Periode {{ $election->period_label }} · {{ $election->status->label() }} · {{ $election->candidates_count }} Pasangan Calon
                        </p>

                        <div class="pt-2 flex flex-wrap items-center gap-3">
                            @if($activeSession)
                                <a href="{{ route('voting.candidates') }}"
                                   class="px-6 py-3.5 rounded-xl bg-[#C5A46D] text-[#352119] font-extrabold text-sm hover:bg-[#E0C995] transition">
                                    Lanjutkan ke Halaman Kandidat
                                </a>
                            @elseif($election->isVotingOpen())
                                <a href="{{ route('voting.verify') }}"
                                   class="px-6 py-3.5 rounded-xl bg-[#C5A46D] text-[#352119] font-extrabold text-sm hover:bg-[#E0C995] transition">
                                    MULAI MEMILIH
                                </a>
                            @else
                                <button type="button" disabled
                                        class="px-6 py-3.5 rounded-xl bg-[#493025] text-[#F3EBDD]/50 font-bold text-sm cursor-not-allowed">
                                    Pemungutan Suara {{ $election->status->label() }}
                                </button>
                            @endif

                            <a href="#tata-cara" class="px-5 py-3.5 rounded-xl border border-[#C5A46D]/40 text-sm font-semibold text-[#E0C995] hover:bg-[#493025] transition">
                                Tata Cara Pemilihan
                            </a>
                        </div>
                    @else
                        <p class="text-sm text-[#F3EBDD]/80">Belum ada periode pemilihan yang aktif saat ini.</p>
                    @endif
                </div>

                @if($election)
                    <div class="lg:col-span-5 bg-[#493025] border border-[#C5A46D]/30 rounded-2xl p-6 sm:p-7 space-y-5">
                        <div class="flex items-center justify-between border-b border-[#C5A46D]/20 pb-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-[#E0C995]">Jadwal & Partisipasi</span>
                            @if($election->isVotingOpen())
                                <span class="text-xs font-mono text-[#E0C995]"
                                      data-countdown-target="{{ $election->ends_at->toIso8601String() }}">Memuat...</span>
                            @endif
                        </div>

                        <dl class="space-y-2.5 text-sm">
                            <div class="flex justify-between gap-4">
                                <dt class="text-[#F3EBDD]/70">Mulai</dt>
                                <dd class="font-bold text-white">{{ $election->starts_at->format('d M Y, H:i') }} WIB</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-[#F3EBDD]/70">Batas Akhir</dt>
                                <dd class="font-bold text-white">{{ $election->ends_at->format('d M Y, H:i') }} WIB</dd>
                            </div>
                        </dl>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if($election)
        <section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            @if($election->announcement_text)
                <div class="rounded-2xl bg-[#F3EBDD] border border-[#C5A46D]/40 p-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#72503A]">Pengumuman Panitia</p>
                    <p class="text-sm text-[#352119] mt-1.5 whitespace-pre-line leading-relaxed">{{ $election->announcement_text }}</p>
                </div>
            @endif

            @if($election->results_published && $publishedResults->isNotEmpty())
                @php
                    $totalPublishedVotes = max(1, $publishedResults->sum('votes_count'));
                    $chartConfig = [
                        'type' => 'bar',
                        'data' => [
                            'labels' => $publishedResults->map(fn ($c) => "No. {$c->order_number}: {$c->chair_name} & {$c->vice_name}")->values(),
                            'datasets' => [[
                                'label' => 'Perolehan Suara',
                                'data' => $publishedResults->pluck('votes_count')->values(),
                                'backgroundColor' => ['#352119', '#72503A', '#C5A46D', '#493025'],
                                'borderRadius' => 8,
                            ]],
                        ],
                        'options' => [
                            'responsive' => true,
                            'plugins' => ['legend' => ['display' => false]],
                        ],
                    ];
                @endphp
                <div class="bg-white rounded-2xl border border-[#C5A46D]/35 p-6 sm:p-8 space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-[#72503A]">Hasil Resmi Pemilihan</p>
                            <h2 class="font-display text-2xl font-extrabold text-[#352119]">Rekapitulasi Perolehan Suara</h2>
                        </div>
                        <span class="text-xs font-bold text-[#352119]">Total Suara Sah: {{ $publishedResults->sum('votes_count') }}</span>
                    </div>

                    <div class="grid lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-6 divide-y divide-[#C5A46D]/25">
                            @foreach($publishedResults as $candidate)
                                @php $pct = round(($candidate->votes_count / $totalPublishedVotes) * 100, 1); @endphp
                                <div class="py-3.5 first:pt-0 last:pb-0">
                                    <div class="flex items-center justify-between mb-1.5">
                                        <div>
                                            <span class="text-xs font-bold text-[#72503A]">Pasangan Calon #{{ $candidate->order_number }}</span>
                                            <h3 class="font-bold text-[#352119]">{{ $candidate->chair_name }} & {{ $candidate->vice_name }}</h3>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-lg font-extrabold text-[#352119]">{{ $candidate->votes_count }}</p>
                                            <p class="text-xs text-[#72503A]">{{ $pct }}%</p>
                                        </div>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-[#F3EBDD] overflow-hidden">
                                        <div class="h-full bg-[#352119]" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="lg:col-span-6">
                            <canvas data-chart-config='@json($chartConfig)' class="max-h-72"></canvas>
                        </div>
                    </div>
                </div>
            @endif

            @if($candidates->isNotEmpty())
                <div class="space-y-6">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-[#72503A]">Daftar Kandidat</p>
                        <h2 class="font-display text-2xl font-extrabold text-[#352119] mt-1">Pasangan Calon Ketua & Wakil Ketua</h2>
                    </div>

                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($candidates as $candidate)
                            <div class="bg-white rounded-2xl border border-[#C5A46D]/35 overflow-hidden flex flex-col">
                                <div class="bg-[#352119] text-white px-5 py-3 flex items-center justify-between">
                                    <span class="font-display font-bold text-sm">Pasangan Calon #{{ $candidate->order_number }}</span>
                                    <span class="text-xs text-[#E0C995] font-mono">{{ $candidate->order_number }}</span>
                                </div>
                                <div class="p-5 space-y-4 flex-1">
                                    <div class="grid grid-cols-2 gap-3 text-center text-xs">
                                        <div>
                                            <div class="aspect-square rounded-xl bg-[#F3EBDD] overflow-hidden mb-2">
                                                @if($candidate->chair_photo_url)
                                                    <img src="{{ $candidate->chair_photo_url }}" alt="{{ $candidate->chair_name }}" class="w-full h-full object-cover">
                                                @endif
                                            </div>
                                            <p class="font-bold text-[#352119]">{{ $candidate->chair_name }}</p>
                                            <p class="text-[#72503A]">Calon Ketua</p>
                                        </div>
                                        <div>
                                            <div class="aspect-square rounded-xl bg-[#F3EBDD] overflow-hidden mb-2">
                                                @if($candidate->vice_photo_url)
                                                    <img src="{{ $candidate->vice_photo_url }}" alt="{{ $candidate->vice_name }}" class="w-full h-full object-cover">
                                                @endif
                                            </div>
                                            <p class="font-bold text-[#352119]">{{ $candidate->vice_name }}</p>
                                            <p class="text-[#72503A]">Calon Wakil</p>
                                        </div>
                                    </div>
                                    <div class="space-y-2 text-xs text-[#493025]/85 pt-2 border-t border-[#F3EBDD]">
                                        <div>
                                            <p class="font-bold text-[#352119]">Visi:</p>
                                            <div class="rich-content line-clamp-3">{!! $candidate->vision !!}</div>
                                        </div>
                                        <div>
                                            <p class="font-bold text-[#352119]">Misi:</p>
                                            <div class="rich-content line-clamp-3">{!! $candidate->mission !!}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div id="tata-cara" class="grid lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-7 space-y-5">
                    <h2 class="font-display text-2xl font-extrabold text-[#352119]">Tata Cara Pemilihan</h2>
                    <ol class="divide-y divide-[#C5A46D]/30 border-y border-[#C5A46D]/30 bg-white rounded-2xl">
                        @foreach([
                            ['Buka Halaman Verifikasi', 'Klik tombol Mulai Memilih pada halaman pemilihan.'],
                            ['Isi NIM / NIDN, Nama & Angkatan', 'Masukkan NIM/NIDN, Nama Lengkap, dan pilih Angkatan atau Dosen sesuai data pemilih.'],
                            ['Tinjau Pasangan Calon', 'Pelajari visi, misi, dan program kerja masing-masing pasangan calon.'],
                            ['Konfirmasi Pilihan', 'Klik Pilih Pasangan Ini lalu konfirmasi. Data pemilih yang sudah memilih tidak dapat digunakan lagi.'],
                        ] as $idx => $step)
                            <li class="flex items-start gap-4 p-5">
                                <span class="font-mono text-xs font-bold text-[#C5A46D] pt-0.5">0{{ $idx + 1 }}</span>
                                <div>
                                    <h3 class="font-bold text-sm text-[#352119]">{{ $step[0] }}</h3>
                                    <p class="text-xs text-[#493025]/80 mt-1 leading-relaxed">{{ $step[1] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div class="lg:col-span-5 bg-[#352119] text-[#FCF9F3] rounded-2xl p-6 sm:p-8 space-y-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#E0C995]">Jaminan Kerahasiaan Suara</p>
                    <p class="text-sm text-[#F3EBDD]/85 leading-relaxed">
                        Identitas NIM/NIDN, Nama, dan Angkatan hanya dicatat untuk memastikan hak pilih digunakan tepat satu kali. Pilihan kandidat disimpan secara anonim dalam tabel terpisah tanpa relasi apa pun dengan identitas pemilih.
                    </p>
                </div>
            </div>
        </section>
    @endif
@endsection
