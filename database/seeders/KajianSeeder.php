<?php

namespace Database\Seeders;

use App\Models\Kajian;
use App\Models\KajianComment;
use App\Models\User;
use Illuminate\Database\Seeder;

class KajianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ustadz1Id = User::where('email', 'ahmad.fauzi@muibukittinggi.or.id')->value('id') ?? 2;
        $ustadz2Id = User::where('email', 'rahmat.hidayat@muibukittinggi.or.id')->value('id') ?? 3;
        $ustadz3Id = User::where('email', 'syamsul.bahri@muibukittinggi.or.id')->value('id') ?? $ustadz1Id;
        $ustadz4Id = User::where('email', 'fatimah.azzahra@muibukittinggi.or.id')->value('id') ?? $ustadz2Id;

        $kajian1 = Kajian::updateOrCreate(
            ['slug' => 'adab-bermuamalah-dan-amanah-dalam-menunaikan-hutang-piutang'],
            [
                'title' => 'Adab Bermuamalah dan Amanah dalam Menunaikan Hutang Piutang',
                'content' => '<p>Islam mengatur urusan hutang piutang dengan sangat teliti agar tidak menimbulkan perselisihan maupun kezaliman di antara sesama muslim. Allah Subhanahu wa Ta\'ala bahkan memerintahkan pencatatan transaksi hutang piutang secara jelas sebagaimana termaktub dalam Surah Al-Baqarah ayat 282.</p><blockquote>Dari Abu Hurairah radhiyallahu \'anhu, Rasulullah shallallahu \'alaihi wa sallam bersabda: "Penundaan pembayaran hutang oleh orang yang mampu adalah suatu kezaliman." (HR. Bukhari dan Muslim)</blockquote><p>Oleh karena itu, seseorang yang berhutang wajib memiliki niat tulus untuk melunasi tepat waktu, sementara pemberi pinjaman dianjurkan bersikap lapang dada apabila pihak yang berhutang benar-benar mengalami kesulitan.</p>',
                'tags' => 'fiqih, muamalah, hutang, amanah',
                'thumbnail' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/b/b5/Quran_page_-_Al-Baqara_Sura_-_Egyptian_National_Library.jpg/1280px-Quran_page_-_Al-Baqara_Sura_-_Egyptian_National_Library.jpg',
                'status' => 'published',
                'meta_title' => 'Adab Bermuamalah dan Amanah dalam Hutang Piutang',
                'meta_description' => 'Kajian fikih muamalah tentang pencatatan hutang dan adab melunasi amanah.',
                'meta_keywords' => 'fiqih, muamalah, hutang, amanah',
                'user_id' => $ustadz1Id,
            ]
        );

        Kajian::updateOrCreate(
            ['slug' => 'menjaga-ukhuwah-islamiyah-di-tengah-perbedaan-pendapat-fikih'],
            [
                'title' => 'Menjaga Ukhuwah Islamiyah di Tengah Perbedaan Pendapat Fikih',
                'content' => '<p>Perbedaan pendapat dalam persoalan cabang (<em>furu\'iyyah</em>) fikih merupakan khazanah keilmuan Islam yang telah berlangsung sejak generasi salaf. Para imam mazhab saling menghormati ijtihad satu sama lain tanpa memutus tali persaudaraan.</p><p>Kunci merawat ukhuwah adalah membedakan antara perkara prinsipil (<em>ushul</em>) yang disepakati dengan perkara ijtihadi yang memiliki keluasan dalil, serta mengedepankan adab berdiskusi dengan ilmu dan ketawadhuan.</p>',
                'tags' => 'ukhuwah, fiqih, adab, toleransi',
                'thumbnail' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/6/6b/Interior_Kubah_Masjid_Raya_Sumatera_Barat.jpg/1280px-Interior_Kubah_Masjid_Raya_Sumatera_Barat.jpg',
                'status' => 'published',
                'meta_title' => 'Menjaga Ukhuwah Islamiyah di Tengah Perbedaan Fikih',
                'meta_description' => 'Panduan adab menyikapi ikhtilaf fikih agar persaudaraan umat tetap kokoh.',
                'meta_keywords' => 'ukhuwah, ikhtilaf, fiqih, adab',
                'user_id' => $ustadz2Id,
            ]
        );

        Kajian::updateOrCreate(
            ['slug' => 'keutamaan-shalat-berjamaah-dan-memakmurkan-masjid-di-lingkungan-sekitar'],
            [
                'title' => 'Keutamaan Shalat Berjamaah dan Memakmurkan Masjid di Lingkungan Sekitar',
                'content' => '<p>Masjid bukan sekadar tempat sujud, melainkan pusat peradaban dan pemersatu hati kaum muslimin. Memakmurkan masjid diawali dengan keikhlasan menjaga shalat lima waktu secara berjamaah.</p><p>Selain meraih pahala berlipat ganda, shalat berjamaah menumbuhkan kepedulian sosial antar-tetangga sehingga kondisi jamaah yang sakit atau membutuhkan bantuan dapat segera diketahui dan dibantu.</p>',
                'tags' => 'ibadah, shalat berjamaah, masjid',
                'thumbnail' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/0c/Ruang_Ibadah_Utama_Masjid_Raya_Sumatera_Barat.jpg/1280px-Ruang_Ibadah_Utama_Masjid_Raya_Sumatera_Barat.jpg',
                'status' => 'published',
                'meta_title' => 'Keutamaan Shalat Berjamaah dan Memakmurkan Masjid',
                'meta_description' => 'Renungan tentang peran shalat berjamaah dalam menguatkan kepedulian sosial jamaah.',
                'meta_keywords' => 'shalat berjamaah, masjid, ibadah',
                'user_id' => $ustadz3Id,
            ]
        );

        Kajian::updateOrCreate(
            ['slug' => 'prinsip-kehalalan-harta-dan-keberkahan-nafkah-keluarga'],
            [
                'title' => 'Prinsip Kehalalan Harta dan Keberkahan Nafkah Keluarga',
                'content' => '<p>Harta yang halal bukan hanya diukur dari bentuk bendanya, tetapi juga dari cara memperolehnya. Keberkahan rezeki menghadirkan ketenangan batin, kecukupan hidup, dan mudahnya anggota keluarga dalam ketaatan kepada Allah.</p><p>Menjauhi praktik riba, suap, dan kecurangan timbangan adalah pondasi menjaga kehalalan nafkah yang diberikan kepada anak dan keluarga.</p>',
                'tags' => 'ekonomi syariah, rezeki halal, keluarga',
                'thumbnail' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/2/23/Masjid_Raya_Bukittinggi-3.jpg/1280px-Masjid_Raya_Bukittinggi-3.jpg',
                'status' => 'published',
                'meta_title' => 'Prinsip Kehalalan Harta dan Keberkahan Nafkah',
                'meta_description' => 'Kajian ekonomi syariah mengenai cara memperoleh rezeki halal dan berkah.',
                'meta_keywords' => 'ekonomi syariah, rezeki halal, keluarga sakinah',
                'user_id' => $ustadz4Id,
            ]
        );

        Kajian::updateOrCreate(
            ['slug' => 'mendidik-akhlak-anak-di-era-digital-berdasarkan-teladan-rasulullah'],
            [
                'title' => 'Mendidik Akhlak Anak di Era Digital Berdasarkan Teladan Rasulullah',
                'content' => '<p>Tantangan terbesar orang tua masa kini adalah membentengi akhlak anak dari paparan informasi yang tidak tersaring di internet. Keteladanan orang tua di rumah jauh lebih efektif daripada sekadar larangan lisan.</p><p>Rasulullah shallallahu \'alaihi wa sallam mendidik generasi muda dengan kasih sayang, dialog yang jujur, serta menanamkan rasa diawasi oleh Allah Subhanahu wa Ta\'ala (<em>muraqabah</em>) di mana pun berada.</p>',
                'tags' => 'akhlak, pendidikan islam, keluarga',
                'thumbnail' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/81/Renovasi_Masjid_Jamik_Mandiangin_April_2023.jpg/1280px-Renovasi_Masjid_Jamik_Mandiangin_April_2023.jpg',
                'status' => 'published',
                'meta_title' => 'Mendidik Akhlak Anak di Era Digital',
                'meta_description' => 'Panduan tarbiyah islamiyah dalam membina akhlak anak di tengah perkembangan teknologi.',
                'meta_keywords' => 'akhlak, tarbiyah, parenting islami',
                'user_id' => $ustadz1Id,
            ]
        );

        KajianComment::firstOrCreate(
            ['kajian_id' => $kajian1->id, 'email' => 'umar.faruq@contoh.id'],
            [
                'name' => 'Umar Faruq',
                'comment' => 'Jazakumullahu khairan Ustadz, penjelasan tentang pencatatan hutang sangat mengingatkan kita untuk tertib bermuamalah.',
                'status' => 'approved',
            ]
        );
    }
}
