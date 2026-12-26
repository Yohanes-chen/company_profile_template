<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\SiteTheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppearanceController extends Controller
{
    public function edit(): View
    {
        return view('admin.appearance.edit', [
            'theme' => SiteTheme::fromSettings(CompanySetting::query()->first()),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate(SiteTheme::rules(), [
            'colors.*.hex_color' => 'Warna harus berupa kode seperti #2b1b15.',
            'colors.*.size' => 'Warna harus berupa kode seperti #2b1b15.',
            'colors.*.required_if' => 'Lengkapi ketiga warna.',
        ]);

        $settings = CompanySetting::query()->firstOrNew([], [
            'company_name' => 'Nama Perusahaan Anda',
            'hero_title' => 'Membangun solusi untuk masa depan.',
        ]);
        $settings->public_content = [
            ...($settings->public_content ?? []),
            'appearance' => SiteTheme::appearanceFrom($data),
        ];
        $settings->save();

        return redirect()->route('admin.appearance.edit')->with('status', 'Tampilan website berhasil disimpan.');
    }
}
