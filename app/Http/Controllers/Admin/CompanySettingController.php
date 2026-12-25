<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanySettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => CompanySetting::query()->firstOrNew([], [
                'company_name' => 'Nama Perusahaan Anda',
                'hero_title' => 'Membangun solusi untuk masa depan.',
            ]),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:180'],
            'about' => ['nullable', 'string', 'max:5000'],
            'hero_title' => ['required', 'string', 'max:180'],
            'hero_description' => ['nullable', 'string', 'max:2000'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:500'],
            'logo_url' => ['nullable', 'url', 'max:2048'],
            'hero_image_url' => ['nullable', 'url', 'max:2048'],
            'instagram_url' => ['nullable', 'url', 'max:2048'],
            'linkedin_url' => ['nullable', 'url', 'max:2048'],
        ]);

        $settings = CompanySetting::query()->first();

        if ($settings) {
            $settings->update($data);
        } else {
            CompanySetting::query()->create($data);
        }

        return redirect()->route('admin.settings.edit')->with('status', 'Pengaturan perusahaan berhasil disimpan.');
    }
}
