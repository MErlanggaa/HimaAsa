@extends('layouts.admin')

@section('title', ($program->exists ? 'Edit' : 'Tambah') . ' Program Kerja — Admin HIMA ASA')
@section('page_title', ($program->exists ? 'Edit' : 'Tambah') . ' Program Kerja')

@section('content')
    <form action="{{ $program->exists ? route('admin.website.programs.update', $program) : route('admin.website.programs.store') }}"
          method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 max-w-3xl">
        @csrf
        @if($program->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Program Kerja</label>
            <input type="text" name="title" required value="{{ old('title', $program->title) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Divisi Penanggung Jawab</label>
                <select name="division_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    <option value="">Lintas Divisi</option>
                    @foreach($divisions as $div)
                        <option value="{{ $div->id }}" @selected(old('division_id', $program->division_id) == $div->id)>{{ $div->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Status Pelaksanaan</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    <option value="planned" @selected(old('status', $program->status) === 'planned')>Direncanakan</option>
                    <option value="ongoing" @selected(old('status', $program->status) === 'ongoing')>Sedang Berjalan</option>
                    <option value="completed" @selected(old('status', $program->status) === 'completed')>Terlaksana</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ old('start_date', $program->start_date?->format('Y-m-d')) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ old('end_date', $program->end_date?->format('Y-m-d')) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi</label>
                <input type="text" name="location" value="{{ old('location', $program->location) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Sasaran Peserta</label>
                <input type="text" name="target_audience" value="{{ old('target_audience', $program->target_audience) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Singkat</label>
            <textarea name="summary" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('summary', $program->summary) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Lengkap</label>
            <textarea name="description" rows="4" required class="summernote-editor">{{ old('description', $program->description) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Tujuan & Catatan Dokumentasi</label>
            <textarea name="objectives" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('objectives', $program->objectives) }}</textarea>
        </div>
        <div class="flex items-center gap-6">
            <label class="inline-flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $program->is_featured))>
                <span>Tampilkan sebagai Program Unggulan Homepage</span>
            </label>
            <input type="file" name="cover" accept="image/*" class="text-sm">
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#3E2723] text-white font-bold text-sm">Simpan</button>
            <a href="{{ route('admin.website.programs.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">Batal</a>
        </div>
    </form>
@endsection
