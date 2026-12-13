@extends('layouts.admin')

@section('title', 'Program Kerja — Admin HIMA ASA')
@section('page_title', 'Manajemen Program Kerja')

@section('content')
    <div class="flex justify-between items-center">
        <p class="text-sm text-slate-600">Kelola program kerja unggulan dan pelaksanaannya.</p>
        <a href="{{ route('admin.website.programs.create') }}" class="px-4 py-2.5 rounded-xl bg-[#3E2723] text-white text-sm font-bold">+ Tambah Program Kerja</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#FAF7F2] text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Judul Program</th>
                    <th class="px-4 py-3">Divisi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Unggulan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($programs as $program)
                    <tr>
                        <td class="px-4 py-3 font-bold text-[#3E2723]">{{ $program->title }}</td>
                        <td class="px-4 py-3">{{ $program->division?->name ?? 'Lintas Divisi' }}</td>
                        <td class="px-4 py-3">{{ $program->statusLabel() }}</td>
                        <td class="px-4 py-3">{{ $program->is_featured ? 'Ya' : 'Tidak' }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.website.programs.edit', $program) }}" class="text-[#78350F] font-semibold hover:underline">Edit</a>
                            <form action="{{ route('admin.website.programs.destroy', $program) }}" method="POST" class="inline" onsubmit="return confirm('Hapus program kerja ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 font-semibold hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>{{ $programs->links() }}</div>
@endsection
