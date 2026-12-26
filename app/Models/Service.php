<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'icon', 'illustration', 'sort_order', 'is_active'])]
class Service extends Model
{
    /** @var array<string, string> Nama fungsi di public/vendor/hairline-0.5.1/index.js beserta labelnya. */
    public const ILLUSTRATIONS = [
        'plot' => 'Grafik',
        'terrain' => 'Pilar',
        'exploded' => 'Lapisan desain',
        'laptop' => 'Laptop',
        'phone' => 'Ponsel',
        'terminal' => 'Terminal',
        'branches' => 'Alur kerja',
        'hub' => 'Jaringan',
        'vault' => 'Keamanan',
        'loupe' => 'Riset',
        'dish' => 'Komunikasi',
        'keyboard' => 'Papan ketik',
        'turntable' => 'Balok berputar',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
