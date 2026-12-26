<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'company_name',
    'tagline',
    'about',
    'hero_title',
    'hero_description',
    'email',
    'phone',
    'address',
    'logo_url',
    'hero_image_url',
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

    protected function casts(): array
    {
        return [
            'public_content' => 'array',
        ];
    }
}
