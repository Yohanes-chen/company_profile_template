<?php

namespace App\Livewire\Admin;

use App\Models\CompanySetting;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class HeroImageEditor extends Component
{
    use WithFileUploads;

    private const DEFAULTS = [
        'company_name' => 'Nama Perusahaan Anda',
        'hero_title' => 'Membangun solusi untuk masa depan.',
    ];

    #[Validate(
        [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
            'dimensions:min_width=800,min_height=500,max_width=6000,max_height=6000',
        ],
        as: 'gambar hero',
        message: [
            'photo.required' => 'Pilih gambar terlebih dahulu.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran file maksimal 5 MB.',
            'photo.dimensions' => 'Dimensi gambar harus minimal 800 × 500 px dan maksimal 6000 × 6000 px.',
        ],
    )]
    public ?TemporaryUploadedFile $photo = null;

    #[Locked]
    public string $imageUrl = '';

    public bool $showPicker = false;

    public bool $saved = false;

    public function mount(?string $imageUrl = null): void
    {
        $this->ensureAuthorized();
        $this->imageUrl = $imageUrl ?? '';
    }

    public function openPicker(): void
    {
        $this->ensureAuthorized();
        $this->showPicker = true;
        $this->saved = false;
    }

    public function closePicker(): void
    {
        $this->ensureAuthorized();
        $this->showPicker = false;
        $this->reset('photo');
        $this->resetValidation();
    }

    public function save(): void
    {
        $this->ensureAuthorized();
        $this->validate();

        $path = $this->photo?->storePublicly('company-profile', 'public');

        if (! is_string($path)) {
            throw new \RuntimeException('Gagal menyimpan gambar hero ke storage publik.');
        }

        $settings = CompanySetting::query()->first() ?? new CompanySetting(self::DEFAULTS);
        $settings->hero_image_url = Storage::disk('public')->url($path);

        if (! $settings->save()) {
            Storage::disk('public')->delete($path);

            throw new \RuntimeException('Gagal menyimpan URL gambar hero ke pengaturan perusahaan.');
        }

        $this->imageUrl = $settings->hero_image_url;
        $this->showPicker = false;
        $this->saved = true;
        $this->reset('photo');
        $this->resetValidation();
    }

    private function ensureAuthorized(): void
    {
        if (! auth()->check()) {
            throw new AuthorizationException('Silakan login sebagai admin untuk mengubah gambar website.');
        }
    }

    public function render(): View
    {
        return view('livewire.admin.hero-image-editor', [
            'staticContent' => CompanySetting::query()->first()?->public_content ?? [],
        ]);
    }
}
