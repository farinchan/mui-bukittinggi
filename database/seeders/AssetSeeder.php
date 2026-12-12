<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetType;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pt = AssetType::updateOrCreate(
            ['slug' => 'perguruan-tinggi-islam'],
            [
                'icon' => null,
                'name' => 'Perguruan Tinggi Islam',
                'description' => 'Perguruan tinggi Islam dan kampus mitra dakwah di Kota Bukittinggi.',
                'meta_title' => 'Perguruan Tinggi Islam Kota Bukittinggi',
                'meta_description' => 'Daftar perguruan tinggi Islam di Kota Bukittinggi.',
                'meta_keywords' => 'perguruan tinggi islam, bukittinggi',
            ]
        );

        $sekolah = AssetType::updateOrCreate(
            ['slug' => 'madrasah-sekolah-islam'],
            [
                'icon' => null,
                'name' => 'Madrasah & Sekolah Islam',
                'description' => 'Lembaga pendidikan dasar dan menengah berbasis Islam di Kota Bukittinggi.',
                'meta_title' => 'Madrasah dan Sekolah Islam Kota Bukittinggi',
                'meta_description' => 'Daftar madrasah dan sekolah Islam di Kota Bukittinggi.',
                'meta_keywords' => 'madrasah, sekolah islam, bukittinggi',
            ]
        );

        $masjid = AssetType::updateOrCreate(
            ['slug' => 'masjid-jami-agung'],
            [
                'icon' => null,
                'name' => 'Masjid Jami & Agung',
                'description' => 'Masjid besar dan pusat kegiatan ibadah umat Islam di Kota Bukittinggi.',
                'meta_title' => 'Masjid di Kota Bukittinggi',
                'meta_description' => 'Daftar masjid jami dan masjid agung di Kota Bukittinggi.',
                'meta_keywords' => 'masjid, bukittinggi, ibadah',
            ]
        );

        $assets = [
            [
                'name' => 'UIN Sjech M. Djamil Djambek Bukittinggi',
                'description' => 'Perguruan tinggi keagamaan Islam negeri yang berperan mencetak sarjana dan cendekiawan muslim di Sumatera Barat.',
                'address' => 'Jl. Gurun Aua, Kubang Putiah, Kec. Banuhampu / Kota Bukittinggi, Sumatera Barat',
                'latitude' => '-0.3217818130015428',
                'longitude' => '100.39779632518409',
                'phone' => '(0752) 33136',
                'email' => 'info@uinbukittinggi.ac.id',
                'website' => 'https://uinbukittinggi.ac.id',
                'asset_type_id' => $pt->id,
            ],
            [
                'name' => 'Universitas Muhammadiyah Sumatera Barat (Kampus Bukittinggi)',
                'description' => 'Kampus perguruan tinggi Islam di Kota Bukittinggi yang menyelenggarakan pendidikan tinggi dan pengabdian masyarakat.',
                'address' => 'Jl. By Pass Aur Kuning, Kota Bukittinggi, Sumatera Barat 26131',
                'latitude' => '-0.3125',
                'longitude' => '100.3832',
                'phone' => '(0752) 22158',
                'email' => 'info@umsb.ac.id',
                'website' => 'https://umsb.ac.id',
                'asset_type_id' => $pt->id,
            ],
            [
                'name' => 'MAN 1 Kota Bukittinggi',
                'description' => 'Madrasah Aliyah Negeri unggulan di Kota Bukittinggi yang memadukan kurikulum nasional dan penguatan ilmu keislaman.',
                'address' => 'Jl. By Pass Gulai Bancah, Kec. Mandiangin Koto Selayan, Kota Bukittinggi',
                'latitude' => '-0.2921',
                'longitude' => '100.3788',
                'phone' => '(0752) 624511',
                'email' => 'info@man1bukittinggi.sch.id',
                'website' => null,
                'asset_type_id' => $sekolah->id,
            ],
            [
                'name' => 'Masjid Agung Tangah Sawah',
                'description' => 'Masjid bersejarah yang menjadi pusat pelaksanaan ibadah, pengajian rutin, dan syiar Islam di pusat Kota Bukittinggi.',
                'address' => 'Jl. Tangah Sawah, Kec. Guguk Panjang, Kota Bukittinggi, Sumatera Barat',
                'latitude' => '-0.3029',
                'longitude' => '100.3679',
                'phone' => null,
                'email' => null,
                'website' => null,
                'asset_type_id' => $masjid->id,
            ],
            [
                'name' => 'Masjid Jamik Birugo',
                'description' => 'Masjid jami yang aktif menyelenggarakan kajian keislaman dan kegiatan sosial kemasyarakatan di Aur Birugo Tigo Baleh.',
                'address' => 'Birugo, Kec. Aur Birugo Tigo Baleh, Kota Bukittinggi, Sumatera Barat',
                'latitude' => '-0.3137',
                'longitude' => '100.3772',
                'phone' => null,
                'email' => null,
                'website' => null,
                'asset_type_id' => $masjid->id,
            ],
        ];

        foreach ($assets as $asset) {
            Asset::updateOrCreate(
                ['name' => $asset['name']],
                $asset
            );
        }
    }
}
