<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        CompanySetting::query()->firstOrCreate([], [
            'company_name' => 'Nama Perusahaan Anda',
            'tagline' => 'Partner terpercaya untuk bertumbuh.',
            'about' => 'Ceritakan perjalanan, nilai, dan keunggulan perusahaan Anda di sini.',
            'hero_title' => 'Membangun solusi untuk masa depan.',
            'hero_description' => 'Kami membantu bisnis berkembang melalui strategi, kreativitas, dan teknologi.',
            'email' => 'halo@perusahaananda.com',
            'phone' => '+62 21 5555 0101',
            'address' => 'Jakarta, Indonesia',
        ]);

        foreach ([
            ['title' => 'Strategi Digital', 'description' => 'Rencana digital yang dirancang sesuai tujuan dan kebutuhan bisnis Anda.', 'icon' => '01', 'illustration' => 'plot'],
            ['title' => 'Desain & Branding', 'description' => 'Identitas dan pengalaman visual yang konsisten untuk memperkuat brand.', 'icon' => '02', 'illustration' => 'exploded'],
            ['title' => 'Pengembangan Web', 'description' => 'Website cepat, responsif, dan mudah dikembangkan bersama bisnis Anda.', 'icon' => '03', 'illustration' => 'laptop'],
        ] as $index => $service) {
            Service::query()->firstOrCreate(['title' => $service['title']], [
                ...$service,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }

        foreach ([
            ['title' => 'Identitas Brand Modern', 'category' => 'Branding', 'description' => 'Penyegaran identitas visual untuk bisnis yang terus bertumbuh.'],
            ['title' => 'Platform Digital Terpadu', 'category' => 'Web Development', 'description' => 'Pengalaman digital yang sederhana untuk kebutuhan pelanggan.'],
            ['title' => 'Kampanye Peluncuran Produk', 'category' => 'Strategi Digital', 'description' => 'Kampanye digital untuk menjangkau audiens yang tepat.'],
        ] as $index => $project) {
            Project::query()->firstOrCreate(['title' => $project['title']], [
                ...$project,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }
}
