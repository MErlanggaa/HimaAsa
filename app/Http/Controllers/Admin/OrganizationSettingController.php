<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrganizationSetting;
use App\Services\AuditLogger;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizationSettingController extends Controller
{
    public function __construct(
        private readonly FileUploadService $fileUploadService,
    ) {}

    public function edit(): View
    {
        $settings = OrganizationSetting::allKeyed();

        return view('admin.website.settings', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'org_name' => ['required', 'string', 'max:100'],
            'org_full_name' => ['required', 'string', 'max:191'],
            'tagline' => ['required', 'string', 'max:255'],
            'hero_badge' => ['nullable', 'string', 'max:120'],
            'hero_description' => ['required', 'string', 'max:1000'],
            'about_profile' => ['required', 'string'],
            'about_history' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'cabinet_name' => ['required', 'string', 'max:120'],
            'cabinet_period' => ['required', 'string', 'max:64'],
            'cabinet_philosophy' => ['nullable', 'string', 'max:1000'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:64'],
            'whatsapp' => ['nullable', 'string', 'max:64'],
            'address' => ['required', 'string', 'max:500'],
            'office_hours' => ['nullable', 'string', 'max:160'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'tiktok_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'footer_text' => ['nullable', 'string', 'max:500'],
            'copyright_text' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:8192'],
        ]);

        $groups = [
            'org_name' => 'general',
            'org_full_name' => 'general',
            'tagline' => 'hero',
            'hero_badge' => 'hero',
            'hero_description' => 'hero',
            'about_profile' => 'about',
            'about_history' => 'about',
            'vision' => 'about',
            'mission' => 'about',
            'cabinet_name' => 'cabinet',
            'cabinet_period' => 'cabinet',
            'cabinet_philosophy' => 'cabinet',
            'email' => 'contact',
            'phone' => 'contact',
            'whatsapp' => 'contact',
            'address' => 'contact',
            'office_hours' => 'contact',
            'instagram_url' => 'social',
            'tiktok_url' => 'social',
            'youtube_url' => 'social',
            'linkedin_url' => 'social',
            'footer_text' => 'general',
            'copyright_text' => 'general',
        ];

        foreach ($groups as $key => $group) {
            OrganizationSetting::setValue($key, $validated[$key] ?? '', $group);
        }

        if ($request->hasFile('logo')) {
            $oldLogo = OrganizationSetting::getValue('logo_path');
            $path = $this->fileUploadService->uploadImage($request->file('logo'), 'settings', is_string($oldLogo) ? $oldLogo : null);
            OrganizationSetting::setValue('logo_path', $path, 'general', 'image');
        }

        AuditLogger::log(
            action: 'website.settings_updated',
            description: 'Pengaturan profil & informasi organisasi diperbarui',
            user: $request->user(),
            actorType: 'admin',
            request: $request,
        );

        return back()->with('success', 'Pengaturan website dan profil organisasi berhasil diperbarui.');
    }
}
