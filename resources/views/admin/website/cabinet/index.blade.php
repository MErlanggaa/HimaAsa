@extends('layouts.admin')

@section('title', 'Struktur Kabinet — Admin HIMA ASA')
@section('page_title', 'Struktur Kabinet')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-3">
        <form method="GET" class="flex gap-2">
            <select name="tier" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">Semua Jabatan</option>
                @foreach(['ketua' => 'Ketua', 'wakil_ketua' => 'Wakil Ketua', 'sekretaris' => 'Sekretaris', 'bendahara' => 'Bendahara', 'koordinator' => 'Koordinator', 'anggota' => 'Anggota'] as $k => $lbl)
                    <option value="{{ $k }}" @selected(request('tier') === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-semibold">Filter</button>
        </form>
        <a href="{{ route('admin.website.cabinet.create') }}" class="px-4 py-2.5 rounded-xl bg-[#3E2723] text-white text-sm font-bold">+ Tambah Pengurus</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#FAF7F2] text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Jabatan</th>
                    <th class="px-4 py-3">Divisi</th>
                    <th class="px-4 py-3">Prodi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($members as $member)
                    <tr>
                        <td class="px-4 py-3 font-bold text-[#3E2723]">{{ $member->name }}</td>
                        <td class="px-4 py-3">{{ $member->position }}</td>
                        <td class="px-4 py-3">{{ $member->division?->name ?? 'Pengurus Inti' }}</td>
                        <td class="px-4 py-3">{{ $member->study_program }}</td>
                        <td class="px-4 py-3">{{ $member->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.website.cabinet.edit', $member) }}" class="text-[#78350F] font-semibold hover:underline">Edit</a>
                            <form action="{{ route('admin.website.cabinet.destroy', $member) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengurus ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 font-semibold hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>{{ $members->links() }}</div>
@endsection
