<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable([
    'company_name',
    'tagline',
    'about',
    'hero_title',
    'hero_description',
    'email',
    'phone',
    'whatsapp_number',
    'whatsapp_message',
    'address',
    'logo_url',
    'hero_image_url',
    'share_image_url',
    'instagram_url',
    'linkedin_url',
    'public_content',
])]
class CompanySetting extends Model
{
    public const DEFAULT_HERO_OBJECT = 'ring';

    /** @var array<string, string> Nama bentuk di public/js/site-object.js beserta labelnya. */
    public const HERO_OBJECTS = [
        'ring' => 'Cincin',
        'pebble' => 'Kerikil',
        'blossom' => 'Bunga',
        'ribbon' => 'Pita',
        'bowl' => 'Mangkuk',
    ];

    /** Bentuk 3D yang tampil di hero selama tidak ada gambar. */
    public function heroObject(): string
    {
        $object = $this->public_content['hero.object'] ?? null;

        return is_string($object) && array_key_exists($object, self::HERO_OBJECTS)
            ? $object
            : self::DEFAULT_HERO_OBJECT;
    }

    /** Tautan chat WhatsApp dengan pesan pembuka, atau null selama nomornya belum diisi. */
    public function whatsappUrl(): ?string
    {
        if (blank($this->whatsapp_number)) {
            return null;
        }

        $message = $this->whatsapp_message ?: "Halo {$this->company_name}, saya ingin bertanya tentang layanan Anda.";

        return "https://wa.me/{$this->whatsapp_number}?text=".rawurlencode($message);
    }

    public function shareTitle(): string
    {
        return implode(' — ', array_filter([$this->company_name, $this->tagline]));
    }

    public function shareDescription(): string
    {
        return Str::limit(Str::squish($this->hero_description ?: $this->tagline ?: 'Profil perusahaan dan layanan kami.'), 180);
    }

    protected function casts(): array
    {
        return [
            'public_content' => 'array',
        ];
    }
}
