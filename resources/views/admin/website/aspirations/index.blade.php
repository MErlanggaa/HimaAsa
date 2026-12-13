@extends('layouts.admin')

@section('title', 'Aspirasi & Pesan Kontak — Admin HIMA ASA')
@section('page_title', 'Manajemen Aspirasi & Pesan Kontak')

@section('content')
    <div class="space-y-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-extrabold text-[#3E2723]">Daftar Aspirasi Mahasiswa</h2>
                <form method="GET" class="flex gap-2">
                    <select name="status" class="rounded-xl border border-slate-300 px-3 py-1.5 text-sm">
                        <option value="">Semua Status</option>
                        @foreach(['baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $k => $lbl)
                            <option value="{{ $k }}" @selected(request('status') === $k)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-[#3E2723] text-white text-xs font-bold">Filter</button>
                </form>
            </div>

            <div class="space-y-4">
                @forelse($aspirations as $asp)
                    <div class="p-5 rounded-2xl bg-[#FAF7F2] border border-slate-200 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                            <div class="flex items-center gap-2">
                                <span class="font-mono font-bold px-2 py-0.5 rounded bg-slate-200">{{ $asp->tracking_code }}</span>
                                <span class="font-bold text-[#78350F]">{{ $asp->category }}</span>
                                <span class="text-slate-500">· {{ $asp->displaySender() }} {{ $asp->sender_nim && !$asp->is_anonymous ? '(' . $asp->sender_nim . ')' : '' }}</span>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 font-bold">{{ $asp->status->label() }}</span>
                        </div>
                        <h3 class="font-bold text-[#3E2723]">{{ $asp->subject }}</h3>
                        <p class="text-sm text-slate-700">{{ $asp->message }}</p>

                        <form action="{{ route('admin.website.aspirations.update', $asp) }}" method="POST" class="grid sm:grid-cols-12 gap-3 pt-2 border-t border-slate-200">
                            @csrf @method('PUT')
                            <div class="sm:col-span-3">
                                <select name="status" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold">
                                    @foreach(['baru' => 'Baru Diterima', 'diproses' => 'Sedang Diproses', 'selesai' => 'Ditindaklanjuti', 'ditolak' => 'Ditolak'] as $k => $lbl)
                                        <option value="{{ $k }}" @selected($asp->status->value === $k)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="sm:col-span-7">
                                <input type="text" name="admin_response" value="{{ $asp->admin_response }}" placeholder="Tulis tanggapan resmi pengurus..."
                                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs">
                            </div>
                            <div class="sm:col-span-2">
                                <button type="submit" class="w-full py-2 rounded-xl bg-[#3E2723] text-white text-xs font-bold hover:bg-[#5D4037]">Simpan</button>
                            </div>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada aspirasi masuk.</p>
                @endforelse
            </div>
            <div>{{ $aspirations->links() }}</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="text-lg font-extrabold text-[#3E2723]">Pesan Halaman Kontak</h2>
            <div class="space-y-3">
                @forelse($messages as $msg)
                    <div class="p-4 rounded-2xl bg-[#FAF7F2] border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <p class="text-xs text-slate-500">{{ $msg->name }} ({{ $msg->email }}) · {{ $msg->created_at->format('d M Y H:i') }}</p>
                            <h3 class="font-bold text-sm text-[#3E2723]">{{ $msg->subject }}</h3>
                            <p class="text-xs text-slate-700">{{ $msg->message }}</p>
                        </div>
                        <form action="{{ route('admin.website.contact-messages.update', $msg) }}" method="POST" class="flex items-center gap-2 shrink-0">
                            @csrf @method('PUT')
                            <select name="status" class="rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                <option value="unread" @selected($msg->status === 'unread')>Belum Dibaca</option>
                                <option value="read" @selected($msg->status === 'read')>Sudah Dibaca</option>
                                <option value="replied" @selected($msg->status === 'replied')>Sudah Dibalas</option>
                            </select>
                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-800 text-white text-xs font-bold">Update</button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada pesan kontak masuk.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
