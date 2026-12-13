@extends('layouts.admin')

@section('title', ($member->exists ? 'Edit' : 'Tambah') . ' Pengurus Kabinet — Admin HIMA ASA')
@section('page_title', ($member->exists ? 'Edit' : 'Tambah') . ' Pengurus Kabinet')

@section('content')
    <form action="{{ $member->exists ? route('admin.website.cabinet.update', $member) : route('admin.website.cabinet.store') }}"
          method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 max-w-3xl">
        @csrf
        @if($member->exists) @method('PUT') @endif

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" required value="{{ old('name', $member->name) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">NIM</label>
                <input type="text" name="nim" value="{{ old('nim', $member->nim) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jabatan</label>
                <input type="text" name="position" required value="{{ old('position', $member->position) }}" placeholder="Ketua Umum / Sekretaris / Staff" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Jabatan</label>
                <select name="tier" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach(['ketua' => 'Ketua', 'wakil_ketua' => 'Wakil Ketua', 'sekretaris' => 'Sekretaris', 'bendahara' => 'Bendahara', 'koordinator' => 'Koordinator / Kadiv', 'anggota' => 'Anggota'] as $k => $lbl)
                        <option value="{{ $k }}" @selected(old('tier', $member->tier) === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Divisi (Opsional untuk BPH)</label>
                <select name="division_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    <option value="">Pengurus Inti / Non-Divisi</option>
                    @foreach($divisions as $div)
                        <option value="{{ $div->id }}" @selected(old('division_id', $member->division_id) == $div->id)>{{ $div->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Periode</label>
                <input type="text" name="period" required value="{{ old('period', $member->period) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Program Studi</label>
                <input type="text" name="study_program" value="{{ old('study_program', $member->study_program) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Angkatan</label>
                <input type="text" name="batch_year" value="{{ old('batch_year', $member->batch_year) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $member->sort_order) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div class="flex items-end pb-2">
                <label class="inline-flex items-center gap-2 text-sm font-semibold">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $member->is_active))>
                    <span>Pengurus Aktif</span>
                </label>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Bio Singkat</label>
            <textarea name="bio" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('bio', $member->bio) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Foto Profil</label>
            <input type="file" name="photo" accept="image/*" class="text-sm">
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#3E2723] text-white font-bold text-sm">Simpan</button>
            <a href="{{ route('admin.website.cabinet.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">Batal</a>
        </div>
    </form>
@endsection
