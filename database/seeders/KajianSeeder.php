<?php

namespace Database\Seeders;

use App\Models\Kajian;
use App\Models\KajianComment;
use Illuminate\Database\Seeder;

class KajianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kajian1 = Kajian::create([
            'title' => 'Adab Bermuamalah dan Amanah dalam Menunaikan Hutang Piutang',
            'slug' => 'adab-bermuamalah-dan-amanah-dalam-menunaikan-hutang-piutang',
            'content' => '<p>Islam mengatur urusan hutang piutang dengan sangat teliti agar tidak menimbulkan perselisihan maupun kezaliman di antara sesama muslim. Allah Subhanahu wa Ta\'ala bahkan memerintahkan pencatatan transaksi hutang piutang secara jelas sebagaimana termaktub dalam Surah Al-Baqarah ayat 282.</p><blockquote>Dari Abu Hurairah radhiyallahu \'anhu, Rasulullah shallallahu \'alaihi wa sallam bersabda: "Penundaan pembayaran hutang oleh orang yang mampu adalah suatu kezaliman." (HR. Bukhari dan Muslim)</blockquote><p>Oleh karena itu, seseorang yang berhutang wajib memiliki niat tulus untuk melunasi tepat waktu, sementara pemberi pinjaman dianjurkan bersikap lapang dada apabila pihak yang berhutang benar-benar mengalami kesulitan.</p>',
            'tags' => 'fiqih, muamalah, hutang, amanah',
            'thumbnail' => null,
            'status' => 'published',
            'meta_title' => 'Adab Bermuamalah dan Amanah dalam Hutang Piutang',
            'meta_description' => 'Kajian fikih muamalah tentang pencatatan hutang dan adab melunasi amanah.',
            'meta_keywords' => 'fiqih, muamalah, hutang, amanah',
            'user_id' => 2,
        ]);

        Kajian::create([
            'title' => 'Menjaga Ukhuwah Islamiyah di Tengah Perbedaan Pendapat Fikih',
            'slug' => 'menjaga-ukhuwah-islamiyah-di-tengah-perbedaan-pendapat-fikih',
            'content' => '<p>Perbedaan pendapat dalam persoalan cabang (<em>furu\'iyyah</em>) fikih merupakan khazanah keilmuan Islam yang telah berlangsung sejak generasi salaf. Para imam mazhab saling menghormati ijtihad satu sama lain tanpa memutus tali persaudaraan.</p><p>Kunci merawat ukhuwah adalah membedakan antara perkara prinsipil (<em>ushul</em>) yang disepakati dengan perkara ijtihadi yang memiliki keluasan dalil, serta mengedepankan adab berdiskusi dengan ilmu dan ketawadhuan.</p>',
            'tags' => 'ukhuwah, fiqih, adab, toleransi',
            'thumbnail' => null,
            'status' => 'published',
            'meta_title' => 'Menjaga Ukhuwah Islamiyah di Tengah Perbedaan Fikih',
            'meta_description' => 'Panduan adab menyikapi ikhtilaf fikih agar persaudaraan umat tetap kokoh.',
            'meta_keywords' => 'ukhuwah, ikhtilaf, fiqih, adab',
            'user_id' => 3,
        ]);

        Kajian::create([
            'title' => 'Keutamaan Shalat Berjamaah dan Memakmurkan Masjid di Lingkungan Sekitar',
            'slug' => 'keutamaan-shalat-berjamaah-dan-memakmurkan-masjid-di-lingkungan-sekitar',
            'content' => '<p>Masjid bukan sekadar tempat sujud, melainkan pusat peradaban dan pemersatu hati kaum muslimin. Memakmurkan masjid diawali dengan keikhlasan menjaga shalat lima waktu secara berjamaah.</p><p>Selain meraih pahala berlipat ganda, shalat berjamaah menumbuhkan kepedulian sosial antar-tetangga sehingga kondisi jamaah yang sakit atau membutuhkan bantuan dapat segera diketahui dan dibantu.</p>',
            'tags' => 'ibadah, shalat berjamaah, masjid',
            'thumbnail' => null,
            'status' => 'published',
            'meta_title' => 'Keutamaan Shalat Berjamaah dan Memakmurkan Masjid',
            'meta_description' => 'Renungan tentang peran shalat berjamaah dalam menguatkan kepedulian sosial jamaah.',
            'meta_keywords' => 'shalat berjamaah, masjid, ibadah',
            'user_id' => 2,
        ]);

        Kajian::create([
            'title' => 'Prinsip Kehalalan Harta dan Keberkahan Nafkah Keluarga',
            'slug' => 'prinsip-kehalalan-harta-dan-keberkahan-nafkah-keluarga',
            'content' => '<p>Harta yang halal bukan hanya diukur dari bentuk bendanya, tetapi juga dari cara memperolehnya. Keberkahan rezeki menghadirkan ketenangan batin, kecukupan hidup, dan mudahnya anggota keluarga dalam ketaatan kepada Allah.</p><p>Menjauhi praktik riba, suap, dan kecurangan timbangan adalah pondasi menjaga kehalalan nafkah yang diberikan kepada anak dan keluarga.</p>',
            'tags' => 'ekonomi syariah, rezeki halal, keluarga',
            'thumbnail' => null,
            'status' => 'published',
            'meta_title' => 'Prinsip Kehalalan Harta dan Keberkahan Nafkah',
            'meta_description' => 'Kajian ekonomi syariah mengenai cara memperoleh rezeki halal dan berkah.',
            'meta_keywords' => 'ekonomi syariah, rezeki halal, keluarga sakinah',
            'user_id' => 3,
        ]);

        Kajian::create([
            'title' => 'Mendidik Akhlak Anak di Era Digital Berdasarkan Teladan Rasulullah',
            'slug' => 'mendidik-akhlak-anak-di-era-digital-berdasarkan-teladan-rasulullah',
            'content' => '<p>Tantangan terbesar orang tua masa kini adalah membentengi akhlak anak dari paparan informasi yang tidak tersaring di internet. Keteladanan orang tua di rumah jauh lebih efektif daripada sekadar larangan lisan.</p><p>Rasulullah shallallahu \'alaihi wa sallam mendidik generasi muda dengan kasih sayang, dialog yang jujur, serta menanamkan rasa diawasi oleh Allah Subhanahu wa Ta\'ala (<em>muraqabah</em>) di mana pun berada.</p>',
            'tags' => 'akhlak, pendidikan islam, keluarga',
            'thumbnail' => null,
            'status' => 'published',
            'meta_title' => 'Mendidik Akhlak Anak di Era Digital',
            'meta_description' => 'Panduan tarbiyah islamiyah dalam membina akhlak anak di tengah perkembangan teknologi.',
            'meta_keywords' => 'akhlak, tarbiyah, parenting islami',
            'user_id' => 2,
        ]);

        KajianComment::create([
            'kajian_id' => $kajian1->id,
            'name' => 'Umar Faruq',
            'email' => 'umar.faruq@contoh.id',
            'comment' => 'Jazakumullahu khairan Ustadz, penjelasan tentang pencatatan hutang sangat mengingatkan kita untuk tertib bermuamalah.',
            'status' => 'approved',
        ]);
    }
}
