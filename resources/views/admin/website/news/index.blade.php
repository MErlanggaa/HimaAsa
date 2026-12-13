@extends('layouts.admin')

@section('title', 'Berita & Artikel — Admin HIMA ASA')
@section('page_title', 'Manajemen Berita & Artikel')

@section('content')
    <div class="flex justify-between items-center">
        <p class="text-sm text-slate-600">Publikasikan berita, artikel kegiatan, dan pengumuman organisasi.</p>
        <a href="{{ route('admin.website.news.create') }}" class="px-4 py-2.5 rounded-xl bg-[#3E2723] text-white text-sm font-bold">+ Tulis Berita</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#FAF7F2] text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Tanggal Terbit</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($posts as $post)
                    <tr>
                        <td class="px-4 py-3 font-bold text-[#3E2723]">{{ $post->title }}</td>
                        <td class="px-4 py-3">{{ $post->category }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $post->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $post->status === 'published' ? 'Terbit' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $post->published_at?->format('d M Y') ?? '-' }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.website.news.edit', $post) }}" class="text-[#78350F] font-semibold hover:underline">Edit</a>
                            <form action="{{ route('admin.website.news.destroy', $post) }}" method="POST" class="inline" onsubmit="return confirm('Hapus berita ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 font-semibold hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>{{ $posts->links() }}</div>
@endsection
