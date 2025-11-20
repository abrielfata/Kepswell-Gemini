<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asset;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        $assets = [
            'TikTok @kepswell_official',
            'TikTok @kepswell_store',
            'TikTok @kepswell_promo',
            'TikTok @kepswell_live',
            'TikTok @kepswell_vip',
        ];

        foreach ($assets as $asset) {
            Asset::create(['name' => $asset]);
        }
    }
}