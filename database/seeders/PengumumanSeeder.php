<?php

namespace Database\Seeders;

use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Database\Seeder;

class PengumumanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminId = User::where('email', 'admin@muibukittinggi.or.id')->value('id') ?? 1;

        $items = [
            [
                'title' => 'Jadwal Layanan Konsultasi Syariah dan Permohonan Fatwa MUI Kota Bukittinggi',
                'slug' => 'jadwal-layanan-konsultasi-syariah-dan-permohonan-fatwa-mui-kota-bukittinggi',
                'content' => '<p>Diberitahukan kepada masyarakat Kota Bukittinggi bahwa layanan konsultasi keagamaan dan pengajuan pertanyaan syariah di Sekretariat MUI Kota Bukittinggi dibuka setiap hari Senin hingga Jumat pukul 09.00 sampai 15.00 WIB, serta dapat dikirimkan secara daring melalui halaman Kontak.</p>',
                'meta_title' => 'Jadwal Layanan Konsultasi Syariah MUI Kota Bukittinggi',
                'meta_description' => 'Informasi jam layanan konsultasi syariah dan permohonan fatwa MUI Kota Bukittinggi.',
                'meta_keywords' => 'konsultasi syariah, fatwa, mui bukittinggi',
            ],
            [
                'title' => 'Pendataan Ulang Da\'i, Khatib, dan Muballigh Se-Kota Bukittinggi',
                'slug' => 'pendataan-ulang-dai-khatib-dan-muballigh-se-kota-bukittinggi',
                'content' => '<p>Dalam rangka pemutakhiran direktori Da\'i MUI Kota Bukittinggi, para ustadz, khatib, dan muballigh yang berkhidmat di wilayah Kota Bukittinggi diimbau untuk mendaftar atau memperbarui profil keanggotaan melalui portal resmi ini.</p>',
                'meta_title' => 'Pendataan Ulang Da\'i MUI Kota Bukittinggi',
                'meta_description' => 'Imbauan pemutakhiran data da\'i dan khatib pada portal resmi MUI Kota Bukittinggi.',
                'meta_keywords' => 'pendataan dai, khatib, mui bukittinggi',
            ],
            [
                'title' => 'Pembukaan Pendaftaran Anggota dan Kontributor Kajian MUI Kota Bukittinggi',
                'slug' => 'pembukaan-pendaftaran-anggota-dan-kontributor-kajian-mui-kota-bukittinggi',
                'content' => '<p>MUI Kota Bukittinggi membuka pendaftaran anggota bagi para tokoh agama, akademisi, dan da\'i untuk berpartisipasi menyebarkan kajian keislaman yang mencerahkan umat melalui portal resmi MUI Kota Bukittinggi.</p>',
                'meta_title' => 'Pendaftaran Anggota MUI Kota Bukittinggi',
                'meta_description' => 'Informasi pendaftaran anggota dan kontributor kajian MUI Kota Bukittinggi.',
                'meta_keywords' => 'pendaftaran anggota, kontributor kajian, mui bukittinggi',
            ],
        ];

        foreach ($items as $item) {
            Pengumuman::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'is_active' => true,
                    'user_id' => $adminId,
                ])
            );
        }
    }
}
