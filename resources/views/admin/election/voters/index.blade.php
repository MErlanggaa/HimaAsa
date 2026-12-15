@extends('layouts.admin')

@section('title', 'Database Pemilih — Admin HIMA ASA')
@section('page_title', 'Manajemen Database Pemilih (DPT)')

@section('content')
    @if(session('import_result'))
        @php $imp = session('import_result'); @endphp
        @if(!empty($imp['errors']))
            <div class="p-4 rounded-2xl bg-[#FAF7F2] border border-slate-300 text-xs space-y-1 max-h-40 overflow-y-auto">
                <p class="font-bold text-slate-800">Catatan Baris Import ({{ count($imp['errors']) }} catatan):</p>
                <ul class="list-disc list-inside text-slate-600">
                    @foreach(array_slice($imp['errors'], 0, 20) as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <select name="period_id" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold">
                @foreach($periods as $p)
                    <option value="{{ $p->id }}" @selected($selectedPeriod?->id === $p->id)>{{ $p->title }}</option>
                @endforeach
            </select>
        </form>

        @if($selectedPeriod)
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-modal-open="modal-import-voters" class="px-4 py-2 rounded-xl bg-teal-700 text-white text-xs font-bold hover:bg-teal-800 cursor-pointer">
                    Import Excel / CSV
                </button>
                <button type="button" data-modal-open="modal-add-voter" class="px-4 py-2 rounded-xl bg-[#3E2723] text-white text-xs font-bold hover:bg-[#5D4037] cursor-pointer">
                    + Tambah Pemilih
                </button>
                <a href="{{ route('admin.election.voters.export', ['period_id' => $selectedPeriod->id, 'format' => 'xlsx']) }}"
                   class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold text-slate-700 hover:bg-[#FAF7F2]">
                    Export XLSX
                </a>
                <a href="{{ route('admin.election.voters.export', ['period_id' => $selectedPeriod->id, 'format' => 'csv']) }}"
                   class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold text-slate-700 hover:bg-[#FAF7F2]">
                    Export CSV
                </a>
                @if($summary['total'] > 0)
                    <button type="button" data-modal-open="modal-delete-all-voters"
                            class="px-3.5 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700 cursor-pointer">
                        Hapus Semua
                    </button>
                @endif
            </div>
        @endif
    </div>

    @if($selectedPeriod)
        <div class="grid grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-4">
                <p class="text-xs text-slate-500">Total Terdaftar</p>
                <p class="text-2xl font-extrabold text-[#3E2723]">{{ $summary['total'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4">
                <p class="text-xs text-slate-500">Memenuhi Syarat</p>
                <p class="text-2xl font-extrabold text-[#78350F]">{{ $summary['eligible'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4">
                <p class="text-xs text-slate-500">Sudah Voting</p>
                <p class="text-2xl font-extrabold text-emerald-700">{{ $summary['voted'] }}</p>
            </div>
        </div>

        <form method="GET" class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap items-center gap-3">
            <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari NIM, nama, atau prodi..." class="flex-1 min-w-52 rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <select name="batch_year" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua Angkatan / Status</option>
                <option value="Dosen" @selected(request('batch_year') === 'Dosen')>Dosen / Staf</option>
                @foreach(['2021', '2022', '2023', '2024', '2025', '2026', '2027'] as $yr)
                    <option value="{{ $yr }}" @selected(request('batch_year') === $yr)>Angkatan {{ $yr }}</option>
                @endforeach
            </select>
            <select name="eligibility" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua Kelayakan</option>
                <option value="eligible" @selected(request('eligibility') === 'eligible')>Memenuhi Syarat</option>
                <option value="ineligible" @selected(request('eligibility') === 'ineligible')>Tidak Memenuhi Syarat</option>
            </select>
            <select name="vote_status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua Status Voting</option>
                <option value="voted" @selected(request('vote_status') === 'voted')>Sudah Memilih</option>
                <option value="not_voted" @selected(request('vote_status') === 'not_voted')>Belum Memilih</option>
            </select>
            <select name="verification" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua Verifikasi</option>
                <option value="pending" @selected(request('verification') === 'pending')>Belum Verifikasi</option>
                <option value="identity_verified" @selected(request('verification') === 'identity_verified')>Terverifikasi Data</option>
            </select>
            <select name="per_page" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                @foreach([25, 50, 100, 200] as $pp)
                    <option value="{{ $pp }}" @selected(request('per_page', 50) == $pp)>{{ $pp }} / hal</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#3E2723] text-white text-sm font-bold">Cari</button>
        </form>

        <div id="voters-bulk-bar" class="hidden bg-[#FAF7F2] border border-[#C5A46D]/50 rounded-2xl px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm font-semibold text-[#3E2723]">
                <span id="voters-selected-count">0</span> pemilih dipilih
            </p>
            <div class="flex items-center gap-2">
                <button type="button" id="voters-clear-selection" class="px-3.5 py-1.5 rounded-xl border border-slate-300 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 cursor-pointer">
                    Batal Pilih
                </button>
                <button type="button" id="voters-open-bulk-delete" class="px-4 py-1.5 rounded-xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700 cursor-pointer">
                    Hapus Terpilih
                </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#FAF7F2] text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 w-10">
                            <input type="checkbox" id="select-all-voters" aria-label="Pilih semua pemilih" class="rounded border-slate-300 cursor-pointer">
                        </th>
                        <th class="px-4 py-3">NIM / NIDN</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Program Studi</th>
                        <th class="px-4 py-3">Status Verifikasi</th>
                        <th class="px-4 py-3">Status Voting</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($voters as $voter)
                        <tr>
                            <td class="px-4 py-3">
                                @if(! $voter->has_voted)
                                    <input type="checkbox" value="{{ $voter->id }}" class="voter-checkbox rounded border-slate-300 cursor-pointer" aria-label="Pilih {{ $voter->name }}">
                                @else
                                    <input type="checkbox" disabled title="Pemilih yang sudah voting tidak dapat dihapus" class="rounded border-slate-200 opacity-40 cursor-not-allowed">
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono font-bold text-[#3E2723]">{{ $voter->nim }}</td>
                            <td class="px-4 py-3">
                                <p class="font-semibold">{{ $voter->name }}</p>
                                <p class="text-[11px] text-slate-500">
                                    @if($voter->batch_year === 'Dosen')
                                        Dosen / Staf
                                    @elseif($voter->batch_year)
                                        Angkatan {{ $voter->batch_year }}
                                    @else
                                        -
                                    @endif
                                </p>
                            </td>
                            <td class="px-4 py-3">{{ $voter->study_program }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $voter->verification_status === 'pending' ? 'bg-slate-100 text-slate-600' : 'bg-blue-100 text-blue-800' }}">
                                    {{ match($voter->verification_status) {
                                        'otp_verified' => 'Terverifikasi OTP',
                                        'panitia_verified' => 'Terverifikasi Panitia',
                                        'suspended' => 'Ditangguhkan',
                                        default => 'Belum Verifikasi',
                                    } }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @if($voter->has_voted)
                                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-teal-100 text-teal-800">Sudah Memilih</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Belum Memilih</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <button type="button" data-modal-open="modal-edit-{{ $voter->id }}" class="text-[#78350F] font-semibold hover:underline text-xs cursor-pointer">Edit</button>
                                @if(! $voter->has_voted)
                                    <form action="{{ route('admin.election.voters.destroy', $voter) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pemilih ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 font-semibold hover:underline text-xs cursor-pointer">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Belum ada data pemilih pada filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $voters->links() }}</div>

        {{-- Modals per voter for Edit & Alternative Token --}}
        @foreach($voters as $voter)
            <div id="modal-edit-{{ $voter->id }}" class="hidden fixed inset-0 z-50 bg-slate-950/60 items-center justify-center p-4">
                <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4">
                    <div class="flex justify-between items-center">
                        <h3 class="font-extrabold text-[#3E2723]">Edit Pemilih: {{ $voter->nim }}</h3>
                        <button type="button" data-modal-close="modal-edit-{{ $voter->id }}" class="text-slate-500">✕</button>
                    </div>
                    <form action="{{ route('admin.election.voters.update', $voter) }}" method="POST" class="space-y-3">
                        @csrf @method('PUT')
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold mb-1">NIM / NIDN</label>
                                <input type="text" name="nim" required value="{{ $voter->nim }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold mb-1">Angkatan / Status</label>
                                <select name="batch_year" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                                    <option value="">Pilih Angkatan / Status</option>
                                    <option value="Dosen" @selected($voter->batch_year === 'Dosen')>Dosen / Staf</option>
                                    @foreach(['2020', '2021', '2022', '2023', '2024', '2025', '2026', '2027'] as $yr)
                                        <option value="{{ $yr }}" @selected((string) $voter->batch_year === $yr)>{{ $yr }}</option>
                                    @endforeach
                                    @if($voter->batch_year && $voter->batch_year !== 'Dosen' && !in_array((string) $voter->batch_year, ['2020', '2021', '2022', '2023', '2024', '2025', '2026', '2027']))
                                        <option value="{{ $voter->batch_year }}" selected>{{ $voter->batch_year }}</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Nama Lengkap</label>
                            <input type="text" name="name" required value="{{ $voter->name }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Program Studi</label>
                            <input type="text" name="study_program" required value="{{ $voter->study_program }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Email (Opsional)</label>
                            <input type="email" name="email" value="{{ $voter->email }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-[#3E2723] text-white font-bold text-sm">Simpan Perubahan</button>
                    </form>
                </div>
            </div>

        @endforeach

        {{-- Delete All Voters Modal --}}
        <div id="modal-delete-all-voters" class="hidden fixed inset-0 z-50 bg-slate-950/60 items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-extrabold text-[#3E2723]">Hapus Semua Data Pemilih?</h3>
                    <button type="button" data-modal-close="modal-delete-all-voters" class="text-slate-500 cursor-pointer">✕</button>
                </div>
                <p class="text-sm text-slate-600">
                    Seluruh data pemilih pada periode <strong>{{ $selectedPeriod->title }}</strong> yang belum memberikan suara akan dihapus permanen.
                </p>
                <form action="{{ route('admin.election.voters.bulk-destroy') }}" method="POST" class="flex items-center justify-end gap-2 pt-2">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="delete_all" value="1">
                    <input type="hidden" name="election_period_id" value="{{ $selectedPeriod->id }}">
                    <button type="button" data-modal-close="modal-delete-all-voters" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-sm font-bold hover:bg-rose-700 cursor-pointer">
                        Ya, Hapus Semua
                    </button>
                </form>
            </div>
        </div>

        {{-- Bulk Delete Confirmation Modal --}}
        <div id="modal-bulk-delete-voters" class="hidden fixed inset-0 z-50 bg-slate-950/60 items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-extrabold text-[#3E2723]">Hapus Pemilih Terpilih?</h3>
                    <button type="button" data-modal-close="modal-bulk-delete-voters" class="text-slate-500 cursor-pointer">✕</button>
                </div>
                <p class="text-sm text-slate-600">
                    Sebanyak <strong id="modal-bulk-delete-count">0</strong> data pemilih yang dipilih akan dihapus permanen dari periode ini.
                </p>
                <form id="bulk-delete-voters-form" action="{{ route('admin.election.voters.bulk-destroy') }}" method="POST" class="flex items-center justify-end gap-2 pt-2">
                    @csrf
                    @method('DELETE')
                    <div id="bulk-delete-hidden-inputs"></div>
                    <button type="button" data-modal-close="modal-bulk-delete-voters" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-sm font-bold hover:bg-rose-700 cursor-pointer">
                        Ya, Hapus Semua
                    </button>
                </form>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const selectAll = document.getElementById('select-all-voters');
                const checkboxes = Array.from(document.querySelectorAll('.voter-checkbox'));
                const bulkBar = document.getElementById('voters-bulk-bar');
                const selectedCountEl = document.getElementById('voters-selected-count');
                const clearBtn = document.getElementById('voters-clear-selection');
                const openModalBtn = document.getElementById('voters-open-bulk-delete');
                const modal = document.getElementById('modal-bulk-delete-voters');
                const modalCountEl = document.getElementById('modal-bulk-delete-count');
                const hiddenInputs = document.getElementById('bulk-delete-hidden-inputs');

                if (!bulkBar || !checkboxes.length) return;

                const syncSelection = () => {
                    const selected = checkboxes.filter((cb) => cb.checked);
                    selectedCountEl.textContent = selected.length;
                    bulkBar.classList.toggle('hidden', selected.length === 0);
                    if (selectAll) {
                        selectAll.checked = selected.length > 0 && selected.length === checkboxes.length;
                        selectAll.indeterminate = selected.length > 0 && selected.length < checkboxes.length;
                    }
                };

                selectAll?.addEventListener('change', () => {
                    checkboxes.forEach((cb) => { cb.checked = selectAll.checked; });
                    syncSelection();
                });

                checkboxes.forEach((cb) => cb.addEventListener('change', syncSelection));

                clearBtn?.addEventListener('click', () => {
                    checkboxes.forEach((cb) => { cb.checked = false; });
                    syncSelection();
                });

                openModalBtn?.addEventListener('click', () => {
                    const selected = checkboxes.filter((cb) => cb.checked);
                    if (!selected.length) return;
                    hiddenInputs.innerHTML = '';
                    selected.forEach((cb) => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'voter_ids[]';
                        input.value = cb.value;
                        hiddenInputs.appendChild(input);
                    });
                    modalCountEl.textContent = selected.length;
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
            });
        </script>

        {{-- Add Voter Modal --}}
        <div id="modal-add-voter" class="hidden fixed inset-0 z-50 bg-slate-950/60 items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-extrabold text-[#3E2723]">Tambah Pemilih Manual</h3>
                    <button type="button" data-modal-close="modal-add-voter" class="text-slate-500">✕</button>
                </div>
                <form action="{{ route('admin.election.voters.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="hidden" name="election_period_id" value="{{ $selectedPeriod->id }}">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold mb-1">NIM / NIDN</label>
                            <input type="text" name="nim" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm uppercase">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Angkatan / Status</label>
                            <select name="batch_year" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                                <option value="">Pilih Angkatan / Status</option>
                                <option value="Dosen">Dosen / Staf</option>
                                @foreach(['2020', '2021', '2022', '2023', '2024', '2025', '2026', '2027'] as $yr)
                                    <option value="{{ $yr }}">{{ $yr }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Nama Lengkap</label>
                        <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Program Studi</label>
                        <input type="text" name="study_program" required value="Akuntansi" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Email (Opsional)</label>
                        <input type="email" name="email" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#3E2723] text-white font-bold text-sm">Simpan Pemilih</button>
                </form>
            </div>
        </div>

        {{-- Import Excel / CSV Modal --}}
        <div id="modal-import-voters" class="hidden fixed inset-0 z-50 bg-slate-950/60 items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-extrabold text-[#3E2723]">Import Database Pemilih (Excel / CSV)</h3>
                    <button type="button" data-modal-close="modal-import-voters" class="text-slate-500">✕</button>
                </div>
                <p class="text-xs text-slate-600">
                    Unggah file <strong>.xlsx</strong> atau <strong>.csv</strong> dengan kolom: <code>nim, nama_lengkap, program_studi, angkatan, email, status_kelayakan</code>. NIM duplikat otomatis dideteksi dan dilewati.
                </p>
                <a href="{{ route('admin.election.voters.template') }}" class="inline-block text-xs font-bold text-[#78350F] hover:underline">↓ Unduh Template CSV Contoh</a>
                <form action="{{ route('admin.election.voters.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="election_period_id" value="{{ $selectedPeriod->id }}">
                    <input type="file" name="file" required accept=".xlsx,.csv,.txt" class="w-full text-sm border border-slate-300 rounded-xl p-2">
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-teal-700 text-white font-bold text-sm">Proses Import</button>
                </form>
            </div>
        </div>
    @endif
@endsection
