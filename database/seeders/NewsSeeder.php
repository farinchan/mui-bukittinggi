<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\NewsCategory;
use App\Models\NewsComment;
use App\Models\User;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminId = User::where('email', 'admin@muibukittinggi.or.id')->value('id') ?? 1;

        $catBerita = NewsCategory::updateOrCreate(
            ['slug' => 'berita'],
            [
                'name' => 'Berita',
                'description' => 'Warta kegiatan, musyawarah, dan syiar keagamaan MUI Kota Bukittinggi.',
                'meta_title' => 'Berita MUI Kota Bukittinggi',
                'meta_description' => 'Berita terbaru seputar kegiatan MUI Kota Bukittinggi.',
                'meta_keywords' => 'berita, warta umat, mui bukittinggi',
            ]
        );

        $catFatwa = NewsCategory::updateOrCreate(
            ['slug' => 'fatwa'],
            [
                'name' => 'Fatwa',
                'description' => 'Kumpulan fatwa, tausiyah, dan panduan hukum Islam dari Komisi Fatwa MUI.',
                'meta_title' => 'Fatwa MUI Kota Bukittinggi',
                'meta_description' => 'Fatwa dan panduan syariah MUI Kota Bukittinggi.',
                'meta_keywords' => 'fatwa, hukum islam, mui bukittinggi',
            ]
        );

        $catKeumatan = NewsCategory::updateOrCreate(
            ['slug' => 'keumatan'],
            [
                'name' => 'Keumatan',
                'description' => 'Program pemberdayaan masjid, zakat, wakaf, dan sosial kemasyarakatan.',
                'meta_title' => 'Info Keumatan MUI Kota Bukittinggi',
                'meta_description' => 'Informasi sosial dan pembinaan umat MUI Kota Bukittinggi.',
                'meta_keywords' => 'keumatan, masjid, zakat, mui bukittinggi',
            ]
        );

        $news1 = News::updateOrCreate(
            ['slug' => 'mui-kota-bukittinggi-gelar-rapat-koordinasi-penguatan-dakwah-berbasis-masjid'],
            [
                'title' => 'MUI Kota Bukittinggi Gelar Rapat Koordinasi Penguatan Dakwah Berbasis Masjid',
                'content' => '<p>Majelis Ulama Indonesia (MUI) Kota Bukittinggi menggelar rapat koordinasi bersama pengurus masjid dan pimpinan MUI kecamatan se-Kota Bukittinggi. Pertemuan ini membahas penguatan peran masjid sebagai pusat pembinaan akhlak, pendidikan keluarga, dan pemberdayaan ekonomi umat.</p><p>Dalam arahannya, pimpinan MUI Kota Bukittinggi menekankan pentingnya materi khutbah dan kajian yang menyejukkan, memperkuat ukhuwah Islamiyah, serta menjawab tantangan generasi muda di era digital.</p>',
                'thumbnail' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/0c/Masjid_Raya_Bukittinggi-1.jpg/1280px-Masjid_Raya_Bukittinggi-1.jpg',
                'category_id' => $catBerita->id,
                'user_id' => $adminId,
                'status' => 'published',
                'meta_title' => 'Rapat Koordinasi Dakwah Berbasis Masjid MUI Kota Bukittinggi',
                'meta_description' => 'MUI Kota Bukittinggi menguatkan koordinasi dakwah berbasis masjid bersama MUI kecamatan.',
                'meta_keywords' => 'mui bukittinggi, dakwah masjid, rapat koordinasi',
            ]
        );

        $news2 = News::updateOrCreate(
            ['slug' => 'sinergi-mui-dan-pelaku-umkm-kuliner-bukittinggi-percepat-layanan-sertifikasi-halal'],
            [
                'title' => 'Sinergi MUI dan Pelaku UMKM Kuliner Bukittinggi Percepat Layanan Sertifikasi Halal',
                'content' => '<p>Sebagai kota wisata kuliner di Sumatera Barat, Kota Bukittinggi membutuhkan jaminan kehalalan produk yang jelas bagi wisatawan maupun warga lokal. MUI Kota Bukittinggi mendorong pelaku UMKM agar segera melengkapi sertifikasi halal pada produk makanan dan minuman mereka.</p><p>Pendampingan teknis mencakup pemahaman titik kritis kehalalan bahan baku, kebersihan dapur produksi, hingga proses pengajuan dokumen secara tertib.</p>',
                'thumbnail' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/48/Jam_Gadang%2C_Bukittinggi%2C_2016-02-12_01.jpg/1280px-Jam_Gadang%2C_Bukittinggi%2C_2016-02-12_01.jpg',
                'category_id' => $catKeumatan->id,
                'user_id' => $adminId,
                'status' => 'published',
                'meta_title' => 'Percepatan Sertifikasi Halal UMKM Kuliner Bukittinggi',
                'meta_description' => 'MUI Kota Bukittinggi mendampingi pelaku UMKM kuliner untuk penguatan produk halal.',
                'meta_keywords' => 'halal, umkm bukittinggi, mui bukittinggi',
            ]
        );

        News::updateOrCreate(
            ['slug' => 'pembinaan-kader-ulama-muda-untuk-memperkokoh-falsafah-adat-basandi-syarak'],
            [
                'title' => 'Pembinaan Kader Ulama Muda untuk Memperkokoh Falsafah Adat Basandi Syarak',
                'content' => '<p>MUI Kota Bukittinggi menyelenggarakan program pembinaan kader ulama muda yang diikuti oleh utusan masjid, madrasah, dan organisasi kemahasiswaan Islam di Bukittinggi.</p><p>Para peserta dibekali pemahaman mendalam mengenai fikih kontemporer, metode dakwah bil hikmah, serta pelestarian nilai Adat Basandi Syarak, Syarak Basandi Kitabullah di tengah arus modernisasi.</p>',
                'thumbnail' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/46/Masjid_Raya_Bukittinggi-5.jpg/1280px-Masjid_Raya_Bukittinggi-5.jpg',
                'category_id' => $catBerita->id,
                'user_id' => $adminId,
                'status' => 'published',
                'meta_title' => 'Pembinaan Kader Ulama Muda MUI Kota Bukittinggi',
                'meta_description' => 'Program kaderisasi ulama muda untuk menjaga syiar Islam di Kota Bukittinggi.',
                'meta_keywords' => 'kader ulama, bukittinggi, adat basandi syarak',
            ]
        );

        News::updateOrCreate(
            ['slug' => 'fatwa-dan-pedoman-etika-bermuamalah-di-media-sosial-bagi-umat-islam'],
            [
                'title' => 'Fatwa dan Pedoman Etika Bermuamalah di Media Sosial bagi Umat Islam',
                'content' => '<p>Komisi Fatwa MUI menegaskan bahwa setiap muslim wajib menjaga lisan dan tulisan di ruang digital sebagaimana kewajiban menjaga ucapan secara langsung. Menyebarkan berita bohong (hoaks), ghibah, fitnah, dan ujaran kebencian melalui media sosial hukumnya haram.</p><p>Umat Islam diimbau untuk melakukan <em>tabayyun</em> (verifikasi kebenaran informasi) sebelum membagikan ulang konten apa pun, serta mengutamakan konten yang membawa ilmu dan kemaslahatan.</p>',
                'thumbnail' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/b/b5/Quran_page_-_Al-Baqara_Sura_-_Egyptian_National_Library.jpg/1280px-Quran_page_-_Al-Baqara_Sura_-_Egyptian_National_Library.jpg',
                'category_id' => $catFatwa->id,
                'user_id' => $adminId,
                'status' => 'published',
                'meta_title' => 'Pedoman Etika Bermedia Sosial MUI',
                'meta_description' => 'Penjelasan hukum Islam mengenai etika bermedia sosial dan kewajiban tabayyun.',
                'meta_keywords' => 'fatwa, etika media sosial, tabayyun, mui',
            ]
        );

        News::updateOrCreate(
            ['slug' => 'hukum-transaksi-jual-beli-daring-dan-prinsip-kejelasan-akad-dalam-syariah'],
            [
                'title' => 'Hukum Transaksi Jual Beli Daring dan Prinsip Kejelasan Akad dalam Syariah',
                'content' => '<p>Jual beli secara daring diperbolehkan dalam Islam selama memenuhi rukun dan syarat jual beli, bebas dari unsur <em>gharar</em> (ketidakjelasan), penipuan, serta barang yang diperjualbelikan halal.</p><p>Penjual wajib mencantumkan spesifikasi barang, harga, dan kondisi sebenarnya secara jujur agar kerelaan kedua belah pihak (<em>\'an taradhin</em>) terpenuhi dengan sempurna.</p>',
                'thumbnail' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/5/50/Birmingham_Quran_manuscript.jpg/1280px-Birmingham_Quran_manuscript.jpg',
                'category_id' => $catFatwa->id,
                'user_id' => $adminId,
                'status' => 'published',
                'meta_title' => 'Hukum Transaksi Daring dalam Pandangan Syariah',
                'meta_description' => 'Penjelasan rukun, syarat akad, dan larangan gharar pada transaksi daring.',
                'meta_keywords' => 'fatwa muamalah, jual beli online, syariah',
            ]
        );

        $comment1 = NewsComment::firstOrCreate(
            ['news_id' => $news1->id, 'email' => 'zulfikar@contoh.id'],
            [
                'name' => 'Zulfikar',
                'comment' => 'Alhamdulillah, informasi mengenai koordinasi dakwah masjid ini sangat bermanfaat bagi kami pengurus mushalla di Mandiangin.',
                'status' => 'approved',
            ]
        );

        NewsComment::firstOrCreate(
            ['news_id' => $news1->id, 'parent_id' => $comment1->id],
            [
                'name' => 'Sekretariat MUI Bukittinggi',
                'email' => 'admin@muibukittinggi.or.id',
                'comment' => 'Waalaikumsalam, terima kasih Bapak Zulfikar. Silakan berkoordinasi dengan MUI Kecamatan Mandiangin Koto Selayan untuk jadwal berkala.',
                'status' => 'approved',
                'user_id' => $adminId,
            ]
        );

        NewsComment::firstOrCreate(
            ['news_id' => $news2->id, 'email' => 'nurhayati@contoh.id'],
            [
                'name' => 'Nurhayati',
                'comment' => 'Semoga pendampingan sertifikasi halal UMKM kuliner di Bukittinggi semakin mudah diakses pelaku usaha kecil.',
                'status' => 'approved',
            ]
        );
    }
}
