<?php

namespace App\Livewire\Admin;

use App\Models\CompanySetting;
use App\Models\Project;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use RuntimeException;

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

    #[Locked]
    public string $currentObject = CompanySetting::DEFAULT_HERO_OBJECT;

    public string $selectedObject = CompanySetting::DEFAULT_HERO_OBJECT;

    public bool $showPicker = false;

    public bool $saved = false;

    #[Locked]
    public string $savedMessage = '';

    public function mount(?string $imageUrl = null): void
    {
        $this->ensureAuthorized();
        $this->imageUrl = $imageUrl ?? '';
        $this->currentObject = CompanySetting::query()->first()?->heroObject() ?? CompanySetting::DEFAULT_HERO_OBJECT;
        $this->selectedObject = $this->currentObject;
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
        $this->selectedObject = $this->currentObject;
        $this->reset('photo');
        $this->resetValidation();
    }

    public function save(): void
    {
        $this->ensureAuthorized();
        $this->validate();

        $path = $this->photo?->storePublicly('company-profile', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('Gagal menyimpan gambar hero ke storage publik.');
        }

        $settings = CompanySetting::query()->first() ?? new CompanySetting(self::DEFAULTS);
        $oldImageUrl = $settings->hero_image_url;
        $settings->hero_image_url = Storage::disk('public')->url($path);

        if (! $settings->save()) {
            Storage::disk('public')->delete($path);

            throw new RuntimeException('Gagal menyimpan URL gambar hero ke pengaturan perusahaan.');
        }

        $this->deleteUnusedStoredImage($oldImageUrl);
        $this->imageUrl = $settings->hero_image_url;
        $this->showPicker = false;
        $this->markSaved('Gambar hero berhasil disimpan.');
        $this->reset('photo');
        $this->resetValidation();
    }

    public function saveObject(): void
    {
        $this->ensureAuthorized();
        $this->validate(
            ['selectedObject' => ['required', 'string', Rule::in(array_keys(CompanySetting::HERO_OBJECTS))]],
            ['selectedObject.*' => 'Pilih salah satu objek 3D yang tersedia.'],
        );

        $settings = CompanySetting::query()->first() ?? new CompanySetting(self::DEFAULTS);
        $settings->public_content = [
            ...($settings->public_content ?? []),
            'hero.object' => $this->selectedObject,
        ];

        if (! $settings->save()) {
            throw new RuntimeException('Gagal menyimpan objek 3D hero ke pengaturan perusahaan.');
        }

        $this->currentObject = $this->selectedObject;
        $this->showPicker = false;
        $this->markSaved('Objek 3D hero berhasil disimpan.');
    }

    /** Dialog tetap terbuka supaya admin bisa langsung memilih objek 3D pengganti. */
    public function removeImage(): void
    {
        $this->ensureAuthorized();
        $settings = CompanySetting::query()->first();
        $oldImageUrl = $settings?->hero_image_url;

        if ($settings !== null) {
            $settings->hero_image_url = null;

            if (! $settings->save()) {
                throw new RuntimeException('Gagal menghapus gambar hero dari pengaturan perusahaan.');
            }
        }

        $this->deleteUnusedStoredImage($oldImageUrl);
        $this->imageUrl = '';
        $this->markSaved('Gambar hero sudah dihapus.');
        $this->reset('photo');
        $this->resetValidation();
    }

    private function markSaved(string $message): void
    {
        $this->saved = true;
        $this->savedMessage = $message;
    }

    private function deleteUnusedStoredImage(?string $imageUrl): void
    {
        if ($imageUrl === null || $imageUrl === '') {
            return;
        }

        $storageUrl = rtrim(Storage::disk('public')->url(''), '/').'/';

        if (! str_starts_with($imageUrl, $storageUrl)) {
            return;
        }

        $path = substr($imageUrl, strlen($storageUrl));
        $directoryPrefix = 'company-profile/';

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
            throw new RuntimeException('Gagal menghapus gambar hero lama dari storage publik.');
        }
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
