@extends('layouts.admin')

@section('title', ($candidate->exists ? 'Edit' : 'Tambah') . ' Kandidat — Admin HIMA ASA')
@section('page_title', ($candidate->exists ? 'Edit' : 'Tambah') . ' Pasangan Calon')

@section('content')
    <form action="{{ $candidate->exists ? route('admin.election.candidates.update', $candidate) : route('admin.election.candidates.store') }}"
          method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5 max-w-4xl">
        @csrf
        @if($candidate->exists) @method('PUT') @endif

        <div class="grid sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Periode Pemilihan</label>
                <select name="election_period_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach($periods as $p)
                        <option value="{{ $p->id }}" @selected(old('election_period_id', $candidate->election_period_id) == $p->id)>{{ $p->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Urut</label>
                <input type="number" name="order_number" min="1" required value="{{ old('order_number', $candidate->order_number) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Slogan / Tagline Pasangan</label>
            <input type="text" name="pair_tagline" value="{{ old('pair_tagline', $candidate->pair_tagline) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div class="grid sm:grid-cols-2 gap-6 p-4 rounded-2xl bg-[#FAF7F2] border border-slate-200">
            <div class="space-y-3">
                <h3 class="font-bold text-sm text-[#3E2723]">Data Calon Ketua</h3>
                <div>
                    <label class="block text-xs font-semibold mb-1">Nama Ketua</label>
                    <input type="text" name="chair_name" required value="{{ old('chair_name', $candidate->chair_name) }}" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">NIM Ketua</label>
                    <input type="text" name="chair_nim" value="{{ old('chair_nim', $candidate->chair_nim) }}" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Program Studi Ketua</label>
                    <input type="text" name="chair_study_program" value="{{ old('chair_study_program', $candidate->chair_study_program) }}" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Foto Ketua</label>
                    <input type="file" name="chair_photo" accept="image/*" class="text-xs">
                </div>
            </div>

            <div class="space-y-3">
                <h3 class="font-bold text-sm text-[#3E2723]">Data Calon Wakil Ketua</h3>
                <div>
                    <label class="block text-xs font-semibold mb-1">Nama Wakil Ketua</label>
                    <input type="text" name="vice_name" required value="{{ old('vice_name', $candidate->vice_name) }}" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">NIM Wakil Ketua</label>
                    <input type="text" name="vice_nim" value="{{ old('vice_nim', $candidate->vice_nim) }}" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Program Studi Wakil</label>
                    <input type="text" name="vice_study_program" value="{{ old('vice_study_program', $candidate->vice_study_program) }}" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Foto Wakil Ketua</label>
                    <input type="file" name="vice_photo" accept="image/*" class="text-xs">
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Visi</label>
            <textarea name="vision" rows="3" required class="summernote-editor">{{ old('vision', $candidate->vision) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Misi</label>
            <textarea name="mission" rows="4" required class="summernote-editor">{{ old('mission', $candidate->mission) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Program Kerja Unggulan</label>
            <textarea name="work_programs" rows="4" required class="summernote-editor">{{ old('work_programs', $candidate->work_programs) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Profil / Biografi Singkat Pasangan (Opsional)</label>
            <textarea name="biography" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('biography', $candidate->biography) }}</textarea>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#3E2723] text-white font-bold text-sm">Simpan Pasangan Calon</button>
            <a href="{{ route('admin.election.candidates.index', ['period_id' => $candidate->election_period_id]) }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">Batal</a>
        </div>
    </form>
@endsection
