@extends('layouts.admin')

@section('title', ($division->exists ? 'Edit' : 'Tambah') . ' Divisi — Admin HIMA ASA')
@section('page_title', ($division->exists ? 'Edit' : 'Tambah') . ' Divisi')

@section('content')
    <form action="{{ $division->exists ? route('admin.website.divisions.update', $division) : route('admin.website.divisions.store') }}"
          method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 max-w-3xl">
        @csrf
        @if($division->exists) @method('PUT') @endif

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Divisi</label>
                <input type="text" name="name" required value="{{ old('name', $division->name) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Singkatan</label>
                <input type="text" name="short_name" value="{{ old('short_name', $division->short_name) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Tagline Divisi</label>
            <input type="text" name="tagline" value="{{ old('tagline', $division->tagline) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
            <textarea name="description" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $division->description) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Fokus Bidang (1 per baris)</label>
            <textarea name="focus_areas_text" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('focus_areas_text', implode("\n", $division->focus_areas ?? [])) }}</textarea>
        </div>
        @php
            $selectedIcon = old('icon', $division->icon ?: 'layers');
            $iconChoices = [
                'layers' => 'Umum',
                'calculator' => 'Akuntansi',
                'landmark' => 'Keuangan',
                'coins' => 'Dana',
                'wallet' => 'Bendahara',
                'file-spreadsheet' => 'Audit',
                'pie-chart' => 'Analisis',
                'trending-up' => 'Investasi',
                'book-open' => 'Kajian',
                'graduation-cap' => 'SDM',
                'megaphone' => 'Medkom',
                'camera' => 'Dokumentasi',
                'pen-tool' => 'Kreatif',
                'handshake' => 'Humas',
                'heart-handshake' => 'Pengmas',
                'briefcase' => 'Kewirausahaan',
                'users' => 'Keanggotaan',
                'bar-chart-3' => 'Riset',
                'lightbulb' => 'Inovasi',
                'award' => 'Prestasi',
                'shield-check' => 'Advokasi',
                'calendar' => 'Acara',
                'compass' => 'Strategi',
                'globe' => 'Eksternal',
            ];
        @endphp
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-2">Pilih Ikon Divisi</label>
            <div class="grid grid-cols-3 sm:grid-cols-6 gap-2.5">
                @foreach($iconChoices as $iconKey => $iconLabel)
                    <label class="cursor-pointer">
                        <input type="radio" name="icon" value="{{ $iconKey }}" class="peer sr-only" @checked($selectedIcon === $iconKey)>
                        <div class="flex flex-col items-center justify-center gap-1.5 p-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-600 peer-checked:border-[#352119] peer-checked:bg-[#352119] peer-checked:text-[#E0C995] hover:border-slate-400 transition">
                            <i data-lucide="{{ $iconKey }}" class="w-5 h-5"></i>
                            <span class="text-[11px] font-semibold">{{ $iconLabel }}</span>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $division->sort_order) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div class="flex items-end pb-2">
                <label class="inline-flex items-center gap-2 text-sm font-semibold">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $division->is_active))>
                    <span>Divisi Aktif</span>
                </label>
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Banner (Opsional)</label>
            <input type="file" name="banner" accept="image/*" class="text-sm">
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#3E2723] text-white font-bold text-sm">Simpan</button>
            <a href="{{ route('admin.website.divisions.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">Batal</a>
        </div>
    </form>
@endsection
