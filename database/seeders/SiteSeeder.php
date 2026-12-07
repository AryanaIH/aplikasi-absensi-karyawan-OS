<?php

namespace Database\Seeders;

use App\Models\Site;
use Illuminate\Database\Seeder;

class SiteSeeder extends Seeder
{
    public function run(): void
    {
        $sites = [
            [
                'code' => 'SITE-SBY-01',
                'name' => 'Site Surabaya',
                'address' => 'Jl. Ahmad Yani No. 88, Gayungan, Kota Surabaya',
            ],
            [
                'code' => 'SITE-SDA-02',
                'name' => 'Site Sidoarjo',
                'address' => 'Jl. Raya Waru Km. 12, Kec. Waru, Kab. Sidoarjo',
            ],
        ];

        foreach ($sites as $site) {
            Site::updateOrCreate(
                ['code' => $site['code']],
                $site
            );
        }
    }
}
