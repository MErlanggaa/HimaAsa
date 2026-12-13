@extends('layouts.admin')

@section('title', 'Profil & Pengaturan Website — Admin HIMA ASA')
@section('page_title', 'Profil & Pengaturan Website')

@section('content')
    <form action="{{ route('admin.website.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="font-extrabold text-[#3E2723]">Identitas Utama & Hero Homepage</h2>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Singkat Organisasi</label>
                    <input type="text" name="org_name" required value="{{ old('org_name', $settings['org_name'] ?? 'HIMA ASA') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Organisasi</label>
                    <input type="text" name="org_full_name" required value="{{ old('org_full_name', $settings['org_full_name'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tagline Organisasi</label>
                    <input type="text" name="tagline" required value="{{ old('tagline', $settings['tagline'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Badge Hero</label>
                    <input type="text" name="hero_badge" value="{{ old('hero_badge', $settings['hero_badge'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Singkat Hero</label>
                <textarea name="hero_description" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('hero_description', $settings['hero_description'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Logo Organisasi (Opsional, PNG/JPG/SVG)</label>
                <input type="file" name="logo" accept="image/*" class="text-sm">
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="font-extrabold text-[#3E2723]">Tentang, Sejarah, Visi & Misi</h2>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Profil HIMA ASA</label>
                <textarea name="about_profile" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('about_profile', $settings['about_profile'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Sejarah Organisasi</label>
                <textarea name="about_history" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('about_history', $settings['about_history'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Visi Organisasi</label>
                <textarea name="vision" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('vision', $settings['vision'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Misi Organisasi (1 poin per baris)</label>
                <textarea name="mission" rows="5" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('mission', $settings['mission'] ?? '') }}</textarea>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="font-extrabold text-[#3E2723]">Informasi Kabinet, Kontak & Media Sosial</h2>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kabinet</label>
                    <input type="text" name="cabinet_name" required value="{{ old('cabinet_name', $settings['cabinet_name'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Periode Kabinet</label>
                    <input type="text" name="cabinet_period" required value="{{ old('cabinet_period', $settings['cabinet_period'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email Resmi</label>
                    <input type="email" name="email" required value="{{ old('email', $settings['email'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Telepon / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone', $settings['phone'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jam Operasional Sekretariat</label>
                    <input type="text" name="office_hours" value="{{ old('office_hours', $settings['office_hours'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Copyright Footer</label>
                    <input type="text" name="copyright_text" value="{{ old('copyright_text', $settings['copyright_text'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">URL Instagram</label>
                    <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">URL YouTube</label>
                    <input type="url" name="youtube_url" value="{{ old('youtube_url', $settings['youtube_url'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">URL LinkedIn</label>
                    <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $settings['linkedin_url'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">URL TikTok</label>
                    <input type="url" name="tiktok_url" value="{{ old('tiktok_url', $settings['tiktok_url'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Filosofi Kabinet</label>
                <textarea name="cabinet_philosophy" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('cabinet_philosophy', $settings['cabinet_philosophy'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Sekretariat</label>
                <textarea name="address" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('address', $settings['address'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Footer</label>
                <textarea name="footer_text" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('footer_text', $settings['footer_text'] ?? '') }}</textarea>
            </div>
        </div>

        <button type="submit" class="px-6 py-3 rounded-xl bg-[#3E2723] text-white font-bold text-sm hover:bg-[#5D4037]">Simpan Pengaturan Website</button>
    </form>
@endsection
