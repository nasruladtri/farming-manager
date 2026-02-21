<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FeedStandardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $standards = [
            ['umur_minggu' => 1, 'gram_per_ekor_per_hari' => 11],
            ['umur_minggu' => 2, 'gram_per_ekor_per_hari' => 17],
            ['umur_minggu' => 3, 'gram_per_ekor_per_hari' => 22],
            ['umur_minggu' => 4, 'gram_per_ekor_per_hari' => 28],
            ['umur_minggu' => 5, 'gram_per_ekor_per_hari' => 35],
            ['umur_minggu' => 6, 'gram_per_ekor_per_hari' => 41],
            ['umur_minggu' => 7, 'gram_per_ekor_per_hari' => 47],
            ['umur_minggu' => 8, 'gram_per_ekor_per_hari' => 51],
            ['umur_minggu' => 9, 'gram_per_ekor_per_hari' => 55],
            ['umur_minggu' => 10, 'gram_per_ekor_per_hari' => 58],
            ['umur_minggu' => 11, 'gram_per_ekor_per_hari' => 60],
            ['umur_minggu' => 12, 'gram_per_ekor_per_hari' => 64],
            ['umur_minggu' => 13, 'gram_per_ekor_per_hari' => 65],
            ['umur_minggu' => 14, 'gram_per_ekor_per_hari' => 68],
            ['umur_minggu' => 15, 'gram_per_ekor_per_hari' => 70],
            ['umur_minggu' => 16, 'gram_per_ekor_per_hari' => 71],
            ['umur_minggu' => 17, 'gram_per_ekor_per_hari' => 72],
            ['umur_minggu' => 18, 'gram_per_ekor_per_hari' => 75],
            ['umur_minggu' => 19, 'gram_per_ekor_per_hari' => 81],
            ['umur_minggu' => 20, 'gram_per_ekor_per_hari' => 93],
        ];

        foreach ($standards as $standard) {
            \App\Models\FeedStandard::updateOrCreate(
            ['umur_minggu' => $standard['umur_minggu']],
            ['gram_per_ekor_per_hari' => $standard['gram_per_ekor_per_hari']]
            );
        }
    }
}