<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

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
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hero_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
                'dimensions:min_width=800,min_height=500,max_width=6000,max_height=6000',
            ],
            'instagram_url' => ['nullable', 'url', 'max:2048'],
            'linkedin_url' => ['nullable', 'url', 'max:2048'],
        ], [
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.mimes' => 'Format logo harus JPG, PNG, atau WebP.',
            'logo.max' => 'Ukuran logo maksimal 5 MB.',
            'hero_image.image' => 'File gambar hero harus berupa gambar.',
            'hero_image.mimes' => 'Format gambar hero harus JPG, PNG, atau WebP.',
            'hero_image.max' => 'Ukuran gambar hero maksimal 5 MB.',
            'hero_image.dimensions' => 'Dimensi gambar hero harus minimal 800 × 500 px dan maksimal 6000 × 6000 px.',
        ]);

        $settings = CompanySetting::query()->first() ?? new CompanySetting;
        $uploadedPaths = [];
        $oldImageUrls = [];

        foreach (['logo' => 'logo_url', 'hero_image' => 'hero_image_url'] as $field => $column) {
            $image = $request->file($field);

            if ($image === null) {
                continue;
            }

            $oldImageUrls[] = $settings->{$column};
            $path = $image->storePublicly('company-profile', 'public');

            if (! is_string($path)) {
                foreach ($uploadedPaths as $uploadedPath) {
                    Storage::disk('public')->delete($uploadedPath);
                }

                throw new RuntimeException("Gagal menyimpan {$field} ke storage publik.");
            }

            $uploadedPaths[] = $path;
            $data[$column] = Storage::disk('public')->url($path);
        }

        unset($data['logo'], $data['hero_image']);
        $settings->fill($data);

        if (! $settings->save()) {
            foreach ($uploadedPaths as $uploadedPath) {
                Storage::disk('public')->delete($uploadedPath);
            }

            throw new RuntimeException('Gagal menyimpan pengaturan perusahaan.');
        }

        foreach (array_unique($oldImageUrls) as $oldImageUrl) {
            $this->deleteUnusedStoredImage($oldImageUrl, 'company-profile');
        }

        return redirect()->route('admin.settings.edit')->with('status', 'Pengaturan perusahaan berhasil disimpan.');
    }

    private function deleteUnusedStoredImage(?string $imageUrl, string $directory): void
    {
        if ($imageUrl === null || $imageUrl === '') {
            return;
        }

        $storageUrl = rtrim(Storage::disk('public')->url(''), '/').'/';

        if (! str_starts_with($imageUrl, $storageUrl)) {
            return;
        }

        $path = substr($imageUrl, strlen($storageUrl));
        $directoryPrefix = "{$directory}/";

        if (! str_starts_with($path, $directoryPrefix)) {
            return;
        }

        $filename = substr($path, strlen($directoryPrefix));

        if (preg_match('/\A[a-z0-9][a-z0-9._-]*\.(?:jpe?g|png|webp)\z/i', $filename) !== 1) {
            return;
        }

        $settingsStillUseImage = CompanySetting::query()
            ->where('logo_url', $imageUrl)
            ->orWhere('hero_image_url', $imageUrl)
            ->exists();
        $projectsStillUseImage = Project::query()->where('image_url', $imageUrl)->exists();

        if ($settingsStillUseImage || $projectsStillUseImage) {
            return;
        }

        if (! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Gagal menghapus gambar lama dari storage publik.');
        }
    }
}
