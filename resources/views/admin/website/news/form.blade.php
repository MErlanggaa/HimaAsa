@extends('layouts.admin')

@section('title', ($post->exists ? 'Edit' : 'Tulis') . ' Berita — Admin HIMA ASA')
@section('page_title', ($post->exists ? 'Edit' : 'Tulis') . ' Berita')

@section('content')
    <form action="{{ $post->exists ? route('admin.website.news.update', $post) : route('admin.website.news.store') }}"
          method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 max-w-4xl">
        @csrf
        @if($post->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Berita</label>
            <input type="text" name="title" required value="{{ old('title', $post->title) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                <select name="category" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach(['Berita', 'Kegiatan', 'Prestasi', 'Pengumuman', 'Opini'] as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $post->category) === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    <option value="published" @selected(old('status', $post->status) === 'published')>Terbitkan</option>
                    <option value="draft" @selected(old('status', $post->status) === 'draft')>Simpan sebagai Draft</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Terbit</label>
                <input type="datetime-local" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan (Excerpt)</label>
            <textarea name="excerpt" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('excerpt', $post->excerpt) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Konten Artikel</label>
            <textarea name="content" rows="8" required class="summernote-editor">{{ old('content', $post->content) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Gambar Thumbnail</label>
            <input type="file" name="thumbnail" accept="image/*" class="text-sm">
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#3E2723] text-white font-bold text-sm">Simpan</button>
            <a href="{{ route('admin.website.news.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">Batal</a>
        </div>
    </form>
@endsection
