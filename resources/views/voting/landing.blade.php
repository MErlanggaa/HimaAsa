@extends('layouts.app')

@section('title', ($election?->title ?? 'E-Voting HIMA ASA') . ' — Portal Pemilihan')

@section('content')
    @php
        $logoUrl = !empty($orgSettings['logo_path'])
            ? (str_starts_with($orgSettings['logo_path'], '/') ? $orgSettings['logo_path'] : asset('storage/' . $orgSettings['logo_path']))
            : asset('images/logo-hima-asa.jpg');
    @endphp

    <section class="relative bg-[#FCF9F3] pt-10 pb-16 sm:pt-14 sm:pb-20 border-b border-[#C5A46D]/25">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ $logoUrl }}" alt="HIMA ASA" width="48" height="48" class="w-12 h-12 rounded-full object-cover ring-2 ring-[#C5A46D]">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-widest text-[#72503A]">Sistem E-Voting Resmi</p>
                            <p class="text-xs font-semibold text-[#493025]/80">{{ $orgSettings['org_full_name'] ?? 'Accounting Student Association' }}</p>
                        </div>
                    </div>

                    <h1 class="font-display text-3xl sm:text-5xl font-extrabold leading-[1.1] text-[#352119]">
                        {{ $election?->title ?? 'Pemilihan Ketua HIMA ASA' }}
                    </h1>

                    @if($election)
                        <p class="text-[#493025]/85 text-sm sm:text-base leading-relaxed max-w-2xl">{{ $election->description }}</p>

                        <p class="text-xs font-extrabold text-[#72503A]">
                            Periode {{ $election->period_label }} · {{ $election->status->label() }} · {{ $election->candidates_count }} Kandidat
                        </p>

                        <div class="pt-2 flex flex-wrap items-center gap-3">
                            @if($activeSession)
                                <a href="{{ route('voting.candidates') }}"
                                   class="px-6 py-3.5 rounded-full bg-[#352119] text-[#FCF9F3] font-extrabold text-sm hover:bg-[#493025] transition shadow-sm">
                                    Lanjutkan ke Halaman Kandidat
                                </a>
                            @elseif($election->isVotingOpen())
                                <a href="{{ route('voting.verify') }}"
                                   class="px-6 py-3.5 rounded-full bg-[#C5A46D] text-[#352119] font-extrabold text-sm hover:bg-[#E0C995] transition shadow-sm">
                                    MULAI MEMILIH
                                </a>
                            @else
                                <button type="button" disabled
                                        class="px-6 py-3.5 rounded-full bg-[#F3EBDD] text-[#72503A] font-bold text-sm cursor-not-allowed">
                                    Pemungutan Suara {{ $election->status->label() }}
                                </button>
                            @endif

                            <a href="#tata-cara" class="px-5 py-3.5 rounded-full border-2 border-[#352119]/25 text-sm font-bold text-[#352119] hover:border-[#352119] transition">
                                Tata Cara Pemilihan
                            </a>
                        </div>
                    @else
                        <p class="text-sm text-[#493025]/80">Belum ada periode pemilihan yang aktif saat ini.</p>
                    @endif
                </div>

                @if($election)
                    <div class="lg:col-span-5 bg-[#352119] text-[#FCF9F3] border-2 border-[#352119] rounded-3xl p-6 sm:p-8 space-y-5 shadow-[6px_6px_0px_0px_#C5A46D]">
                        <div class="flex items-center justify-between border-b border-[#C5A46D]/25 pb-3">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-[#E0C995]">Jadwal Pemilihan</span>
                            @if($election->isVotingOpen())
                                <span class="text-xs font-mono text-[#E0C995]"
                                      data-countdown-target="{{ $election->ends_at->toIso8601String() }}">Memuat...</span>
                            @endif
                        </div>

                        <dl class="space-y-3 text-sm">
                            <div class="flex justify-between gap-4">
                                <dt class="text-[#F3EBDD]/75">Mulai</dt>
                                <dd class="font-bold text-white">{{ $election->starts_at->format('d M Y, H:i') }} WIB</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-[#F3EBDD]/75">Batas Akhir</dt>
                                <dd class="font-bold text-white">{{ $election->ends_at->format('d M Y, H:i') }} WIB</dd>
                            </div>
                        </dl>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if($election)
        <section class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
            @if($election->announcement_text)
                <div class="rounded-3xl bg-[#F3EBDD] border-2 border-[#C5A46D]/40 p-6 sm:p-7">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#72503A]">Pengumuman Panitia</p>
                    <p class="text-sm text-[#352119] mt-2 whitespace-pre-line leading-relaxed">{{ $election->announcement_text }}</p>
                </div>
            @endif

            @if($election->results_published && $publishedResults->isNotEmpty())
                @php
                    $totalPublishedVotes = max(1, $publishedResults->sum('votes_count'));
                    $chartConfig = [
                        'type' => 'bar',
                        'data' => [
                            'labels' => $publishedResults->map(fn ($c) => "No. {$c->order_number}: {$c->chair_name}")->values(),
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
                <div class="bg-white rounded-3xl border-2 border-[#352119] p-6 sm:p-8 space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-wider text-[#72503A]">Hasil Resmi Pemilihan</p>
                            <h2 class="font-display text-2xl font-extrabold text-[#352119]">Rekapitulasi Perolehan Suara</h2>
                        </div>
                        <span class="text-xs font-extrabold text-[#352119]">Total Suara Sah: {{ $publishedResults->sum('votes_count') }}</span>
                    </div>

                    <div class="grid lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-6 divide-y divide-[#C5A46D]/25">
                            @foreach($publishedResults as $candidate)
                                @php $pct = round(($candidate->votes_count / $totalPublishedVotes) * 100, 1); @endphp
                                <div class="py-3.5 first:pt-0 last:pb-0">
                                    <div class="flex items-center justify-between mb-1.5">
                                        <div>
                                            <span class="text-xs font-bold text-[#72503A]">Kandidat #{{ $candidate->order_number }}</span>
                                            <h3 class="font-bold text-[#352119]">{{ $candidate->chair_name }}</h3>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-lg font-extrabold text-[#352119]">{{ $candidate->votes_count }}</p>
                                            <p class="text-xs text-[#72503A]">{{ $pct }}%</p>
                                        </div>
                                    </div>
                                    <div class="w-full h-2.5 rounded-full bg-[#F3EBDD] overflow-hidden">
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
                        <p class="text-xs font-extrabold uppercase tracking-widest text-[#72503A]">Daftar Kandidat</p>
                        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#352119] mt-1">Calon Ketua HIMA ASA</h2>
                    </div>

                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-7">
                        @foreach($candidates as $candidate)
                            <div class="bg-white rounded-3xl border-2 border-[#352119] overflow-hidden flex flex-col hover:shadow-[6px_6px_0px_0px_#352119] transition">
                                <div class="bg-[#F3EBDD] text-[#352119] px-6 py-3.5 flex items-center justify-between border-b-2 border-[#352119]">
                                    <span class="font-display font-extrabold text-sm">Kandidat #{{ $candidate->order_number }}</span>
                                    <span class="text-xs text-[#72503A] font-mono font-bold">{{ $candidate->order_number }}</span>
                                </div>
                                <div class="p-6 space-y-4 flex-1">
                                    <div class="text-center text-xs space-y-3">
                                        <div class="w-32 h-32 mx-auto rounded-full bg-[#F3EBDD] border-2 border-[#C5A46D]/60 overflow-hidden">
                                            @if($candidate->chair_photo_url)
                                                <img src="{{ $candidate->chair_photo_url }}" alt="{{ $candidate->chair_name }}" class="w-full h-full object-cover">
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-display font-extrabold text-base text-[#352119]">{{ $candidate->chair_name }}</p>
                                            <p class="text-[#72503A] font-semibold">Calon Ketua HIMA ASA</p>
                                        </div>
                                    </div>
                                    <div class="space-y-2.5 text-xs text-[#493025]/85 pt-3 border-t border-[#F3EBDD]">
                                        <div>
                                            <p class="font-extrabold text-[#352119] uppercase tracking-wider mb-0.5">Visi</p>
                                            <div class="rich-content line-clamp-3">{!! $candidate->vision !!}</div>
                                        </div>
                                        <div>
                                            <p class="font-extrabold text-[#352119] uppercase tracking-wider mb-0.5">Misi</p>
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
                    <ol class="divide-y divide-[#C5A46D]/25 border-2 border-[#C5A46D]/30 bg-white rounded-3xl overflow-hidden">
                        @foreach([
                            ['Buka Halaman Verifikasi', 'Klik tombol Mulai Memilih pada halaman pemilihan.'],
                            ['Isi NIM / NIDN, Nama & Angkatan', 'Masukkan NIM/NIDN, Nama Lengkap, dan pilih Angkatan atau Dosen sesuai data pemilih.'],
                            ['Tinjau Kandidat', 'Pelajari visi, misi, dan program kerja masing-masing calon ketua.'],
                            ['Konfirmasi Pilihan', 'Klik Pilih Kandidat Ini lalu konfirmasi. Data pemilih yang sudah memilih tidak dapat digunakan lagi.'],
                        ] as $idx => $step)
                            <li class="flex items-start gap-4 p-5">
                                <span class="w-7 h-7 rounded-full bg-[#352119] text-[#E0C995] font-mono text-xs font-extrabold flex items-center justify-center shrink-0">0{{ $idx + 1 }}</span>
                                <div>
                                    <h3 class="font-bold text-sm text-[#352119]">{{ $step[0] }}</h3>
                                    <p class="text-xs text-[#493025]/80 mt-1 leading-relaxed">{{ $step[1] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div class="lg:col-span-5 bg-[#352119] text-[#FCF9F3] rounded-3xl p-6 sm:p-8 space-y-3">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#E0C995]">Jaminan Kerahasiaan Suara</p>
                    <p class="text-sm text-[#F3EBDD]/85 leading-relaxed">
                        Identitas NIM/NIDN, Nama, dan Angkatan hanya dicatat untuk memastikan hak pilih digunakan tepat satu kali. Pilihan kandidat disimpan secara anonim dalam tabel terpisah tanpa relasi apa pun dengan identitas pemilih.
                    </p>
                </div>
            </div>
        </section>
    @endif
@endsection
