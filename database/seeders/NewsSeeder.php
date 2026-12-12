<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\NewsCategory;
use App\Models\NewsComment;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $catBerita = NewsCategory::create([
            'name' => 'Berita',
            'slug' => 'berita',
            'description' => 'Warta kegiatan, musyawarah, dan syiar keagamaan MUI Kota Bukittinggi.',
            'meta_title' => 'Berita MUI Kota Bukittinggi',
            'meta_description' => 'Berita terbaru seputar kegiatan MUI Kota Bukittinggi.',
            'meta_keywords' => 'berita, warta umat, mui bukittinggi',
        ]);

        $catFatwa = NewsCategory::create([
            'name' => 'Fatwa',
            'slug' => 'fatwa',
            'description' => 'Kumpulan fatwa, tausiyah, dan panduan hukum Islam dari Komisi Fatwa MUI.',
            'meta_title' => 'Fatwa MUI Kota Bukittinggi',
            'meta_description' => 'Fatwa dan panduan syariah MUI Kota Bukittinggi.',
            'meta_keywords' => 'fatwa, hukum islam, mui bukittinggi',
        ]);

        $catKeumatan = NewsCategory::create([
            'name' => 'Keumatan',
            'slug' => 'keumatan',
            'description' => 'Program pemberdayaan masjid, zakat, wakaf, dan sosial kemasyarakatan.',
            'meta_title' => 'Info Keumatan MUI Kota Bukittinggi',
            'meta_description' => 'Informasi sosial dan pembinaan umat MUI Kota Bukittinggi.',
            'meta_keywords' => 'keumatan, masjid, zakat, mui bukittinggi',
        ]);

        $news1 = News::create([
            'title' => 'MUI Kota Bukittinggi Gelar Rapat Koordinasi Penguatan Dakwah Berbasis Masjid',
            'slug' => 'mui-kota-bukittinggi-gelar-rapat-koordinasi-penguatan-dakwah-berbasis-masjid',
            'content' => '<p>Majelis Ulama Indonesia (MUI) Kota Bukittinggi menggelar rapat koordinasi bersama pengurus masjid dan pimpinan MUI kecamatan se-Kota Bukittinggi. Pertemuan ini membahas penguatan peran masjid sebagai pusat pembinaan akhlak, pendidikan keluarga, dan pemberdayaan ekonomi umat.</p><p>Dalam arahannya, pimpinan MUI Kota Bukittinggi menekankan pentingnya materi khutbah dan kajian yang menyejukkan, memperkuat ukhuwah Islamiyah, serta menjawab tantangan generasi muda di era digital.</p>',
            'thumbnail' => null,
            'category_id' => $catBerita->id,
            'user_id' => 1,
            'status' => 'published',
            'meta_title' => 'Rapat Koordinasi Dakwah Berbasis Masjid MUI Kota Bukittinggi',
            'meta_description' => 'MUI Kota Bukittinggi menguatkan koordinasi dakwah berbasis masjid bersama MUI kecamatan.',
            'meta_keywords' => 'mui bukittinggi, dakwah masjid, rapat koordinasi',
        ]);

        $news2 = News::create([
            'title' => 'Sinergi MUI dan Pelaku UMKM Kuliner Bukittinggi Percepat Layanan Sertifikasi Halal',
            'slug' => 'sinergi-mui-dan-pelaku-umkm-kuliner-bukittinggi-percepat-layanan-sertifikasi-halal',
            'content' => '<p>Sebagai kota wisata kuliner di Sumatera Barat, Kota Bukittinggi membutuhkan jaminan kehalalan produk yang jelas bagi wisatawan maupun warga lokal. MUI Kota Bukittinggi mendorong pelaku UMKM agar segera melengkapi sertifikasi halal pada produk makanan dan minuman mereka.</p><p>Pendampingan teknis mencakup pemahaman titik kritis kehalalan bahan baku, kebersihan dapur produksi, hingga proses pengajuan dokumen secara tertib.</p>',
            'thumbnail' => null,
            'category_id' => $catKeumatan->id,
            'user_id' => 1,
            'status' => 'published',
            'meta_title' => 'Percepatan Sertifikasi Halal UMKM Kuliner Bukittinggi',
            'meta_description' => 'MUI Kota Bukittinggi mendampingi pelaku UMKM kuliner untuk penguatan produk halal.',
            'meta_keywords' => 'halal, umkm bukittinggi, mui bukittinggi',
        ]);

        News::create([
            'title' => 'Pembinaan Kader Ulama Muda untuk Memperkokoh Falsafah Adat Basandi Syarak',
            'slug' => 'pembinaan-kader-ulama-muda-untuk-memperkokoh-falsafah-adat-basandi-syarak',
            'content' => '<p>MUI Kota Bukittinggi menyelenggarakan program pembinaan kader ulama muda yang diikuti oleh utusan masjid, madrasah, dan organisasi kemahasiswaan Islam di Bukittinggi.</p><p>Para peserta dibekali pemahaman mendalam mengenai fikih kontemporer, metode dakwah bil hikmah, serta pelestarian nilai Adat Basandi Syarak, Syarak Basandi Kitabullah di tengah arus modernisasi.</p>',
            'thumbnail' => null,
            'category_id' => $catBerita->id,
            'user_id' => 1,
            'status' => 'published',
            'meta_title' => 'Pembinaan Kader Ulama Muda MUI Kota Bukittinggi',
            'meta_description' => 'Program kaderisasi ulama muda untuk menjaga syiar Islam di Kota Bukittinggi.',
            'meta_keywords' => 'kader ulama, bukittinggi, adat basandi syarak',
        ]);

        News::create([
            'title' => 'Fatwa dan Pedoman Etika Bermuamalah di Media Sosial bagi Umat Islam',
            'slug' => 'fatwa-dan-pedoman-etika-bermuamalah-di-media-sosial-bagi-umat-islam',
            'content' => '<p>Komisi Fatwa MUI menegaskan bahwa setiap muslim wajib menjaga lisan dan tulisan di ruang digital sebagaimana kewajiban menjaga ucapan secara langsung. Menyebarkan berita bohong (hoaks), ghibah, fitnah, dan ujaran kebencian melalui media sosial hukumnya haram.</p><p>Umat Islam diimbau untuk melakukan <em>tabayyun</em> (verifikasi kebenaran informasi) sebelum membagikan ulang konten apa pun, serta mengutamakan konten yang membawa ilmu dan kemaslahatan.</p>',
            'thumbnail' => null,
            'category_id' => $catFatwa->id,
            'user_id' => 1,
            'status' => 'published',
            'meta_title' => 'Pedoman Etika Bermedia Sosial MUI',
            'meta_description' => 'Penjelasan hukum Islam mengenai etika bermedia sosial dan kewajiban tabayyun.',
            'meta_keywords' => 'fatwa, etika media sosial, tabayyun, mui',
        ]);

        News::create([
            'title' => 'Hukum Transaksi Jual Beli Daring dan Prinsip Kejelasan Akad dalam Syariah',
            'slug' => 'hukum-transaksi-jual-beli-daring-dan-prinsip-kejelasan-akad-dalam-syariah',
            'content' => '<p>Jual beli secara daring diperbolehkan dalam Islam selama memenuhi rukun dan syarat jual beli, bebas dari unsur <em>gharar</em> (ketidakjelasan), penipuan, serta barang yang diperjualbelikan halal.</p><p>Penjual wajib mencantumkan spesifikasi barang, harga, dan kondisi sebenarnya secara jujur agar kerelaan kedua belah pihak (<em>\'an taradhin</em>) terpenuhi dengan sempurna.</p>',
            'thumbnail' => null,
            'category_id' => $catFatwa->id,
            'user_id' => 1,
            'status' => 'published',
            'meta_title' => 'Hukum Transaksi Daring dalam Pandangan Syariah',
            'meta_description' => 'Penjelasan rukun, syarat akad, dan larangan gharar pada transaksi daring.',
            'meta_keywords' => 'fatwa muamalah, jual beli online, syariah',
        ]);

        $comment1 = NewsComment::create([
            'name' => 'Zulfikar',
            'email' => 'zulfikar@contoh.id',
            'comment' => 'Alhamdulillah, informasi mengenai koordinasi dakwah masjid ini sangat bermanfaat bagi kami pengurus mushalla di Mandiangin.',
            'status' => 'approved',
            'news_id' => $news1->id,
        ]);

        NewsComment::create([
            'name' => 'Sekretariat MUI Bukittinggi',
            'email' => 'admin@muibukittinggi.or.id',
            'comment' => 'Waalaikumsalam, terima kasih Bapak Zulfikar. Silakan berkoordinasi dengan MUI Kecamatan Mandiangin Koto Selayan untuk jadwal berkala.',
            'status' => 'approved',
            'parent_id' => $comment1->id,
            'news_id' => $news1->id,
            'user_id' => 1,
        ]);

        NewsComment::create([
            'name' => 'Nurhayati',
            'email' => 'nurhayati@contoh.id',
            'comment' => 'Semoga pendampingan sertifikasi halal UMKM kuliner di Bukittinggi semakin mudah diakses pelaku usaha kecil.',
            'status' => 'approved',
            'news_id' => $news2->id,
        ]);
    }
}
