@extends('layouts.admin')

@section('title', 'Manajemen Admin & Pengguna — HIMA ASA')
@section('page_title', 'Manajemen Akun Admin & Role')

@section('content')
    <div class="flex justify-between items-center">
        <p class="text-sm text-slate-600">Kelola hak akses Super Admin, Admin Website, dan Admin Pemilihan.</p>
        <a href="{{ route('admin.users.create') }}" class="px-4 py-2.5 rounded-xl bg-[#3E2723] text-white text-sm font-bold">+ Tambah Akun</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#FAF7F2] text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Login Terakhir</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $u)
                    <tr>
                        <td class="px-4 py-3 font-bold text-[#3E2723]">{{ $u->name }}</td>
                        <td class="px-4 py-3">{{ $u->email }}</td>
                        <td class="px-4 py-3"><span class="px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 text-xs font-bold">{{ $u->role?->label() }}</span></td>
                        <td class="px-4 py-3">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $u->last_login_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.users.edit', $u) }}" class="text-[#78350F] font-semibold hover:underline">Edit</a>
                            @if($u->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 font-semibold hover:underline cursor-pointer">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>{{ $users->links() }}</div>
@endsection
