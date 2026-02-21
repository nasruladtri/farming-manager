<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VaccineScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vaccines = [
            ['umur_minggu' => 0, 'nama_vaksin' => 'ND Lasota + IB H 120 (live)', 'keterangan' => 'Spray - Hari 1'],
            ['umur_minggu' => 0, 'nama_vaksin' => 'ND.Lasota + ND.IB (killed)', 'keterangan' => 'Subcutan - Hari 4'],
            ['umur_minggu' => 1, 'nama_vaksin' => 'Gumboro', 'keterangan' => 'Tetes mulut - Hari 10'],
            ['umur_minggu' => 1, 'nama_vaksin' => 'Toltracox', 'keterangan' => 'Minum - Hari 12 & 13'],
            ['umur_minggu' => 2, 'nama_vaksin' => 'Gumboro', 'keterangan' => 'Cekok  - Hari 20'],
            ['umur_minggu' => 3, 'nama_vaksin' => 'Toltracox', 'keterangan' => 'Minum - Hari 21 & 22'],
            ['umur_minggu' => 4, 'nama_vaksin' => 'AI', 'keterangan' => 'Suntik dada - Hari 30'],
            ['umur_minggu' => 5, 'nama_vaksin' => 'Coryza', 'keterangan' => 'Suntik dada - Hari 37'],
            ['umur_minggu' => 5, 'nama_vaksin' => 'Toltracox', 'keterangan' => 'Minum - Hari 39 & 40'],
            ['umur_minggu' => 6, 'nama_vaksin' => 'Pox', 'keterangan' => 'Tusuk sayap - Hari 45'],
            ['umur_minggu' => 7, 'nama_vaksin' => 'ND Lasota + IB (live)', 'keterangan' => 'Air minum - Hari 52'],
            ['umur_minggu' => 8, 'nama_vaksin' => 'ILT', 'keterangan' => ''],
            ['umur_minggu' => 9, 'nama_vaksin' => 'ND.IB Live', 'keterangan' => 'Tetes mata'],
            ['umur_minggu' => 10, 'nama_vaksin' => 'AI Plus', 'keterangan' => 'Suntik paha'],
            ['umur_minggu' => 11, 'nama_vaksin' => 'Coryza 2', 'keterangan' => 'Suntik paha'],
            ['umur_minggu' => 13, 'nama_vaksin' => 'Triple (ND+EDS+IB)', 'keterangan' => 'Suntik paha/Dada'],
            ['umur_minggu' => 14, 'nama_vaksin' => 'ND.IB Live', 'keterangan' => 'Tetes mata'],
            ['umur_minggu' => 16, 'nama_vaksin' => 'ND.G7.AI', 'keterangan' => 'Suntik dada/paha'],
            ['umur_minggu' => 22, 'nama_vaksin' => 'ND.IB Kill', 'keterangan' => 'Suntik paha'],
            ['umur_minggu' => 28, 'nama_vaksin' => 'AI h9n2', 'keterangan' => 'Suntik paha'],
            ['umur_minggu' => 22, 'nama_vaksin' => 'ND + IB KILL', 'keterangan' => 'Suntik paha (Layer)'],
            ['umur_minggu' => 27, 'nama_vaksin' => 'ND Lasota', 'keterangan' => 'Air minum/Tetes mata (Layer)'],
            ['umur_minggu' => 32, 'nama_vaksin' => 'ND + IB KILL', 'keterangan' => 'Suntik paha (Layer)'],
            ['umur_minggu' => 37, 'nama_vaksin' => 'ND Lasota', 'keterangan' => 'Air minum/Tetes mata (Layer)'],
            ['umur_minggu' => 42, 'nama_vaksin' => 'ND + IB KILL', 'keterangan' => 'Suntik paha (Layer)'],
            ['umur_minggu' => 47, 'nama_vaksin' => 'ND Lasota', 'keterangan' => 'Air minum/Tetes mata (Layer)'],
            ['umur_minggu' => 52, 'nama_vaksin' => 'ND + IB KILL', 'keterangan' => 'Suntik paha (Layer)'],
            ['umur_minggu' => 57, 'nama_vaksin' => 'ND Lasota', 'keterangan' => 'Air minum/Tetes mata (Layer)'],
            ['umur_minggu' => 62, 'nama_vaksin' => 'Ai', 'keterangan' => 'Suntik paha (Layer)'],
            ['umur_minggu' => 67, 'nama_vaksin' => 'ND Lasota', 'keterangan' => 'Air minum/Tetes mata (Layer)'],
            ['umur_minggu' => 72, 'nama_vaksin' => 'ND + IB KILL', 'keterangan' => 'Suntik paha (Layer)'],
            ['umur_minggu' => 77, 'nama_vaksin' => 'ND Lasota', 'keterangan' => 'Air minum/Tetes mata (Layer)'],
        ];

        foreach ($vaccines as $vaccine) {
            \App\Models\VaccineSchedule::create($vaccine);
        }
    }
}