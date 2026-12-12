<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\GalleryAlbum;
use App\Models\User;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminId = User::where('email', 'admin@muibukittinggi.or.id')->value('id') ?? 1;

        $albums = [
            [
                'title' => 'Rapat Koordinasi Dakwah Masjid Se-Kota Bukittinggi',
                'slug' => 'rapat-koordinasi-dakwah-masjid-se-kota-bukittinggi',
                'thumbnail' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/0c/Masjid_Raya_Bukittinggi-1.jpg/1280px-Masjid_Raya_Bukittinggi-1.jpg',
                'description' => 'Dokumentasi rapat koordinasi pengurus MUI Kota Bukittinggi bersama MUI kecamatan dan pengurus masjid.',
                'photos' => [
                    'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/0c/Masjid_Raya_Bukittinggi-1.jpg/1280px-Masjid_Raya_Bukittinggi-1.jpg',
                    'https://thumb.wikimedia.org/wikipedia/commons/thumb/2/23/Masjid_Raya_Bukittinggi-3.jpg/1280px-Masjid_Raya_Bukittinggi-3.jpg',
                ],
            ],
            [
                'title' => 'Pembinaan Kader Ulama Muda & Dai Kota Bukittinggi',
                'slug' => 'pembinaan-kader-ulama-muda-dai-kota-bukittinggi',
                'thumbnail' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/42/Masjid_Raya_Bukittinggi-4.jpg/1280px-Masjid_Raya_Bukittinggi-4.jpg',
                'description' => 'Rangkaian kegiatan pembinaan kader ulama muda dan pelatihan dakwah bagi muballigh muda di Kota Bukittinggi.',
                'photos' => [
                    'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/42/Masjid_Raya_Bukittinggi-4.jpg/1280px-Masjid_Raya_Bukittinggi-4.jpg',
                    'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/46/Masjid_Raya_Bukittinggi-5.jpg/1280px-Masjid_Raya_Bukittinggi-5.jpg',
                ],
            ],
            [
                'title' => 'Sosialisasi Sertifikasi Halal Pelaku UMKM Kuliner',
                'slug' => 'sosialisasi-sertifikasi-halal-pelaku-umkm-kuliner',
                'thumbnail' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/48/Jam_Gadang%2C_Bukittinggi%2C_2016-02-12_01.jpg/1280px-Jam_Gadang%2C_Bukittinggi%2C_2016-02-12_01.jpg',
                'description' => 'Pendampingan dan sosialisasi produk halal bagi pelaku usaha kuliner dan UMKM di Kota Bukittinggi.',
                'photos' => [
                    'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/48/Jam_Gadang%2C_Bukittinggi%2C_2016-02-12_01.jpg/1280px-Jam_Gadang%2C_Bukittinggi%2C_2016-02-12_01.jpg',
                    'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/81/Renovasi_Masjid_Jamik_Mandiangin_April_2023.jpg/1280px-Renovasi_Masjid_Jamik_Mandiangin_April_2023.jpg',
                ],
            ],
        ];

        foreach ($albums as $albumData) {
            $album = GalleryAlbum::updateOrCreate(
                ['slug' => $albumData['slug']],
                [
                    'title' => $albumData['title'],
                    'thumbnail' => $albumData['thumbnail'],
                    'description' => $albumData['description'],
                    'meta_title' => $albumData['title'],
                    'meta_description' => $albumData['description'],
                    'meta_keywords' => 'galeri, dokumentasi, mui bukittinggi',
                    'user_id' => $adminId,
                ]
            );

            foreach ($albumData['photos'] as $photoPath) {
                Gallery::firstOrCreate(
                    [
                        'gallery_album_id' => $album->id,
                        'foto' => $photoPath,
                    ],
                    [
                        'type' => 'foto',
                        'video' => null,
                        'user_id' => $adminId,
                    ]
                );
            }
        }
    }
}
