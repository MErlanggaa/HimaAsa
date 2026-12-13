@extends('layouts.admin')

@section('title', 'Manajemen Kandidat — Admin HIMA ASA')
@section('page_title', 'Manajemen Pasangan Calon')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-3">
        <form method="GET" class="flex gap-2">
            <select name="period_id" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-semibold">
                @foreach($periods as $p)
                    <option value="{{ $p->id }}" @selected($selectedPeriod?->id === $p->id)>{{ $p->title }} ({{ $p->period_label }})</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('admin.election.candidates.create', ['period_id' => $selectedPeriod?->id]) }}" class="px-4 py-2.5 rounded-xl bg-[#3E2723] text-white text-sm font-bold">+ Tambah Pasangan Calon</a>
    </div>

    @if($selectedPeriod && ! $selectedPeriod->allowsCandidateDeletion())
        <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-semibold">
            Catatan Integritas: Penghapusan pasangan calon dinonaktifkan karena periode pemilihan sudah berjalan/selesai atau sudah terdapat suara masuk.
        </div>
    @endif

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($candidates as $candidate)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="bg-[#3E2723] text-white px-5 py-3 flex items-center justify-between">
                        <span class="font-extrabold">Nomor Urut {{ $candidate->order_number }}</span>
                        <span class="text-xs text-amber-300">{{ $candidate->chair_nim }} / {{ $candidate->vice_nim }}</span>
                    </div>
                    <div class="p-5 space-y-3">
                        <div class="grid grid-cols-2 gap-3 text-center text-xs">
                            <div>
                                <div class="aspect-square rounded-xl bg-slate-100 overflow-hidden mb-1.5 flex items-center justify-center">
                                    @if($candidate->chair_photo_url)
                                        <img src="{{ $candidate->chair_photo_url }}" alt="{{ $candidate->chair_name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="font-bold text-[#3E2723]">{{ mb_substr($candidate->chair_name, 0, 2) }}</span>
                                    @endif
                                </div>
                                <p class="font-bold text-[#3E2723]">{{ $candidate->chair_name }}</p>
                                <p class="text-slate-500">Calon Ketua</p>
                            </div>
                            <div>
                                <div class="aspect-square rounded-xl bg-slate-100 overflow-hidden mb-1.5 flex items-center justify-center">
                                    @if($candidate->vice_photo_url)
                                        <img src="{{ $candidate->vice_photo_url }}" alt="{{ $candidate->vice_name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="font-bold text-[#3E2723]">{{ mb_substr($candidate->vice_name, 0, 2) }}</span>
                                    @endif
                                </div>
                                <p class="font-bold text-[#3E2723]">{{ $candidate->vice_name }}</p>
                                <p class="text-slate-500">Calon Wakil Ketua</p>
                            </div>
                        </div>
                        <p class="text-xs text-slate-600 line-clamp-2"><strong>Visi:</strong> {{ $candidate->vision }}</p>
                    </div>
                </div>
                <div class="px-5 pb-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <a href="{{ route('admin.election.candidates.edit', $candidate) }}" class="font-bold text-[#78350F] hover:underline">Edit Data</a>
                    @can('deleteCandidate', $candidate)
                        <form action="{{ route('admin.election.candidates.destroy', $candidate) }}" method="POST" onsubmit="return confirm('Hapus pasangan calon ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                        </form>
                    @else
                        <span class="text-slate-400">Terkunci</span>
                    @endcan
                </div>
            </div>
        @empty
            <p class="col-span-full text-center text-slate-500 py-10">Belum ada pasangan calon untuk periode ini.</p>
        @endforelse
    </div>
@endsection
