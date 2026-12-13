@extends('layouts.app')

@section('title', 'Kontak — ' . ($orgSettings['org_name'] ?? 'HIMA ASA'))

@section('content')
    <section class="bg-[#352119] text-white py-8 sm:py-10 border-b border-[#C5A46D]/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-bold uppercase tracking-widest text-[#E0C995]">Hubungi Kami</p>
            <h1 class="font-display text-3xl sm:text-4xl font-extrabold mt-1">Kontak Sekretariat HIMA ASA</h1>
            <p class="text-[#F3EBDD]/80 text-sm mt-1.5 max-w-2xl">Terbuka untuk kemitraan, media partner, kunjungan organisasi, dan pertanyaan mahasiswa.</p>
        </div>
    </section>

    <section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-5 space-y-6">
            <div class="space-y-4 text-sm text-[#493025]">
                <h2 class="font-display text-xl font-extrabold text-[#352119]">Informasi Resmi</h2>
                <div class="space-y-3.5 pt-2">
                    <p class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-5 h-5 text-[#72503A] shrink-0 mt-0.5"></i>
                        <span>{{ $orgSettings['address'] ?? '-' }}</span>
                    </p>
                    <p class="flex items-center gap-3">
                        <i data-lucide="mail" class="w-5 h-5 text-[#72503A] shrink-0"></i>
                        <span>{{ $orgSettings['email'] ?? '-' }}</span>
                    </p>
                    @if(!empty($orgSettings['phone']))
                        <p class="flex items-center gap-3">
                            <i data-lucide="phone" class="w-5 h-5 text-[#72503A] shrink-0"></i>
                            <span>{{ $orgSettings['phone'] }}</span>
                        </p>
                    @endif
                    @if(!empty($orgSettings['office_hours']))
                        <p class="flex items-center gap-3">
                            <i data-lucide="clock" class="w-5 h-5 text-[#72503A] shrink-0"></i>
                            <span>{{ $orgSettings['office_hours'] }}</span>
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 bg-white rounded-2xl border border-[#C5A46D]/35 p-6 sm:p-8">
            <h2 class="font-display text-xl font-extrabold text-[#352119] mb-4">Kirim Pesan Langsung</h2>

            @if(session('contact_success'))
                <div class="mb-5 p-4 rounded-xl bg-[#F3EBDD] border border-[#C5A46D] text-[#352119] text-sm font-semibold">
                    {{ session('contact_success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#493025] mb-1">Nama</label>
                        <input type="text" name="name" required value="{{ old('name') }}" class="w-full rounded-xl border border-[#C5A46D]/40 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#493025] mb-1">Email</label>
                        <input type="email" name="email" required value="{{ old('email') }}" class="w-full rounded-xl border border-[#C5A46D]/40 px-3.5 py-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#493025] mb-1">Subjek</label>
                    <input type="text" name="subject" required value="{{ old('subject') }}" class="w-full rounded-xl border border-[#C5A46D]/40 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#493025] mb-1">Pesan</label>
                    <textarea name="message" rows="5" required class="w-full rounded-xl border border-[#C5A46D]/40 px-3.5 py-2.5 text-sm">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="px-6 py-3 rounded-xl bg-[#352119] text-[#FCF9F3] font-bold text-sm hover:bg-[#493025] transition cursor-pointer">
                    Kirim Pesan
                </button>
            </form>
        </div>
    </section>
@endsection
