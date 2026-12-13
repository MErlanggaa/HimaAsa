@extends('layouts.admin')

@section('title', 'Manajemen Divisi — Admin HIMA ASA')
@section('page_title', 'Manajemen Divisi')

@section('content')
    <div class="flex justify-between items-center">
        <p class="text-sm text-slate-600">Kelola daftar divisi beserta fokus bidang organisasi.</p>
        <a href="{{ route('admin.website.divisions.create') }}" class="px-4 py-2.5 rounded-xl bg-[#3E2723] text-white text-sm font-bold">+ Tambah Divisi</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#FAF7F2] text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3">Nama Divisi</th>
                    <th class="px-4 py-3">Anggota</th>
                    <th class="px-4 py-3">Proker</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($divisions as $division)
                    <tr>
                        <td class="px-4 py-3">{{ $division->sort_order }}</td>
                        <td class="px-4 py-3 font-bold text-[#3E2723]">{{ $division->name }}</td>
                        <td class="px-4 py-3">{{ $division->members_count }}</td>
                        <td class="px-4 py-3">{{ $division->work_programs_count }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $division->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                {{ $division->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.website.divisions.edit', $division) }}" class="text-[#78350F] font-semibold hover:underline">Edit</a>
                            <form action="{{ route('admin.website.divisions.destroy', $division) }}" method="POST" class="inline" onsubmit="return confirm('Hapus divisi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 font-semibold hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
