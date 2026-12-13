@extends('layouts.admin')

@section('title', ($user->exists ? 'Edit' : 'Tambah') . ' Akun — Admin HIMA ASA')
@section('page_title', ($user->exists ? 'Edit' : 'Tambah') . ' Akun Pengguna')

@section('content')
    <form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
          method="POST" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 max-w-2xl">
        @csrf
        @if($user->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
            <input type="text" name="name" required value="{{ old('name', $user->name) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
            <input type="email" name="email" required value="{{ old('email', $user->email) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Role Hak Akses</label>
            <select name="role" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                @foreach(['super_admin' => 'Super Admin', 'admin_website' => 'Admin Website', 'admin_pemilihan' => 'Admin Pemilihan', 'pemilih' => 'Pemilih'] as $k => $lbl)
                    <option value="{{ $k }}" @selected(old('role', $user->role?->value) === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi {{ $user->exists ? '(Opsional saat edit)' : '' }}</label>
                <input type="password" name="password" {{ $user->exists ? '' : 'required' }} class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" {{ $user->exists ? '' : 'required' }} class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>
        <label class="inline-flex items-center gap-2 text-sm font-semibold">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active))>
            <span>Akun Aktif</span>
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#3E2723] text-white font-bold text-sm">Simpan</button>
            <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">Batal</a>
        </div>
    </form>
@endsection
