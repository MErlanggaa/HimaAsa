@extends('layouts.admin')

@section('title', 'Periode & Jadwal Pemilihan — Admin HIMA ASA')
@section('page_title', 'Periode & Jadwal Pemilihan')

@section('content')
    <div class="flex justify-between items-center">
        <p class="text-sm text-slate-600">Atur jadwal pemungutan suara, status pemilihan, dan pengumuman resmi.</p>
        <a href="{{ route('admin.election.periods.create') }}" class="px-4 py-2.5 rounded-xl bg-[#3E2723] text-white text-sm font-bold">+ Tambah Periode</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#FAF7F2] text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Judul Pemilihan</th>
                    <th class="px-4 py-3">Jadwal</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Kandidat / Pemilih / Suara</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($periods as $period)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-bold text-[#3E2723]">{{ $period->title }}</p>
                            <p class="text-xs text-slate-500">Periode {{ $period->period_label }} {{ $period->is_current ? '· AKTIF UTAMA' : '' }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            {{ $period->starts_at->format('d M Y H:i') }}<br>
                            s/d {{ $period->ends_at->format('d M Y H:i') }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-bold">{{ $period->status->label() }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs font-semibold">
                            {{ $period->candidates_count }} Paslon · {{ $period->voters_count }} DPT · {{ $period->votes_count }} Suara
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.election.periods.edit', $period) }}" class="text-[#78350F] font-semibold hover:underline">Kelola</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
