<?php

namespace Database\Seeders;

use App\Models\ContactUs;
use App\Models\Event;
use App\Models\MuiKecamatan;
use App\Models\OrganisasiOtonom;
use App\Models\Profile;
use App\Models\SettingBanner;
use App\Models\SettingWebsite;
use App\Models\Subscriber;
use App\Models\User;
use App\Models\WelcomeSpeech;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'user']);

        $admin = User::updateOrCreate(
            ['email' => 'admin@muibukittinggi.or.id'],
            [
                'name' => 'Sekretariat MUI Bukittinggi',
                'password' => bcrypt('password'),
                'photo' => 'https://ui-avatars.com/api/?background=015C45&color=fff&size=256&name=Sekretariat+MUI',
                'keanggotaan' => 'pengurus',
                'gender' => 'Laki-laki',
                'place_of_birth' => 'Bukittinggi',
                'birth_date' => '1980-05-12',
                'phone' => '0752-21456',
                'province' => 'Sumatera Barat',
                'city' => 'Kota Bukittinggi',
                'district' => 'Guguk Panjang',
                'village' => 'Aur Tajungkang Tengah Sawah',
                'address' => 'Jl. Jenderal Sudirman No. 45, Kota Bukittinggi',
                'job' => json_encode(['Pengurus', 'Ustadz']),
                'kepakaran' => json_encode(['Fiqih', 'Fatwa']),
                'status' => 1,
            ]
        );
        $admin->syncRoles(['admin']);

        $ustadz1 = User::updateOrCreate(
            ['email' => 'ahmad.fauzi@muibukittinggi.or.id'],
            [
                'name' => 'Ustadz H. Ahmad Fauzi, Lc., M.Ag',
                'password' => bcrypt('password'),
                'photo' => 'https://ui-avatars.com/api/?background=017F5F&color=fff&size=256&name=Ahmad+Fauzi',
                'keanggotaan' => 'pengurus',
                'gender' => 'Laki-laki',
                'place_of_birth' => 'Bukittinggi',
                'birth_date' => '1982-08-17',
                'phone' => '081267001122',
                'province' => 'Sumatera Barat',
                'city' => 'Kota Bukittinggi',
                'district' => 'Mandiangin Koto Selayan',
                'village' => 'Campago Ipuh',
                'address' => 'Jl. Soekarno-Hatta No. 18, Mandiangin Koto Selayan, Bukittinggi',
                'job' => json_encode(['Ustadz', 'Dosen']),
                'kepakaran' => json_encode(['Fiqih', 'Tafsir']),
                'status' => 1,
            ]
        );
        $ustadz1->syncRoles(['user']);

        $ustadz2 = User::updateOrCreate(
            ['email' => 'rahmat.hidayat@muibukittinggi.or.id'],
            [
                'name' => 'Ustadz Dr. Rahmat Hidayat, M.A',
                'password' => bcrypt('password'),
                'photo' => 'https://ui-avatars.com/api/?background=0F766E&color=fff&size=256&name=Rahmat+Hidayat',
                'keanggotaan' => 'anggota',
                'gender' => 'Laki-laki',
                'place_of_birth' => 'Payakumbuh',
                'birth_date' => '1985-03-24',
                'phone' => '081363445566',
                'province' => 'Sumatera Barat',
                'city' => 'Kota Bukittinggi',
                'district' => 'Aur Birugo Tigo Baleh',
                'village' => 'Birugo',
                'address' => 'Jl. Pemuda No. 9, Birugo, Kota Bukittinggi',
                'job' => json_encode(['Ustadz', 'Penulis']),
                'kepakaran' => json_encode(['Hadist', 'Aqidah']),
                'status' => 1,
            ]
        );
        $ustadz2->syncRoles(['user']);

        $ustadz3 = User::updateOrCreate(
            ['email' => 'syamsul.bahri@muibukittinggi.or.id'],
            [
                'name' => 'Ustadz H. Syamsul Bahri, S.Ag., M.Pd',
                'password' => bcrypt('password'),
                'photo' => 'https://ui-avatars.com/api/?background=015C45&color=fff&size=256&name=Syamsul+Bahri',
                'keanggotaan' => 'pengurus',
                'gender' => 'Laki-laki',
                'place_of_birth' => 'Agam',
                'birth_date' => '1978-11-03',
                'phone' => '081266778899',
                'province' => 'Sumatera Barat',
                'city' => 'Kota Bukittinggi',
                'district' => 'Guguk Panjang',
                'village' => 'Benteng Pasar Atas',
                'address' => 'Jl. Ahmad Yani No. 22, Guguk Panjang, Kota Bukittinggi',
                'job' => json_encode(['Ustadz', 'Pengurus']),
                'kepakaran' => json_encode(['Dakwah', 'Tarbiyah']),
                'status' => 1,
            ]
        );
        $ustadz3->syncRoles(['user']);

        $ustadzah1 = User::updateOrCreate(
            ['email' => 'fatimah.azzahra@muibukittinggi.or.id'],
            [
                'name' => 'Ustadzah Hj. Fatimah Az-Zahra, M.Ag',
                'password' => bcrypt('password'),
                'photo' => 'https://ui-avatars.com/api/?background=017F5F&color=fff&size=256&name=Fatimah+Az-Zahra',
                'keanggotaan' => 'anggota',
                'gender' => 'Perempuan',
                'place_of_birth' => 'Bukittinggi',
                'birth_date' => '1987-06-15',
                'phone' => '085274112233',
                'province' => 'Sumatera Barat',
                'city' => 'Kota Bukittinggi',
                'district' => 'Mandiangin Koto Selayan',
                'village' => 'Puhun Pintu Kabun',
                'address' => 'Jl. Panorama Baru No. 14, Mandiangin Koto Selayan, Bukittinggi',
                'job' => json_encode(['Ustadzah', 'Dosen']),
                'kepakaran' => json_encode(['Fiqih Muslimah', 'Keluarga Sakinah']),
                'status' => 1,
            ]
        );
        $ustadzah1->syncRoles(['user']);

        $website = SettingWebsite::first();
        $websiteData = [
            'name' => 'Majelis Ulama Indonesia (MUI) Kota Bukittinggi',
            'logo' => null,
            'favicon' => 'https://mui.or.id/storage/situs/a558a13699d5bb095f26fd83e505d728-backend.png',
            'email' => 'sekretariat@muibukittinggi.or.id',
            'phone' => '(0752) 21456',
            'address' => 'Komplek Masjid Nurul Wathan Gulai Bancah, Jl. By Pass, Kubu Gulai Bancah, Kec. Mandiangin Koto Selayan, Kota Bukittinggi, Sumatera Barat 26113',
            'latitude' => '-0.3051158430561598',
            'longitude' => '100.36946868126212',
            'facebook' => 'https://facebook.com/muibukittinggi',
            'instagram' => 'https://instagram.com/muibukittinggi',
            'twitter' => 'https://twitter.com/muibukittinggi',
            'youtube' => 'https://youtube.com/@muibukittinggi',
            'whatsapp' => 'https://wa.me/6281267001122',
            'telegram' => null,
            'linkedin' => null,
            'about' => 'Majelis Ulama Indonesia (MUI) Kota Bukittinggi merupakan wadah musyawarah para ulama, zuama, dan cendekiawan muslim dalam membimbing, membina, serta mengayomi umat Islam di Kota Bukittinggi.',
            'terms_conditions' => '<ul><li>Pendaftar adalah warga negara Indonesia beragama Islam dan berdomisili atau aktif berdakwah di wilayah Kota Bukittinggi.</li><li>Mengisi identitas diri dengan benar dan dapat dipertanggungjawabkan.</li><li>Bersedia menjaga ukhuwah Islamiyah dan mematuhi pedoman organisasi MUI Kota Bukittinggi.</li></ul>',
        ];
        if ($website) {
            $website->update($websiteData);
        } else {
            SettingWebsite::create($websiteData);
        }

        $banners = [
            [
                'title' => 'Majelis Ulama Indonesia Kota Bukittinggi',
                'subtitle' => 'Mengkhidmati umat, menjaga kemurnian aqidah, dan merawat ukhuwah Islamiyah di Kota Bukittinggi.',
                'image' => 'https://rri-portal-app-assets.obs.ap-southeast-4.myhuaweicloud.com/upload/berita/image/bukittinggi/thumbs/full_1789817736766152_7ce7c5a0a8_berita_bukittinggi.webp',
                'url' => '/profile/sejarah',
                'status' => 1,
            ],
            
            [
                'title' => 'Sinergi Dakwah Masjid dan Pembinaan Umat',
                'subtitle' => 'Memperkokoh falsafah Adat Basandi Syarak, Syarak Basandi Kitabullah bersama masjid dan mushalla se-Kota Bukittinggi.',
                'image' => 'https://www.indonesia.travel/contentassets/737a4a83dd9c4988ba88cf2c45c7c101/jam-gadang.webp',
                'url' => '/kajian',
                'status' => 1,
            ],
        ];
        foreach ($banners as $banner) {
            SettingBanner::updateOrCreate(['title' => $banner['title']], $banner);
        }

        $welcomeData = [
            'name' => 'Prof. Dr. H. Edi Rosman,S.Ag.M.Hum',
            'image' => 'https://uinbukittinggi.ac.id/wp-content/uploads/2026/12/IMG_4722-scaled.webp',
            'content' => '<p>Segala puji bagi Allah Subhanahu wa Ta\'ala yang telah melimpahkan rahmat, taufiq, dan hidayah-Nya kepada kita semua. Shalawat serta salam semoga senantiasa tercurah kepada junjungan alam Nabi Muhammad Shallallahu \'alaihi wa sallam.</p><p>Kehadiran portal resmi Majelis Ulama Indonesia (MUI) Kota Bukittinggi ini merupakan ikhtiar kami dalam mendekatkan layanan keulamaan kepada masyarakat. Melalui media ini, masyarakat dapat mengakses informasi fatwa, kajian keislaman, agenda dakwah, serta direktori para da\'i di Kota Bukittinggi secara cepat dan terpercaya.</p><p>Kami mengajak seluruh elemen umat, pimpinan organisasi Islam, pengurus masjid, serta generasi muda di Kota Bukittinggi untuk terus bersinergi membangun kehidupan beragama yang rukun, berilmu, dan membawa maslahat bagi daerah kita tercinta.</p>',
        ];
        $welcome = WelcomeSpeech::first();
        if ($welcome) {
            $welcome->update($welcomeData);
        } else {
            WelcomeSpeech::create($welcomeData);
        }

        $profiles = [
            [
                'name' => 'Sejarah',
                'slug' => 'sejarah',
                'content' => '<h2>Sejarah Berdirinya MUI Kota Bukittinggi</h2><p>Majelis Ulama Indonesia (MUI) Kota Bukittinggi berdiri sebagai bagian dari komitmen para ulama, tokoh masyarakat, dan cendekiawan muslim di Ranah Minang untuk menghadirkan wadah musyawarah keagamaan yang independen dan mengayomi umat.</p><p>Sejalan dengan falsafah masyarakat Minangkabau <em>Adat Basandi Syarak, Syarak Basandi Kitabullah</em>, MUI Kota Bukittinggi berperan aktif memberikan bimbingan keagamaan, merumuskan fatwa atas persoalan kontemporer, serta menjadi mitra strategis pemerintah daerah dalam membina kehidupan sosial-keagamaan yang harmonis.</p>',
            ],
            [
                'name' => 'Visi & Misi',
                'slug' => 'visi-misi',
                'content' => '<h2>Visi</h2><p>Terwujudnya kehidupan masyarakat Kota Bukittinggi yang beriman, bertakwa, berakhlak mulia, rukun, dan sejahtera dalam bingkai nilai-nilai Islam rahmatan lil \'alamin.</p><h2>Misi</h2><ul><li>Membimbing dan mengayomi umat Islam dalam memahami serta mengamalkan ajaran Islam secara kaffah.</li><li>Memberikan fatwa dan tausiyah atas persoalan keagamaan, sosial, dan kemasyarakatan yang berkembang di Kota Bukittinggi.</li><li>Memperkuat ukhuwah Islamiyah antar-ulama, ormas Islam, pengurus masjid, dan cendekiawan muslim.</li><li>Menjadi mitra konstruktif pemerintah daerah dalam menjaga ketahanan moral, pendidikan, dan ekonomi syariah masyarakat.</li></ul>',
            ],
            [
                'name' => 'Tugas & Fungsi',
                'slug' => 'tugas-fungsi',
                'content' => '<h2>Peran Utama MUI Kota Bukittinggi</h2><ul><li><strong>Pelayan Umat (Khadimul Ummah):</strong> Melayani konsultasi syariah, bimbingan ibadah, serta pembinaan keagamaan masyarakat.</li><li><strong>Pemberi Fatwa (Mufti):</strong> Mengkaji dan menyampaikan pandangan keagamaan yang berlandaskan Al-Qur\'an, Sunnah, Ijma\', dan Qiyas.</li><li><strong>Mitra Pemerintah (Shadiqul Hukumah):</strong> Memberikan nasihat keagamaan dan mendukung program pembangunan akhlak masyarakat di Kota Bukittinggi.</li></ul>',
            ],
            [
                'name' => 'Struktur Organisasi',
                'slug' => 'struktur-organisasi',
                'content' => '<h2>Struktur Kepengurusan MUI Kota Bukittinggi</h2><p>Kepengurusan Majelis Ulama Indonesia Kota Bukittinggi terdiri atas Dewan Pertimbangan, Dewan Pimpinan Harian (Ketua Umum, para Wakil Ketua, Sekretaris Umum, dan Bendahara), serta Komisi-Komisi Bidang dan MUI Kecamatan di seluruh wilayah Kota Bukittinggi.</p>',
            ],
        ];
        foreach ($profiles as $profile) {
            Profile::updateOrCreate(['slug' => $profile['slug']], $profile);
        }

        $ortoms = [
            [
                'name' => 'Komisi Fatwa',
                'slug' => 'komisi-fatwa',
                'content' => '<h2>Komisi Fatwa MUI Kota Bukittinggi</h2><p>Komisi Fatwa bertugas membahas, mengkaji, dan merumuskan jawaban hukum Islam atas berbagai permasalahan ibadah, muamalah, dan sosial kemasyarakatan yang dihadapi umat Islam di Kota Bukittinggi.</p>',
                'meta_title' => 'Komisi Fatwa MUI Kota Bukittinggi',
                'meta_description' => 'Tugas dan fungsi Komisi Fatwa Majelis Ulama Indonesia Kota Bukittinggi.',
                'meta_keywords' => 'komisi fatwa, mui bukittinggi',
            ],
            [
                'name' => 'Komisi Dakwah & Pengembangan Masyarakat',
                'slug' => 'komisi-dakwah-pengembangan-masyarakat',
                'content' => '<h2>Komisi Dakwah &amp; Pengembangan Masyarakat</h2><p>Menyelenggarakan pembinaan para da\'i dan khatib, mengoordinasikan dakwah di masjid dan mushalla, serta memberdayakan masyarakat melalui kegiatan sosial keislaman.</p>',
                'meta_title' => 'Komisi Dakwah MUI Kota Bukittinggi',
                'meta_description' => 'Program dakwah dan pembinaan da\'i MUI Kota Bukittinggi.',
                'meta_keywords' => 'komisi dakwah, dai, mui bukittinggi',
            ],
            [
                'name' => 'Komisi Pendidikan & Kaderisasi',
                'slug' => 'komisi-pendidikan-kaderisasi',
                'content' => '<h2>Komisi Pendidikan &amp; Kaderisasi</h2><p>Mendorong penguatan pendidikan keislaman di sekolah, madrasah, TPA/TPQ, serta mencetak kader ulama muda yang berwawasan luas di Kota Bukittinggi.</p>',
                'meta_title' => 'Komisi Pendidikan MUI Kota Bukittinggi',
                'meta_description' => 'Program pendidikan dan kaderisasi ulama muda MUI Kota Bukittinggi.',
                'meta_keywords' => 'komisi pendidikan, kaderisasi ulama, mui bukittinggi',
            ],
            [
                'name' => 'Komisi Pemberdayaan Ekonomi Umat',
                'slug' => 'komisi-pemberdayaan-ekonomi-umat',
                'content' => '<h2>Komisi Pemberdayaan Ekonomi Umat</h2><p>Mendorong penguatan literasi ekonomi syariah, pendampingan sertifikasi halal UMKM, serta optimalisasi pengelolaan zakat, infak, sedekah, dan wakaf produktif di Kota Bukittinggi.</p>',
                'meta_title' => 'Komisi Ekonomi Umat MUI Kota Bukittinggi',
                'meta_description' => 'Program ekonomi syariah dan halal UMKM MUI Kota Bukittinggi.',
                'meta_keywords' => 'ekonomi syariah, halal umkm, mui bukittinggi',
            ],
        ];
        foreach ($ortoms as $ortom) {
            OrganisasiOtonom::updateOrCreate(['slug' => $ortom['slug']], $ortom);
        }

        $kecamatans = [
            [
                'name' => 'MUI Kec. Guguk Panjang',
                'slug' => 'mui-kec-guguk-panjang',
                'content' => '<h2>MUI Kecamatan Guguk Panjang</h2><p>Melayani pembinaan umat, koordinasi pengurus masjid dan mushalla, serta pelaksanaan kajian keislaman di wilayah Kecamatan Guguk Panjang, Kota Bukittinggi.</p>',
            ],
            [
                'name' => 'MUI Kec. Mandiangin Koto Selayan',
                'slug' => 'mui-kec-mandiangin-koto-selayan',
                'content' => '<h2>MUI Kecamatan Mandiangin Koto Selayan</h2><p>Menggerakkan syiar dakwah, pembinaan majelis taklim, dan sinergi tokoh agama di wilayah Kecamatan Mandiangin Koto Selayan, Kota Bukittinggi.</p>',
            ],
            [
                'name' => 'MUI Kec. Aur Birugo Tigo Baleh',
                'slug' => 'mui-kec-aur-birugo-tigo-baleh',
                'content' => '<h2>MUI Kecamatan Aur Birugo Tigo Baleh</h2><p>Membina kehidupan beragama masyarakat dan mendampingi kegiatan keumatan di wilayah Kecamatan Aur Birugo Tigo Baleh, Kota Bukittinggi.</p>',
            ],
        ];
        foreach ($kecamatans as $kec) {
            MuiKecamatan::updateOrCreate(['slug' => $kec['slug']], $kec);
        }

        $events = [
            [
                'title' => 'Mudzakarah Ulama dan Khatib Se-Kota Bukittinggi',
                'slug' => 'mudzakarah-ulama-dan-khatib-se-kota-bukittinggi',
                'content' => '<p>Forum musyawarah ulama dan para khatib masjid se-Kota Bukittinggi untuk menyamakan langkah materi khutbah yang menyejukkan, edukatif, dan relevan dengan kebutuhan masyarakat.</p>',
                'image' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/0c/Ruang_Ibadah_Utama_Masjid_Raya_Sumatera_Barat.jpg/1280px-Ruang_Ibadah_Utama_Masjid_Raya_Sumatera_Barat.jpg',
                'start' => '2026-12-20 09:00:00',
                'end' => '2026-12-20 12:30:00',
            ],
            [
                'title' => 'Pelatihan Dai Muda dan Literasi Dakwah Digital',
                'slug' => 'pelatihan-dai-muda-dan-literasi-dakwah-digital',
                'content' => '<p>Pembekalan bagi para da\'i muda Kota Bukittinggi dalam menyampaikan dakwah yang santun, berlandaskan sanad keilmuan yang kuat, serta memanfaatkan media digital secara bijak.</p>',
                'image' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/2/23/Masjid_Raya_Bukittinggi-3.jpg/1280px-Masjid_Raya_Bukittinggi-3.jpg',
                'start' => '2026-12-27 08:30:00',
                'end' => '2026-12-27 16:00:00',
            ],
            [
                'title' => 'Seminar Penguatan Ekonomi Syariah dan Sertifikasi Halal UMKM',
                'slug' => 'seminar-penguatan-ekonomi-syariah-dan-sertifikasi-halal-umkm',
                'content' => '<p>Sosialisasi tata cara pengurusan sertifikasi halal bagi pelaku usaha kuliner dan UMKM di Kota Bukittinggi guna meningkatkan daya saing produk halal daerah.</p>',
                'image' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/42/Masjid_Raya_Bukittinggi-4.jpg/1280px-Masjid_Raya_Bukittinggi-4.jpg',
                'start' => '2027-01-10 09:00:00',
                'end' => '2027-01-10 13:00:00',
            ],
            [
                'title' => 'Kajian Tafsir Tematik Bersama Pengurus Masjid',
                'slug' => 'kajian-tafsir-tematik-bersama-pengurus-masjid',
                'content' => '<p>Kajian rutin bulanan membahas tafsir ayat-ayat akhlak dan kepemimpinan umat bersama pengurus masjid se-Kota Bukittinggi.</p>',
                'image' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/b/b5/Quran_page_-_Al-Baqara_Sura_-_Egyptian_National_Library.jpg/1280px-Quran_page_-_Al-Baqara_Sura_-_Egyptian_National_Library.jpg',
                'start' => '2027-01-18 19:30:00',
                'end' => '2027-01-18 21:30:00',
            ],
        ];

        foreach ($events as $ev) {
            Event::updateOrCreate(
                ['slug' => $ev['slug']],
                [
                    'title' => $ev['title'],
                    'content' => $ev['content'],
                    'image' => $ev['image'],
                    'is_active' => 1,
                    'start' => $ev['start'],
                    'end' => $ev['end'],
                    'meta_title' => $ev['title'],
                    'meta_description' => strip_tags($ev['content']),
                    'meta_keywords' => 'agenda, mui bukittinggi, kegiatan',
                    'user_id' => $admin->id,
                ]
            );
        }

        foreach (['jamaah@muibukittinggi.or.id', 'pengurus.masjid@contoh.id', 'dai.muda@contoh.id'] as $subEmail) {
            Subscriber::firstOrCreate(['email' => $subEmail]);
        }

        ContactUs::firstOrCreate(
            ['email' => 'hendra@contoh.id', 'subject' => 'Permohonan Jadwal Khatib Jumat'],
            [
                'name' => 'Hendra Saputra',
                'message' => 'Assalamu\'alaikum. Kami dari pengurus mushalla di Kecamatan Guguk Panjang bermaksud mengajukan permohonan daftar da\'i atau khatib untuk jadwal bulan depan.',
            ]
        );

        $this->call([
            NewsSeeder::class,
            PengumumanSeeder::class,
            KajianSeeder::class,
            AssetSeeder::class,
            GallerySeeder::class,
        ]);
    }
}
