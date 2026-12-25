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
    protected function casts(): array
    {
        return [
            'public_content' => 'array',
        ];
    }
}
