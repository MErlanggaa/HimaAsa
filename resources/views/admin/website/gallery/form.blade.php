@extends('layouts.admin')

@section('title', ($item->exists ? 'Edit' : 'Unggah') . ' Dokumentasi — Admin HIMA ASA')
@section('page_title', ($item->exists ? 'Edit' : 'Unggah') . ' Dokumentasi')

@section('content')
    <form action="{{ $item->exists ? route('admin.website.gallery.update', $item) : route('admin.website.gallery.store') }}"
          method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 max-w-3xl">
        @csrf
        @if($item->exists) @method('PUT') @endif

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Foto</label>
                <input type="text" name="title" required value="{{ old('title', $item->title) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                <input type="text" name="category" required value="{{ old('category', $item->category) }}" placeholder="Kegiatan / Pelatihan / Pengabdian" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Divisi Terkait</label>
                <select name="division_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    <option value="">Umum</option>
                    @foreach($divisions as $div)
                        <option value="{{ $div->id }}" @selected(old('division_id', $item->division_id) == $div->id)>{{ $div->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Program Kerja Terkait</label>
                <select name="work_program_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    <option value="">Tidak Ada</option>
                    @foreach($programs as $prog)
                        <option value="{{ $prog->id }}" @selected(old('work_program_id', $item->work_program_id) == $prog->id)>{{ $prog->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Kegiatan</label>
                <input type="date" name="event_date" value="{{ old('event_date', $item->event_date?->format('Y-m-d')) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div class="flex items-end pb-2">
                <label class="inline-flex items-center gap-2 text-sm font-semibold">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $item->is_featured))>
                    <span>Tampilkan di Homepage</span>
                </label>
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Foto</label>
            <textarea name="caption" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('caption', $item->caption) }}</textarea>
        </div>
        <div>
            @if($item->exists)
                @if(isset($albumPhotos) && $albumPhotos->isNotEmpty())
                    <div class="mb-5">
                        <p class="text-xs font-bold text-[#352119] mb-2">Semua Foto dalam Album Ini ({{ $albumPhotos->count() }} Foto)</p>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            @foreach($albumPhotos as $photo)
                                <div class="rounded-xl border border-[#C5A46D]/30 bg-[#FCF9F3] overflow-hidden">
                                    <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" class="w-full h-24 object-cover">
                                    <div class="p-2 flex items-center justify-between text-[11px]">
                                        <span class="truncate text-[#72503A]">{{ $photo->title }}</span>
                                        <button type="button"
                                                onclick="const f = document.getElementById('delete-photo-form'); f.action = '{{ route('admin.website.gallery.destroy', $photo) }}'; document.getElementById('delete-photo-name').textContent = '{{ addslashes($photo->title) }}'; document.getElementById('delete-photo-preview').src = '{{ $photo->image_url }}'; const m = document.getElementById('modal-delete-photo'); m.classList.remove('hidden'); m.classList.add('flex');"
                                                class="font-bold text-rose-600 hover:underline shrink-0 ml-1 cursor-pointer">
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mb-3">
                    <p class="text-xs font-bold text-[#352119] mb-1">Foto Cover / Item Saat Ini</p>
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-48 h-32 object-cover rounded-xl border border-[#C5A46D]/30">
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#352119] mb-1">Ganti Foto Ini (Opsional)</label>
                        <input type="file" name="image" accept="image/*" class="text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#352119] mb-1">Tambah Foto Baru ke Album Ini (Bisa banyak)</label>
                        <input type="file" name="extra_images[]" multiple accept="image/*" class="text-sm">
                    </div>
                </div>
            @else
                <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Foto (Bisa banyak foto sekaligus, maks. 20 file)</label>
                <input type="file" name="images[]" multiple required accept="image/*" class="text-sm">
            @endif
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#3E2723] text-white font-bold text-sm">Simpan</button>
            <a href="{{ route('admin.website.gallery.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">Batal</a>
        </div>
    </form>

    @if($item->exists)
        <div id="modal-delete-photo"
             onclick="if (event.target === this) { this.classList.add('hidden'); this.classList.remove('flex'); }"
             class="hidden fixed inset-0 z-50 bg-[#2A1814]/70 items-center justify-center p-4">
            <div style="max-width: 380px;" class="bg-[#FCF9F3] rounded-2xl max-w-sm w-full p-6 space-y-4 border border-[#C5A46D]/40 shadow-xl">
                <div class="flex items-center justify-between">
                    <h3 class="font-display text-lg font-extrabold text-[#352119]">Hapus Foto?</h3>
                    <button type="button" onclick="const m = document.getElementById('modal-delete-photo'); m.classList.add('hidden'); m.classList.remove('flex');" class="text-[#72503A] hover:text-[#352119] cursor-pointer">✕</button>
                </div>
                <img id="delete-photo-preview" src="" alt="" class="w-full h-36 object-cover rounded-xl border border-[#C5A46D]/30 bg-[#F3EBDD]">
                <p class="text-sm text-[#493025]">Foto <strong id="delete-photo-name" class="text-[#352119]"></strong> akan dihapus permanen dari album ini.</p>
                <form id="delete-photo-form" method="POST" class="flex gap-3 pt-1">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="const m = document.getElementById('modal-delete-photo'); m.classList.add('hidden'); m.classList.remove('flex');"
                            class="flex-1 py-2.5 rounded-xl border border-[#C5A46D]/40 bg-white text-sm font-semibold text-[#352119] hover:bg-[#F3EBDD] cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" style="background-color: #dc2626; color: #ffffff;" class="flex-1 py-2.5 rounded-xl bg-rose-600 text-white text-sm font-bold hover:bg-rose-700 cursor-pointer">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    @endif
@endsection
