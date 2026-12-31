<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\Article;
use App\Models\Attendance;
use App\Models\AttendanceDetail;
use App\Models\Costume;
use App\Models\Division;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\HeroSlider;
use App\Models\Inbox;
use App\Models\MemberRegistration;
use App\Models\Program;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();
        $coaches = $this->seedCoaches();
        $this->seedHeroSliders();
        $divisions = $this->seedDivisions();
        $this->seedPrograms();
        $this->seedServices();
        $this->seedCostumes();
        $this->seedArticles();
        $this->seedEvents();
        $this->seedSchedules($coaches);
        $this->seedStaff();
        $registrations = $this->seedMemberRegistrations($divisions);
        $this->seedAchievements($coaches, $registrations);
        $this->seedGalleries();
        $this->seedAttendances($divisions, $coaches, $registrations);
        $this->seedInboxes();
    }

    private function seedSettings(): void
    {
        $setting = Setting::first() ?? new Setting;

        $defaults = [
            'site_name' => 'Dewa Motekar',
            'logo' => 'settings/01M0V5WYQZQXA27VC99P5Q1ZWX.jpg',
            'whatsapp_number' => '6281223456789',
            'email' => 'info@dewamotekar.com',
            'address' => 'Jl. Setiabudhi No. 229, Isola, Kec. Sukasari, Kota Bandung, Jawa Barat 40154',
            'branch_locations' => "Studio Utama: Jl. Setiabudhi No. 229, Bandung\nStudio Cabang: Jl. Buah Batu No. 142, Bandung",
            'facebook_url' => 'https://facebook.com/dewamotekar',
            'instagram_url' => 'https://instagram.com/dewamotekar',
            'youtube_url' => 'https://youtube.com/@dewamotekar',
            'organizational_structure' => 'settings/ZAvnzwapqN_org_chart.jpg',
            'motto' => 'Melestarikan kearifan lokal melalui seni dan budaya, serta membangun generasi yang kreatif dan inovatif.',
            'motto_en' => 'Preserving local wisdom through arts and culture while nurturing a creative and innovative generation.',
            'announcement' => 'Pendaftaran Peserta Didik Baru Periode 2027 telah dibuka! Daftarkan diri Anda melalui menu Daftar Member.',
            'announcement_en' => 'New Student Registration for the 2027 intake is now open! Apply directly via the Register page.',
            'footer_description' => 'Sanggar dan wadah pelestarian seni tari, karawitan, serta upacara adat Sunda yang berkarya secara profesional di tingkat lokal, nasional, hingga internasional.',
            'footer_description_en' => 'A Sundanese cultural arts studio dedicated to traditional dance, gamelan music, and ceremonial performances locally and internationally.',
            'about_us' => '<p><strong>Dewa Motekar</strong> adalah sanggar seni dan budaya yang berfokus pada pembinaan generasi muda dalam seni tari tradisional Sunda, karawitan, rampak kendang, serta penyediaan layanan pertunjukan adat profesional.</p><p>Dengan dukungan pelatih berpengalaman dan kurasi kostum autentik, kami hadir menjembatani warisan budaya luhur dengan panggung pertunjukan modern.</p>',
            'about_us_en' => '<p><strong>Dewa Motekar</strong> is a cultural arts studio dedicated to nurturing young talent in traditional Sundanese dance, gamelan music, rampak kendang percussion, and professional ceremonial performances.</p><p>Guided by seasoned mentors and an authentic costume collection, we bridge timeless cultural heritage with contemporary stages.</p>',
            'vision' => 'Menjadi pusat unggulan pelestarian, pendidikan, dan inovasi seni budaya Sunda yang berdaya saing global.',
            'vision_en' => 'To become a leading center for the preservation, education, and innovation of Sundanese arts and culture with global excellence.',
            'mission' => "1. Menyelenggarakan pelatihan seni tari dan musik tradisional yang terstruktur bagi anak, remaja, dan dewasa.\n2. Menghadirkan pertunjukan seni tradisi dan kreasi berkualitas tinggi untuk berbagai acara.\n3. Mengembangkan ekosistem kreatif kostum, tata rias, dan dokumentasi seni Nusantara.",
            'mission_en' => "1. Deliver structured traditional dance and music coaching for children, youth, and adults.\n2. Stage high-caliber traditional and contemporary performances for ceremonies and festivals.\n3. Cultivate a sustainable creative ecosystem for traditional costumes and cultural arts.",
            'history' => '<p>Berawal dari komunitas mahasiswa dan pegiat seni tradisi di Bandung, Dewa Motekar tumbuh menjadi sanggar budaya yang telah melahirkan ratusan penari, pemusik karawitan, serta puluhan karya pentas di berbagai festival nasional dan internasional.</p>',
            'history_en' => '<p>Founded by passionate arts practitioners in Bandung, Dewa Motekar has grown into a premier cultural studio that has trained hundreds of dancers and musicians while staging dozens of acclaimed performances nationwide and abroad.</p>',
        ];

        foreach ($defaults as $key => $value) {
            if (blank($setting->{$key})) {
                $setting->{$key} = $value;
            }
        }

        $setting->save();
    }

    /**
     * @return array<int, User>
     */
    private function seedCoaches(): array
    {
        $coachData = [
            [
                'email' => 'pelatih.tari@dewamotekar.com',
                'name' => 'Teh Rina Kartika',
                'role' => 'pelatih',
                'photo' => 'staff/iBOgQ2vrZP.jpg',
                'portfolio' => '<p>Koreografer tari Jaipong dan tari klasik Sunda dengan pengalaman mengajar lebih dari 10 tahun serta pemenang Festival Tari Nusantara.</p>',
            ],
            [
                'email' => 'pelatih.karawitan@dewamotekar.com',
                'name' => 'Kang Dedi Supriadi',
                'role' => 'pelatih',
                'photo' => 'staff/laMLT8QlaR.jpg',
                'portfolio' => '<p>Penata musik karawitan dan pelatih Rampak Kendang yang aktif mengiringi pementasan upacara adat dan festival budaya internasional.</p>',
            ],
            [
                'email' => 'pelatih.kreasi@dewamotekar.com',
                'name' => 'Teh Sinta Dewi',
                'role' => 'pelatih',
                'photo' => 'staff/N2cARx2geI.jpg',
                'portfolio' => '<p>Pelatih tari kreasi Nusantara dan pembina kelas anak usia dini di Sanggar Dewa Motekar.</p>',
            ],
        ];

        $coaches = [];

        foreach ($coachData as $item) {
            $coaches[] = User::firstOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => Hash::make('PelatihDemo2027!'),
                    'role' => $item['role'],
                    'photo' => $item['photo'],
                    'portfolio' => $item['portfolio'],
                ],
            );
        }

        return $coaches;
    }

    private function seedHeroSliders(): void
    {
        $sliders = [
            [
                'sort_order' => 1,
                'title' => 'Pesona Seni & Budaya Sunda',
                'title_en' => 'The Grace of Sundanese Arts & Culture',
                'subtitle' => 'Wadah pembinaan tari tradisi, karawitan, dan pertunjukan budaya profesional di Kota Bandung.',
                'subtitle_en' => 'A premier studio for traditional dance, gamelan music, and professional cultural performances in Bandung.',
                'image' => 'sliders/wLWKzaV0Yl.jpg',
                'is_active' => true,
            ],
            [
                'sort_order' => 2,
                'title' => 'Harmoni Tradisi & Kreasi Modern',
                'title_en' => 'Harmony of Heritage & Modern Creation',
                'subtitle' => 'Menghadirkan pementasan memukau untuk upacara adat, festival budaya, dan acara kehormatan.',
                'subtitle_en' => 'Delivering unforgettable performances for traditional ceremonies, cultural festivals, and prestigious events.',
                'image' => 'sliders/tH5W0Gk0m7.jpg',
                'is_active' => true,
            ],
            [
                'sort_order' => 3,
                'title' => 'Membina Generasi Cinta Budaya',
                'title_en' => 'Nurturing a Culture-Loving Generation',
                'subtitle' => 'Kelas terstruktur untuk anak, remaja, dan dewasa bersama pelatih seni berpengalaman.',
                'subtitle_en' => 'Structured classes for children, youth, and adults guided by experienced cultural arts mentors.',
                'image' => 'sliders/joF1KMhmIe.jpg',
                'is_active' => true,
            ],
        ];

        foreach ($sliders as $slider) {
            HeroSlider::updateOrCreate(
                ['image' => $slider['image']],
                $slider,
            );
        }
    }

    /**
     * @return array<string, Division>
     */
    private function seedDivisions(): array
    {
        $items = [
            [
                'slug' => 'tari-tradisional-sunda',
                'name' => 'Tari Tradisional Sunda',
                'name_en' => 'Traditional Sundanese Dance',
                'description' => 'Pembinaan gerak dasar hingga tingkat mahir untuk tari Jaipong, Merak, Sulintang, dan tari klasik Sunda.',
                'description_en' => 'Foundational to advanced training in Jaipong, Peacock Dance, Sulintang, and classical Sundanese choreography.',
                'image' => 'galleries/US0RtMImsH.jpg',
            ],
            [
                'slug' => 'tari-kreasi-nusantara',
                'name' => 'Tari Kreasi Nusantara',
                'name_en' => 'Nusantara Contemporary Dance',
                'description' => 'Eksplorasi koreografi modern yang berpijak pada ragam gerak etnik dari seluruh penjuru Nusantara.',
                'description_en' => 'Contemporary choreography rooted in diverse ethnic movement vocabularies from across Indonesia.',
                'image' => 'galleries/xv1vWbXDqd.jpg',
            ],
            [
                'slug' => 'karawitan-gamelan',
                'name' => 'Karawitan & Gamelan',
                'name_en' => 'Karawitan & Gamelan Ensemble',
                'description' => 'Pelatihan musik gamelan degung, salendro, kacapi suling, dan aransemen pengiring pertunjukan tari.',
                'description_en' => 'Hands-on training in degung and salendro gamelan, kacapi suling, and live dance accompaniment.',
                'image' => 'galleries/v6SRbkARB2.jpg',
            ],
            [
                'slug' => 'rampak-kendang',
                'name' => 'Rampak Kendang',
                'name_en' => 'Rampak Kendang Percussion',
                'description' => 'Divisi perkusi tradisional penuh energi yang memadukan kekompakan tabuhan kendang dan gerak dinamis.',
                'description_en' => 'High-energy traditional percussion combining synchronized kendang drumming with dynamic stage movement.',
                'image' => 'galleries/8z9NbgARJT.jpg',
            ],
            [
                'slug' => 'upacara-adat-lengser',
                'name' => 'Upacara Adat & Lengser',
                'name_en' => 'Traditional Ceremonies & Lengser',
                'description' => 'Pelatihan tata prosesi Mapag Panganten, Ki Lengser, payung agung, dan penyambutan tamu kehormatan.',
                'description_en' => 'Training in Mapag Panganten wedding processions, Ki Lengser theater, and VIP ceremonial welcomes.',
                'image' => 'galleries/0I3QKlYKWn.jpg',
            ],
            [
                'slug' => 'seni-vokal-kawih',
                'name' => 'Seni Vokal & Kawih',
                'name_en' => 'Traditional Vocal & Kawih',
                'description' => 'Olah vokal tembang Sunda, kawih, dan sinden untuk melengkapi kualitas musikal setiap pementasan.',
                'description_en' => 'Vocal coaching in Sundanese tembang, kawih, and sinden artistry to elevate every live showcase.',
                'image' => 'galleries/ayMPOEEAKV.jpg',
            ],
        ];

        $divisions = [];

        foreach ($items as $item) {
            $divisions[$item['slug']] = Division::updateOrCreate(
                ['slug' => $item['slug']],
                $item,
            );
        }

        return $divisions;
    }

    private function seedPrograms(): void
    {
        $programs = [
            [
                'slug' => 'program-pelatihan-tari-usia-dini',
                'title' => 'Program Pelatihan Tari Usia Dini',
                'title_en' => 'Early Childhood Dance Program',
                'description' => '<p>Program khusus anak usia 5–10 tahun untuk melatih motorik, kepekaan irama, rasa percaya diri, dan kecintaan pada seni tari Sunda sejak dini melalui metode belajar yang menyenangkan.</p>',
                'description_en' => '<p>Designed for children aged 5–10 to nurture motor coordination, musicality, confidence, and love for Sundanese dance through engaging guided practice.</p>',
                'image' => 'programs/xfgTkBSXmq.jpg',
            ],
            [
                'slug' => 'kelas-karawitan-dewasa',
                'title' => 'Kelas Karawitan Dewasa',
                'title_en' => 'Adult Karawitan & Gamelan Class',
                'description' => '<p>Pembelajaran komprehensif alat musik tradisional Sunda mulai dari saron, bonang, kendang, hingga kacapi suling bagi pemula maupun tingkat lanjut.</p>',
                'description_en' => '<p>Comprehensive Sundanese gamelan training covering saron, bonang, kendang, and kacapi suling for both beginners and experienced musicians.</p>',
                'image' => 'programs/xhB3lgJjJ6.jpg',
            ],
            [
                'slug' => 'persiapan-festival-budaya-nasional',
                'title' => 'Persiapan Festival Budaya Nasional',
                'title_en' => 'National Cultural Festival Intensive',
                'description' => '<p>Program intensif bagi anggota sanggar terpilih yang dipersiapkan mewakili daerah pada ajang kompetisi dan misi budaya tingkat nasional maupun internasional.</p>',
                'description_en' => '<p>An intensive coaching track for selected studio members preparing for national and international cultural competitions and showcases.</p>',
                'image' => 'programs/zFDwH646rq.jpg',
            ],
            [
                'slug' => 'kelas-jaipong-remaja-dan-dewasa',
                'title' => 'Kelas Jaipong Remaja & Dewasa',
                'title_en' => 'Youth & Adult Jaipong Class',
                'description' => '<p>Latihan teknik wiraga, wirama, dan wirasa tari Jaipong secara bertahap dilengkapi evaluasi berkala dan pementasan akhir semester.</p>',
                'description_en' => '<p>Progressive training in Jaipong posture, rhythm, and expression featuring periodic evaluations and end-of-term recitals.</p>',
                'image' => 'galleries/US0RtMImsH.jpg',
            ],
            [
                'slug' => 'workshop-rampak-kendang-kolosal',
                'title' => 'Workshop Rampak Kendang Kolosal',
                'title_en' => 'Colossal Rampak Kendang Workshop',
                'description' => '<p>Lokakarya intensif teknik tabuhan kendang Sunda dan penyelarasan koreografi panggung untuk pertunjukan pembukaan skala besar.</p>',
                'description_en' => '<p>An intensive workshop on Sundanese kendang drumming patterns and synchronized choreography for grand opening performances.</p>',
                'image' => 'galleries/8z9NbgARJT.jpg',
            ],
            [
                'slug' => 'program-ekstrakurikuler-sekolah',
                'title' => 'Program Kemitraan Ekstrakurikuler Sekolah',
                'title_en' => 'School Extracurricular Partnership',
                'description' => '<p>Kerja sama pembinaan seni tradisi langsung ke sekolah SD, SMP, SMA, hingga perguruan tinggi dengan kurikulum terukur dan pelatih bersertifikat.</p>',
                'description_en' => '<p>On-site traditional arts coaching partnerships for schools and universities with a structured syllabus and certified instructors.</p>',
                'image' => 'galleries/xv1vWbXDqd.jpg',
            ],
        ];

        foreach ($programs as $program) {
            Program::updateOrCreate(
                ['slug' => $program['slug']],
                $program,
            );
        }
    }

    private function seedServices(): void
    {
        $services = [
            [
                'slug' => 'upacara-adat-mapag-panganten',
                'name' => 'Paket Upacara Adat Mapag Panganten',
                'name_en' => 'Mapag Panganten Traditional Ceremony Package',
                'description' => '<p>Prosesi penyambutan pengantin adat Sunda lengkap dengan Ki Lengser, penari Merak/Baksa, pemegang payung agung, serta iringan gamelan live yang khidmat dan berkesan.</p>',
                'description_en' => '<p>Complete Sundanese wedding procession featuring Ki Lengser, ceremonial dancers, royal umbrella bearers, and live gamelan accompaniment.</p>',
                'price' => 8500000,
                'image' => 'events/p9oduNM08B.jpg',
                'is_available' => true,
            ],
            [
                'slug' => 'bintang-tamu-tari-kolosal',
                'name' => 'Penampilan Bintang Tamu Tari Kolosal',
                'name_en' => 'Colossal Dance Guest Performance',
                'description' => '<p>Pertunjukan tari tradisional dan kreasi Nusantara berskala besar (8–20 penari) untuk gala dinner, peresmian gedung, festival daerah, dan acara kenegaraan.</p>',
                'description_en' => '<p>Large-scale traditional and Nusantara dance production (8–20 dancers) tailored for gala dinners, inaugurations, and flagship festivals.</p>',
                'price' => 12500000,
                'image' => 'events/4IHVVz21Bo.jpg',
                'is_available' => true,
            ],
            [
                'slug' => 'rampak-kendang-pembukaan',
                'name' => 'Rampak Kendang Pembukaan Acara',
                'name_en' => 'Grand Opening Rampak Kendang',
                'description' => '<p>Atraksi perkusi tradisional penuh semangat untuk membuka seminar nasional, konferensi, peluncuran produk, dan perayaan perusahaan.</p>',
                'description_en' => '<p>Energetic traditional percussion performance ideal for opening national conferences, product launches, and corporate celebrations.</p>',
                'price' => 6500000,
                'image' => 'events/lY28JTRwHK.jpg',
                'is_available' => true,
            ],
            [
                'slug' => 'kacapi-suling-gamelan-live',
                'name' => 'Kacapi Suling & Gamelan Live',
                'name_en' => 'Live Kacapi Suling & Gamelan',
                'description' => '<p>Alunan musik tradisional Sunda yang menenangkan untuk jamuan tamu VIP, resepsi pernikahan, pameran seni, dan acara korporasi.</p>',
                'description_en' => '<p>Refined live Sundanese instrumental music perfect for VIP receptions, wedding banquets, art exhibitions, and corporate gatherings.</p>',
                'price' => 4500000,
                'image' => 'galleries/v6SRbkARB2.jpg',
                'is_available' => true,
            ],
            [
                'slug' => 'koreografi-dan-pengarah-artistik',
                'name' => 'Jasa Koreografi & Pengarah Artistik',
                'name_en' => 'Choreography & Artistic Direction',
                'description' => '<p>Perancangan konsep pementasan, koreografi khusus instansi/kampus, hingga penataan musik dan kostum untuk lomba maupun pagelaran mandiri.</p>',
                'description_en' => '<p>Bespoke stage direction, choreography design, musical arrangement, and costume styling for institutional showcases and competitions.</p>',
                'price' => 5000000,
                'image' => 'galleries/0I3QKlYKWn.jpg',
                'is_available' => true,
            ],
            [
                'slug' => 'pelatihan-privat-dan-instansi',
                'name' => 'Pelatihan Seni Privat & Instansi',
                'name_en' => 'Private & Institutional Arts Coaching',
                'description' => '<p>Paket latihan fleksibel di studio maupun lokasi klien untuk tim perusahaan, komunitas diaspora, dan persiapan pertunjukan khusus.</p>',
                'description_en' => '<p>Flexible in-studio or on-site arts training tailored for corporate teams, communities, and special performance preparations.</p>',
                'price' => 2500000,
                'image' => 'programs/xfgTkBSXmq.jpg',
                'is_available' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service,
            );
        }
    }

    private function seedCostumes(): void
    {
        $costumes = [
            [
                'slug' => 'kostum-tari-merak-eksklusif',
                'name' => 'Kostum Tari Merak Eksklusif',
                'name_en' => 'Exclusive Peacock Dance Costume',
                'description' => '<p>Set lengkap kostum Tari Merak lengkap dengan sayap payet berkilau, mahkota siger merak, apok, dan sampur sutra.</p>',
                'description_en' => '<p>Complete Peacock Dance attire featuring sequined wings, ornate headpiece, embroidered bodice, and silk shawl.</p>',
                'price' => 250000,
                'size' => 'S / M / L',
                'stock' => 12,
                'image' => 'costumes/mKqoKMeNNY.jpg',
                'is_available' => true,
            ],
            [
                'slug' => 'kebaya-jaipong-maroon-emas',
                'name' => 'Kebaya Jaipong Maroon Emas',
                'name_en' => 'Crimson & Gold Jaipong Kebaya',
                'description' => '<p>Kebaya Jaipong beludru merah marun berhias bordir benang emas, lengkap dengan sinjang batik dan selendang.</p>',
                'description_en' => '<p>Velvet crimson Jaipong kebaya accented with gold embroidery, paired with batik wrap skirt and dance shawl.</p>',
                'price' => 185000,
                'size' => 'All Size',
                'stock' => 15,
                'image' => 'costumes/01M0W22T7S4THEHGRBY5AYTSVV.jpeg',
                'is_available' => true,
            ],
            [
                'slug' => 'busana-ki-lengser-klasik',
                'name' => 'Busana Ki Lengser Klasik',
                'name_en' => 'Classic Ki Lengser Costume',
                'description' => '<p>Set busana adat Ki Lengser lengkap dengan iket Sunda, baju kampret, celana pangsi, sarung batik, dan properti tongkat.</p>',
                'description_en' => '<p>Authentic Ki Lengser ceremonial outfit with Sundanese iket headband, kampret tunic, pangsi trousers, and cane prop.</p>',
                'price' => 200000,
                'size' => 'L / XL',
                'stock' => 6,
                'image' => 'costumes/k3oGHKuIQ1.jpg',
                'is_available' => true,
            ],
            [
                'slug' => 'beskap-adat-sunda-pria',
                'name' => 'Beskap Adat Sunda Pria',
                'name_en' => 'Sundanese Men Ceremonial Beskap',
                'description' => '<p>Beskap hitam elegan dengan kancing emas, bendo Sunda, dan kain batik lereng cocok untuk pengiring adat maupun wisuda.</p>',
                'description_en' => '<p>Tailored black Sundanese beskap with gold buttons, traditional bendo headwear, and batik wrap.</p>',
                'price' => 175000,
                'size' => 'M / L / XL',
                'stock' => 10,
                'image' => 'costumes/YxOF4UGDFf.jpg',
                'is_available' => true,
            ],
            [
                'slug' => 'kostum-rampak-kendang-prabu',
                'name' => 'Kostum Rampak Kendang Prabu',
                'name_en' => 'Prabu Rampak Kendang Attire',
                'description' => '<p>Kostum panggung gagah bernuansa merah-emas dengan rompi bordir dan iket kepala untuk penampilan grup perkusi.</p>',
                'description_en' => '<p>Bold crimson-and-gold embroidered vest and traditional headwear designed for percussion ensembles.</p>',
                'price' => 160000,
                'size' => 'M / L / XL',
                'stock' => 16,
                'image' => 'costumes/swgBiZjuQ3.jpg',
                'is_available' => true,
            ],
            [
                'slug' => 'kostum-tari-kreasi-nusantara-emas',
                'name' => 'Kostum Tari Kreasi Nusantara Emas',
                'name_en' => 'Golden Nusantara Fusion Costume',
                'description' => '<p>Kostum tari kreasi kontemporer dengan aksen songket dan mahkota modern untuk pementasan festival dan gala.</p>',
                'description_en' => '<p>Contemporary Nusantara dance costume accented with songket weave and a sculpted crown for festivals and galas.</p>',
                'price' => 275000,
                'size' => 'S / M / L',
                'stock' => 8,
                'image' => 'costumes/mKqoKMeNNY.jpg',
                'is_available' => true,
            ],
            [
                'slug' => 'busana-penari-anak-cilik',
                'name' => 'Busana Penari Tradisional Anak',
                'name_en' => 'Children Traditional Dance Set',
                'description' => '<p>Kostum tari Sunda ringan dan nyaman khusus anak usia 5–11 tahun dengan pilihan warna cerah dan aksesoris kepala.</p>',
                'description_en' => '<p>Lightweight, comfortable Sundanese dance attire tailored for children aged 5–11 with matching hair ornaments.</p>',
                'price' => 125000,
                'size' => 'Anak (5–11 Th)',
                'stock' => 14,
                'image' => 'costumes/YxOF4UGDFf.jpg',
                'is_available' => true,
            ],
            [
                'slug' => 'busana-pengantin-siger-sunda',
                'name' => 'Set Busana Pengantin Siger Sunda',
                'name_en' => 'Sundanese Siger Bridal Set',
                'description' => '<p>Koleksi terbatas kebaya pengantin adat Sunda premium lengkap dengan siger, melati, dan beskap pasangan.</p>',
                'description_en' => '<p>Limited-edition Sundanese bridal kebaya complete with siger crown and matching groom beskap.</p>',
                'price' => 850000,
                'size' => 'All Size',
                'stock' => 0,
                'image' => 'costumes/01M0W22T7S4THEHGRBY5AYTSVV.jpeg',
                'is_available' => false,
            ],
        ];

        foreach ($costumes as $costume) {
            Costume::updateOrCreate(
                ['slug' => $costume['slug']],
                $costume,
            );
        }
    }

    private function seedArticles(): void
    {
        $articles = [
            [
                'slug' => 'dewa-motekar-raih-penghargaan-festival-seni-nusantara',
                'title' => 'Dewa Motekar Raih Penghargaan Penyaji Terbaik di Festival Seni Nusantara',
                'title_en' => 'Dewa Motekar Wins Best Ensemble at the Nusantara Arts Festival',
                'content' => '<p>Tim penari dan pemusik karawitan Dewa Motekar berhasil memukau dewan juri dalam ajang Festival Seni Nusantara dengan membawakan garapan kolosal bertajuk <em>Harmoni Priangan</em>.</p><p>Karya ini memadukan dinamika Jaipong klasik, ritme Rampak Kendang, serta tata kostum merah marun beraksen emas yang menjadi ciri khas sanggar.</p>',
                'content_en' => '<p>Dewa Motekar dancers and gamelan musicians captivated the jury at the Nusantara Arts Festival with their grand showcase titled <em>Harmony of Priangan</em>.</p><p>The piece blended classical Jaipong dynamics, Rampak Kendang percussion, and signature crimson-and-gold stage attire.</p>',
                'thumbnail' => 'articles/4D8OQjBPZV.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'slug' => 'pembukaan-kelas-baru-periode-2027',
                'title' => 'Pendaftaran Kelas Tari & Karawitan Periode 2027 Resmi Dibuka',
                'title_en' => '2027 Dance & Karawitan Intake Registration Officially Opens',
                'content' => '<p>Sanggar Seni & Budaya Dewa Motekar kembali membuka pendaftaran peserta didik baru untuk kategori usia dini, remaja, hingga dewasa.</p><p>Calon peserta dapat memilih enam divisi seni utama dengan jadwal latihan fleksibel pada hari kerja maupun akhir pekan.</p>',
                'content_en' => '<p>Dewa Motekar Cultural Arts Studio is now welcoming new students across early childhood, youth, and adult programs.</p><p>Applicants can choose from six specialized divisions with flexible weekday and weekend training schedules.</p>',
                'thumbnail' => 'articles/GJpzBGk14c.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(8),
            ],
            [
                'slug' => 'kolaborasi-musik-karawitan-dan-orkestra-modern',
                'title' => 'Kolaborasi Karawitan Sunda & Orkestra Modern di Gedung Kesenian Bandung',
                'title_en' => 'Sundanese Karawitan & Modern Orchestra Collaboration in Bandung',
                'content' => '<p>Lebih dari 400 penonton memadati gedung pertunjukan untuk menyaksikan kolaborasi lintas genre antara gamelan Sunda Dewa Motekar dan ansambel gesek modern.</p><p>Inisiatif ini menjadi bukti bahwa musik tradisi mampu tampil relevan dan memikat generasi muda.</p>',
                'content_en' => '<p>Over 400 attendees filled the auditorium for a cross-genre collaboration uniting Dewa Motekar gamelan musicians with a contemporary string ensemble.</p><p>The showcase demonstrated how traditional music continues to resonate deeply with modern audiences.</p>',
                'thumbnail' => 'articles/k2wgInagta.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(15),
            ],
            [
                'slug' => 'workshop-tata-rias-dan-busana-tradisional',
                'title' => 'Workshop Tata Rias Panggung & Busana Tari Tradisional Bersama Maestro',
                'title_en' => 'Stage Makeup & Traditional Dance Costume Workshop with Masters',
                'content' => '<p>Sebagai bagian dari pembinaan menyeluruh, anggota Dewa Motekar mengikuti pelatihan tata rias panggung dan pemakaian kostum adat yang autentik.</p><p>Peserta mempelajari filosofi di balik setiap ornamen siger, kain batik, dan paduan warna pementasan.</p>',
                'content_en' => '<p>As part of holistic arts education, Dewa Motekar members participated in a workshop on authentic stage makeup and ceremonial attire.</p><p>Participants explored the symbolism behind traditional crowns, batik motifs, and stage color palettes.</p>',
                'thumbnail' => 'articles/yxRVkHooBR.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(22),
            ],
            [
                'slug' => 'misi-budaya-pelajar-ke-singapura-dan-malaysia',
                'title' => 'Delegasi Muda Dewa Motekar Tampil Memukau dalam Misi Budaya Serumpun',
                'title_en' => 'Dewa Motekar Youth Delegation Shines in Regional Cultural Mission',
                'content' => '<p>Sebanyak 14 penari dan pemusik muda Dewa Motekar mendapat sambutan hangat dalam rangkaian pertunjukan diplomasi budaya serumpun.</p>',
                'content_en' => '<p>Fourteen young dancers and musicians from Dewa Motekar received standing ovations during a regional cultural diplomacy showcase.</p>',
                'thumbnail' => 'articles/4D8OQjBPZV.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(31),
            ],
            [
                'slug' => 'draft-persiapan-pagelaran-akbar-tengah-tahun',
                'title' => 'Rencana Pagelaran Akbar Tengah Tahun Dewa Motekar (Draft)',
                'title_en' => 'Dewa Motekar Mid-Year Grand Showcase Plan (Draft)',
                'content' => '<p>Catatan internal persiapan konsep panggung, jadwal gladi resik, dan pembagian divisi untuk Pagelaran Akbar Tengah Tahun.</p>',
                'content_en' => '<p>Internal draft notes covering stage concepts, dress rehearsals, and division assignments for the upcoming Mid-Year Grand Showcase.</p>',
                'thumbnail' => 'articles/GJpzBGk14c.jpg',
                'is_published' => false,
                'published_at' => null,
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(
                ['slug' => $article['slug']],
                $article,
            );
        }
    }

    private function seedEvents(): void
    {
        $events = [
            [
                'slug' => 'pagelaran-harmoni-priangan-2027',
                'name' => 'Pagelaran Seni "Harmoni Priangan"',
                'name_en' => '"Harmony of Priangan" Cultural Showcase',
                'event_date' => now()->addDays(14)->toDateString(),
                'event_time' => '19:00:00',
                'location' => 'Gedung Kesenian Rumentang Siang, Bandung',
                'location_en' => 'Rumentang Siang Arts Hall, Bandung',
                'description' => '<p>Pementasan kolosal tari Sunda, karawitan, dan rampak kendang oleh seluruh divisi Dewa Motekar.</p>',
                'description_en' => '<p>A grand showcase of Sundanese dance, karawitan, and rampak kendang performed by all Dewa Motekar divisions.</p>',
                'poster' => 'events/p9oduNM08B.jpg',
            ],
            [
                'slug' => 'festival-jaipong-jawa-barat-2027',
                'name' => 'Festival Jaipong & Kreasi Jawa Barat',
                'name_en' => 'West Java Jaipong & Creative Dance Festival',
                'event_date' => now()->addDays(32)->toDateString(),
                'event_time' => '09:00:00',
                'location' => 'Taman Budaya Jawa Barat (Dago Tea House)',
                'location_en' => 'West Java Cultural Park (Dago Tea House)',
                'description' => '<p>Keikutsertaan tim kategori anak dan remaja Dewa Motekar dalam kompetisi tari tingkat provinsi.</p>',
                'description_en' => '<p>Participation of Dewa Motekar youth and junior ensembles in the provincial traditional dance festival.</p>',
                'poster' => 'events/4IHVVz21Bo.jpg',
            ],
            [
                'slug' => 'open-house-dan-latihan-bersama-2027',
                'name' => 'Open House & Latihan Terbuka Sanggar',
                'name_en' => 'Studio Open House & Trial Session',
                'event_date' => now()->addDays(48)->toDateString(),
                'event_time' => '10:00:00',
                'location' => 'Studio Utama Dewa Motekar, Setiabudhi',
                'location_en' => 'Dewa Motekar Main Studio, Setiabudhi',
                'description' => '<p>Kesempatan bagi calon anggota dan orang tua untuk melihat proses latihan langsung serta mencoba kelas tari dan gamelan gratis.</p>',
                'description_en' => '<p>An open invitation for prospective members and families to observe rehearsals and join free trial classes.</p>',
                'poster' => 'events/lY28JTRwHK.jpg',
            ],
            [
                'slug' => 'pementasan-upacara-adat-gala-bandung',
                'name' => 'Pementasan Upacara Adat Gala Budaya Bandung',
                'name_en' => 'Bandung Cultural Gala Ceremonial Performance',
                'event_date' => now()->addDays(67)->toDateString(),
                'event_time' => '18:30:00',
                'location' => 'Trans Luxury Hotel Convention Hall, Bandung',
                'location_en' => 'Trans Luxury Hotel Convention Hall, Bandung',
                'description' => '<p>Penampilan penyambutan tamu kehormatan dengan prosesi Lengser, Tari Merak, dan gamelan live.</p>',
                'description_en' => '<p>VIP ceremonial welcome featuring Ki Lengser, Peacock Dance, and live gamelan ensemble.</p>',
                'poster' => 'events/p9oduNM08B.jpg',
            ],
            [
                'slug' => 'evaluasi-semester-dan-pentas-siswa',
                'name' => 'Ujian Kenaikan Tingkat & Pentas Siswa',
                'name_en' => 'Semester Evaluation & Student Recital',
                'event_date' => now()->addDays(92)->toDateString(),
                'event_time' => '13:00:00',
                'location' => 'Auditorium Seni Bandung',
                'location_en' => 'Bandung Arts Auditorium',
                'description' => '<p>Evaluasi capaian teknik seluruh siswa sanggar sekaligus pemberian sertifikat kelulusan tingkat.</p>',
                'description_en' => '<p>Technical milestone evaluation and certificate showcase for all enrolled studio students.</p>',
                'poster' => 'events/4IHVVz21Bo.jpg',
            ],
        ];

        foreach ($events as $event) {
            Event::updateOrCreate(
                ['slug' => $event['slug']],
                $event,
            );
        }
    }

    /**
     * @param  array<int, User>  $coaches
     */
    private function seedSchedules(array $coaches): void
    {
        $schedules = [
            [
                'day' => 'Senin',
                'start_time' => '16:00:00',
                'end_time' => '18:00:00',
                'activity' => 'Tari Tradisional Sunda (Dasar)',
                'activity_en' => 'Traditional Sundanese Dance (Beginner)',
                'location' => 'Studio Utama A',
                'location_en' => 'Main Studio A',
                'user_id' => $coaches[0]->id,
                'is_active' => true,
            ],
            [
                'day' => 'Selasa',
                'start_time' => '16:30:00',
                'end_time' => '18:30:00',
                'activity' => 'Karawitan & Gamelan Degung',
                'activity_en' => 'Karawitan & Degung Gamelan',
                'location' => 'Pendopo Karawitan',
                'location_en' => 'Karawitan Pavilion',
                'user_id' => $coaches[1]->id,
                'is_active' => true,
            ],
            [
                'day' => 'Rabu',
                'start_time' => '16:00:00',
                'end_time' => '18:00:00',
                'activity' => 'Tari Kreasi Nusantara (Remaja)',
                'activity_en' => 'Nusantara Contemporary Dance (Youth)',
                'location' => 'Studio Utama B',
                'location_en' => 'Main Studio B',
                'user_id' => $coaches[2]->id,
                'is_active' => true,
            ],
            [
                'day' => 'Kamis',
                'start_time' => '19:00:00',
                'end_time' => '21:00:00',
                'activity' => 'Rampak Kendang & Perkusi',
                'activity_en' => 'Rampak Kendang & Percussion',
                'location' => 'Pendopo Karawitan',
                'location_en' => 'Karawitan Pavilion',
                'user_id' => $coaches[1]->id,
                'is_active' => true,
            ],
            [
                'day' => 'Jumat',
                'start_time' => '16:00:00',
                'end_time' => '18:00:00',
                'activity' => 'Seni Vokal, Kawih & Upacara Adat',
                'activity_en' => 'Traditional Vocal, Kawih & Ceremony',
                'location' => 'Ruang Audio & Vokal',
                'location_en' => 'Vocal & Audio Room',
                'user_id' => $coaches[0]->id,
                'is_active' => true,
            ],
            [
                'day' => 'Sabtu',
                'start_time' => '14:00:00',
                'end_time' => '16:30:00',
                'activity' => 'Kelas Jaipong Remaja & Dewasa',
                'activity_en' => 'Youth & Adult Jaipong Class',
                'location' => 'Studio Utama A',
                'location_en' => 'Main Studio A',
                'user_id' => $coaches[0]->id,
                'is_active' => true,
            ],
            [
                'day' => 'Minggu',
                'start_time' => '09:00:00',
                'end_time' => '11:30:00',
                'activity' => 'Kelas Tari Anak Usia Dini',
                'activity_en' => 'Early Childhood Dance Class',
                'location' => 'Studio Utama A & B',
                'location_en' => 'Main Studio A & B',
                'user_id' => $coaches[2]->id,
                'is_active' => true,
            ],
        ];

        foreach ($schedules as $schedule) {
            Schedule::updateOrCreate(
                [
                    'day' => $schedule['day'],
                    'activity' => $schedule['activity'],
                ],
                $schedule,
            );
        }
    }

    private function seedStaff(): void
    {
        $staffMembers = [
            // Sanggar (4)
            ['name' => 'Teh Rina Kartika', 'position' => 'Pelatih Utama Tari Sunda', 'position_en' => 'Lead Sundanese Dance Instructor', 'category' => 'sanggar', 'photo' => 'staff/iBOgQ2vrZP.jpg'],
            ['name' => 'Kang Dedi Supriadi', 'position' => 'Pelatih Karawitan & Kendang', 'position_en' => 'Karawitan & Percussion Coach', 'category' => 'sanggar', 'photo' => 'staff/laMLT8QlaR.jpg'],
            ['name' => 'Teh Sinta Dewi', 'position' => 'Pelatih Tari Kreasi & Anak', 'position_en' => 'Youth & Creative Dance Coach', 'category' => 'sanggar', 'photo' => 'staff/N2cARx2geI.jpg'],
            ['name' => 'Kang Asep Nugraha', 'position' => 'Penata Tari & Ki Lengser', 'position_en' => 'Choreographer & Ceremonial Lead', 'category' => 'sanggar', 'photo' => 'staff/R3F4Ks97lv.jpg'],

            // Manajemen (4)
            ['name' => 'H. Yadi Mulyadi', 'position' => 'Pimpinan Yayasan Dewa Motekar', 'position_en' => 'Foundation Director', 'category' => 'manajemen', 'photo' => 'staff/5B7NajycpU.jpg'],
            ['name' => 'Ibu Ratna Komala', 'position' => 'Manajer Operasional & Acara', 'position_en' => 'Operations & Events Manager', 'category' => 'manajemen', 'photo' => 'staff/ktdRT2xHRL.jpg'],
            ['name' => 'Nizar Suryadi', 'position' => 'Kepala Pengembangan & Digital', 'position_en' => 'Head of Development & Digital', 'category' => 'manajemen', 'photo' => 'staff/hooGAeqO66.jpg'],
            ['name' => 'Teh Melati Kusuma', 'position' => 'Bendahara & Administrasi', 'position_en' => 'Finance & Administration Lead', 'category' => 'manajemen', 'photo' => 'staff/jTWEtae4oS.jpg'],

            // Karyawan (4)
            ['name' => 'Kang Ridwan Hakim', 'position' => 'Penanggung Jawab Kostum', 'position_en' => 'Wardrobe & Costume Curator', 'category' => 'karyawan', 'photo' => 'staff/VDt99VXuBX.jpg'],
            ['name' => 'Teh Fitriani Rahayu', 'position' => 'Penata Rias & Busana', 'position_en' => 'Stage Makeup & Styling Artist', 'category' => 'karyawan', 'photo' => 'staff/YHnmzV7rbf.jpg'],
            ['name' => 'Kang Galih Pratama', 'position' => 'Dokumentasi Foto & Video', 'position_en' => 'Photo & Video Documentation', 'category' => 'karyawan', 'photo' => 'staff/ReV0xYQUA9.jpg'],
            ['name' => 'Kang Hendra Wijaya', 'position' => 'Logistik & Tata Panggung', 'position_en' => 'Stage & Logistics Coordinator', 'category' => 'karyawan', 'photo' => 'staff/laMLT8QlaR.jpg'],
        ];

        foreach ($staffMembers as $member) {
            Staff::updateOrCreate(
                ['name' => $member['name']],
                $member,
            );
        }
    }

    /**
     * @param  array<string, Division>  $divisions
     * @return array<int, MemberRegistration>
     */
    private function seedMemberRegistrations(array $divisions): array
    {
        $applicants = [
            ['name' => 'Alya Putri Ramadhani', 'email' => 'alya.putri@example.com', 'phone' => '081221100101', 'division' => 'tari-tradisional-sunda', 'class_name' => 'Kelas Jaipong Remaja', 'birth_place' => 'Bandung', 'birth_date' => '2010-05-14', 'address' => 'Jl. Cihampelas No. 45, Bandung', 'reason' => 'Ingin memperdalam teknik tari Jaipong dan tampil di festival.', 'status' => 'Menunggu'],
            ['name' => 'Nadia Azzahra', 'email' => 'nadia.azzahra@example.com', 'phone' => '081221100102', 'division' => 'tari-kreasi-nusantara', 'class_name' => 'Kelas Tari Kreasi', 'birth_place' => 'Cimahi', 'birth_date' => '2009-09-21', 'address' => 'Jl. Amir Machmud No. 112, Cimahi', 'reason' => 'Sangat tertarik pada kolaborasi tari tradisi dan modern.', 'status' => 'Menunggu'],
            ['name' => 'Raka Pratama Putra', 'email' => 'raka.pratama@example.com', 'phone' => '081221100103', 'division' => 'rampak-kendang', 'class_name' => 'Kelas Rampak Kendang', 'birth_place' => 'Sumedang', 'birth_date' => '2007-02-11', 'address' => 'Jl. Dipatiukur No. 88, Bandung', 'reason' => 'Ingin bergabung di tim perkusi Rampak Kendang Dewa Motekar.', 'status' => 'Menunggu'],
            ['name' => 'Keisha Salsabila', 'email' => 'keisha.salsa@example.com', 'phone' => '081221100104', 'division' => 'seni-vokal-kawih', 'class_name' => 'Kelas Kawih & Vokal', 'birth_place' => 'Garut', 'birth_date' => '2011-08-03', 'address' => 'Jl. Buah Batu No. 76, Bandung', 'reason' => 'Ingin belajar kawih Sunda dan tampil bersama tim karawitan.', 'status' => 'Menunggu'],
            ['name' => 'Siti Nurhaliza Sundari', 'email' => 'siti.sundari@example.com', 'phone' => '081221100105', 'division' => 'tari-tradisional-sunda', 'class_name' => 'Kelas Tari Tradisional', 'birth_place' => 'Bandung', 'birth_date' => '2008-03-19', 'address' => 'Jl. Dago Pojok No. 19, Bandung', 'reason' => 'Melanjutkan latihan tari Sunda untuk persiapan kompetisi.', 'status' => 'Diterima'],
            ['name' => 'Bagas Mahendra', 'email' => 'bagas.mahendra@example.com', 'phone' => '081221100106', 'division' => 'karawitan-gamelan', 'class_name' => 'Kelas Karawitan Dewasa', 'birth_place' => 'Tasikmalaya', 'birth_date' => '2003-11-28', 'address' => 'Jl. Antapani Lama No. 33, Bandung', 'reason' => 'Ingin menguasai gamelan degung dan salendro secara serius.', 'status' => 'Diterima'],
            ['name' => 'Zahra Oktaviani', 'email' => 'zahra.okta@example.com', 'phone' => '081221100107', 'division' => 'tari-tradisional-sunda', 'class_name' => 'Kelas Tari Anak', 'birth_place' => 'Bandung', 'birth_date' => '2016-10-08', 'address' => 'Jl. Gegerkalong Girang No. 12, Bandung', 'reason' => 'Mengisi akhir pekan dengan kegiatan seni budaya positif.', 'status' => 'Diterima'],
            ['name' => 'Fajar Nugroho', 'email' => 'fajar.nugroho@example.com', 'phone' => '081221100108', 'division' => 'upacara-adat-lengser', 'class_name' => 'Kelas Upacara Adat', 'birth_place' => 'Subang', 'birth_date' => '2004-07-16', 'address' => 'Jl. Sarijadi Raya No. 64, Bandung', 'reason' => 'Tertarik mempelajari seni peran Ki Lengser dan prosesi adat.', 'status' => 'Diterima'],
            ['name' => 'Kirana Larasati', 'email' => 'kirana.laras@example.com', 'phone' => '081221100109', 'division' => 'tari-kreasi-nusantara', 'class_name' => 'Kelas Tari Kreasi', 'birth_place' => 'Bandung', 'birth_date' => '2006-04-25', 'address' => 'Jl. Setiabudhi No. 150, Bandung', 'reason' => 'Ingin mengasah teknik panggung dan koreografi Nusantara.', 'status' => 'Diterima'],
            ['name' => 'Dimas Saputra', 'email' => 'dimas.saputra@example.com', 'phone' => '081221100110', 'division' => 'rampak-kendang', 'class_name' => 'Kelas Rampak Kendang', 'birth_place' => 'Majalengka', 'birth_date' => '2005-12-02', 'address' => 'Jl. Cicaheum No. 21, Bandung', 'reason' => 'Menyalurkan hobi bermain kendang sejak di sekolah.', 'status' => 'Diterima'],
            ['name' => 'Intan Permatasari', 'email' => 'intan.permata@example.com', 'phone' => '081221100111', 'division' => 'karawitan-gamelan', 'class_name' => 'Kelas Kacapi Suling', 'birth_place' => 'Cianjur', 'birth_date' => '2006-01-30', 'address' => 'Jl. Pasteur No. 92, Bandung', 'reason' => 'Ingin belajar kacapi suling khas Sunda.', 'status' => 'Diterima'],
            ['name' => 'Rizky Ramadhan', 'email' => 'rizky.ramadhan@example.com', 'phone' => '081221100112', 'division' => 'upacara-adat-lengser', 'class_name' => 'Kelas Upacara Adat', 'birth_place' => 'Bandung', 'birth_date' => '2008-06-17', 'address' => 'Jl. Soekarno Hatta No. 410, Bandung', 'reason' => 'Belum bisa hadir di jadwal rutin saat ini.', 'status' => 'Ditolak'],
        ];

        $records = [];

        foreach ($applicants as $index => $item) {
            $records[] = MemberRegistration::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'phone' => $item['phone'],
                    'address' => $item['address'],
                    'division_id' => $divisions[$item['division']]->id,
                    'class_name' => $item['class_name'],
                    'birth_place' => $item['birth_place'],
                    'birth_date' => $item['birth_date'],
                    'reason' => $item['reason'],
                    'status' => $item['status'],
                    'photo' => 'members/01M0V8J1E0Q4Z111JKGXR8C13R.jpg',
                    'payment_proof' => 'members/01M0V8J1E0Q4Z111JKGXR8C13R.jpg',
                    'created_at' => now()->subDays(12 - $index),
                ],
            );
        }

        return $records;
    }

    /**
     * @param  array<int, User>  $coaches
     * @param  array<int, MemberRegistration>  $registrations
     */
    private function seedAchievements(array $coaches, array $registrations): void
    {
        $acceptedStudents = array_values(array_filter(
            $registrations,
            fn (MemberRegistration $reg): bool => $reg->status === 'Diterima',
        ));

        $achievements = [
            [
                'title' => 'Juara 1 Penyaji Tari Terbaik Tingkat Nasional',
                'title_en' => '1st Place Best National Dance Ensemble',
                'year' => '2026',
                'organizer' => 'Kementerian Kebudayaan RI',
                'organizer_en' => 'Ministry of Culture of Indonesia',
                'type' => 'Sanggar',
                'member_registration_id' => null,
                'user_id' => $coaches[0]->id,
                'description' => '<p>Meraih nilai tertinggi untuk harmonisasi koreografi, kekompakan gerak, dan tata busana pada pagelaran nasional.</p>',
                'description_en' => '<p>Achieved top scores for choreography harmony, precision, and traditional costume styling at the national showcase.</p>',
                'image' => 'achievements/DQ8MliDmBq.jpg',
            ],
            [
                'title' => 'Penghargaan Penata Musik Karawitan Terbaik',
                'title_en' => 'Best Karawitan Musical Arrangement Award',
                'year' => '2026',
                'organizer' => 'Festival Seni Jawa Barat',
                'organizer_en' => 'West Java Arts Festival',
                'type' => 'Sanggar',
                'member_registration_id' => null,
                'user_id' => $coaches[1]->id,
                'description' => '<p>Apresiasi atas inovasi aransemen gamelan degung dan rampak kendang pengiring tari kolosal.</p>',
                'description_en' => '<p>Recognized for innovative degung gamelan and rampak kendang composition accompanying colossal dance.</p>',
                'image' => 'achievements/DGTTp9rp82.jpg',
            ],
            [
                'title' => 'Juara 1 Lomba Tari Jaipong Kategori Remaja',
                'title_en' => '1st Place Youth Jaipong Dance Competition',
                'year' => '2025',
                'organizer' => 'Dinas Kebudayaan Kota Bandung',
                'organizer_en' => 'Bandung City Cultural Office',
                'type' => 'Siswa',
                'member_registration_id' => $acceptedStudents[0]->id ?? null,
                'user_id' => $coaches[0]->id,
                'description' => '<p>Penampilan memukau dalam kategori tunggal putri remaja dengan teknik wiraga dan wirasa yang matang.</p>',
                'description_en' => '<p>Outstanding solo performance in the youth division demonstrating refined technique and stage expression.</p>',
                'image' => 'achievements/2YmBpa8llh.jpg',
            ],
            [
                'title' => 'Juara Harapan 1 Rampak Kendang Se-Jawa Barat',
                'title_en' => 'Top Finalist West Java Rampak Kendang',
                'year' => '2025',
                'organizer' => 'Pasanggiri Seni Tradisi Sunda',
                'organizer_en' => 'Sundanese Traditional Arts Pasanggiri',
                'type' => 'Sanggar',
                'member_registration_id' => null,
                'user_id' => $coaches[1]->id,
                'description' => '<p>Tim perkusi Dewa Motekar tampil penuh energi di hadapan ratusan penonton dan dewan juri.</p>',
                'description_en' => '<p>Dewa Motekar percussionists delivered an electrifying showcase before hundreds of spectators and judges.</p>',
                'image' => 'achievements/BkdMTZn6Sa.jpg',
            ],
            [
                'title' => 'Juara 2 Tari Merak Kategori Anak',
                'title_en' => '2nd Place Junior Peacock Dance',
                'year' => '2025',
                'organizer' => 'Festival Anak Berbudaya Bandung',
                'organizer_en' => 'Bandung Cultural Youth Festival',
                'type' => 'Siswa',
                'member_registration_id' => $acceptedStudents[2]->id ?? null,
                'user_id' => $coaches[2]->id,
                'description' => '<p>Penghargaan kategori anak usia dini atas keluwesan gerak dan kepercayaan diri di atas panggung.</p>',
                'description_en' => '<p>Awarded in the junior category for graceful movement and outstanding stage confidence.</p>',
                'image' => 'achievements/01M0V53CTSWDHQQNZ94CZDZJ17.png',
            ],
            [
                'title' => 'Duta Seni Budaya Priangan Internasional',
                'title_en' => 'International Priangan Cultural Ambassador',
                'year' => '2024',
                'organizer' => 'ASEAN Cultural Exchange Forum',
                'organizer_en' => 'ASEAN Cultural Exchange Forum',
                'type' => 'Sanggar',
                'member_registration_id' => null,
                'user_id' => $coaches[0]->id,
                'description' => '<p>Terpilih mewakili Jawa Barat dalam misi diplomasi seni dan pertunjukan budaya tingkat ASEAN.</p>',
                'description_en' => '<p>Selected to represent West Java in an ASEAN-wide cultural diplomacy and arts exchange program.</p>',
                'image' => 'achievements/01M0V5KMW4WSMN6DBTYE71KD5A.png',
            ],
        ];

        foreach ($achievements as $achievement) {
            Achievement::updateOrCreate(
                ['title' => $achievement['title']],
                $achievement,
            );
        }
    }

    private function seedGalleries(): void
    {
        $galleries = [
            ['sort_order' => 1, 'title' => 'Pementasan Tari Merak Kolosal', 'title_en' => 'Colossal Peacock Dance Showcase', 'type' => 'photo', 'image' => 'galleries/US0RtMImsH.jpg', 'youtube_url' => null],
            ['sort_order' => 2, 'title' => 'Latihan Rutin Divisi Jaipong', 'title_en' => 'Jaipong Division Studio Rehearsal', 'type' => 'photo', 'image' => 'galleries/xv1vWbXDqd.jpg', 'youtube_url' => null],
            ['sort_order' => 3, 'title' => 'Ansambel Karawitan & Gamelan', 'title_en' => 'Karawitan & Gamelan Ensemble', 'type' => 'photo', 'image' => 'galleries/v6SRbkARB2.jpg', 'youtube_url' => null],
            ['sort_order' => 4, 'title' => 'Aksi Panggung Rampak Kendang', 'title_en' => 'Rampak Kendang Live Performance', 'type' => 'photo', 'image' => 'galleries/8z9NbgARJT.jpg', 'youtube_url' => null],
            ['sort_order' => 5, 'title' => 'Prosesi Upacara Adat Sunda', 'title_en' => 'Sundanese Traditional Ceremony', 'type' => 'photo', 'image' => 'galleries/0I3QKlYKWn.jpg', 'youtube_url' => null],
            ['sort_order' => 6, 'title' => 'Dokumentasi Pentas Seni Nusantara', 'title_en' => 'Nusantara Arts Showcase Highlights', 'type' => 'photo', 'image' => 'galleries/ayMPOEEAKV.jpg', 'youtube_url' => null],
        ];

        foreach ($galleries as $gallery) {
            Gallery::updateOrCreate(
                ['title' => $gallery['title']],
                $gallery,
            );
        }
    }

    /**
     * @param  array<string, Division>  $divisions
     * @param  array<int, User>  $coaches
     * @param  array<int, MemberRegistration>  $registrations
     */
    private function seedAttendances(array $divisions, array $coaches, array $registrations): void
    {
        $sessions = [
            ['date' => now()->subDays(12)->toDateString(), 'division' => 'tari-tradisional-sunda', 'coach' => $coaches[0]],
            ['date' => now()->subDays(9)->toDateString(), 'division' => 'karawitan-gamelan', 'coach' => $coaches[1]],
            ['date' => now()->subDays(6)->toDateString(), 'division' => 'tari-kreasi-nusantara', 'coach' => $coaches[2]],
            ['date' => now()->subDays(3)->toDateString(), 'division' => 'rampak-kendang', 'coach' => $coaches[1]],
            ['date' => now()->subDays(1)->toDateString(), 'division' => 'tari-tradisional-sunda', 'coach' => $coaches[0]],
        ];

        $statuses = ['Hadir', 'Hadir', 'Hadir', 'Izin', 'Sakit'];

        foreach ($sessions as $session) {
            $divisionId = $divisions[$session['division']]->id;

            $attendance = Attendance::firstOrCreate(
                [
                    'date' => $session['date'],
                    'division_id' => $divisionId,
                ],
                [
                    'user_id' => $session['coach']->id,
                ],
            );

            $accepted = MemberRegistration::where('division_id', $divisionId)
                ->where('status', 'Diterima')
                ->get();

            foreach ($accepted as $idx => $member) {
                AttendanceDetail::firstOrCreate(
                    [
                        'attendance_id' => $attendance->id,
                        'member_registration_id' => $member->id,
                    ],
                    [
                        'status' => $statuses[$idx % count($statuses)],
                    ],
                );
            }
        }
    }

    private function seedInboxes(): void
    {
        $messages = [
            [
                'email' => 'andi.wijaya@example.com',
                'name' => 'Andi Wijaya',
                'phone' => '081320011223',
                'subject' => 'Permintaan Penawaran Upacara Adat Pernikahan',
                'message' => 'Halo admin Dewa Motekar, kami berencana mengadakan resepsi adat Sunda bulan depan di Hotel Savoy Homann Bandung. Mohon info paket Mapag Panganten lengkap.',
                'is_read' => false,
            ],
            [
                'email' => 'humas.bandung@example.com',
                'name' => 'Dina Marlina (Event Organizer)',
                'phone' => '081224455667',
                'subject' => 'Undangan Bintang Tamu Tari Kolosal & Rampak Kendang',
                'message' => 'Kami sedang mempersiapkan acara Gala Dinner perusahaan untuk 500 tamu undangan. Apakah tim Dewa Motekar tersedia untuk pembukaan Rampak Kendang?',
                'is_read' => false,
            ],
            [
                'email' => 'budi.santoso@example.com',
                'name' => 'Budi Santoso',
                'phone' => '085722334455',
                'subject' => 'Tanya Jadwal Kelas Tari Anak Usia 7 Tahun',
                'message' => 'Selamat pagi, apakah untuk anak usia 7 tahun yang belum pernah belajar tari sebelumnya bisa langsung ikut kelas hari Minggu?',
                'is_read' => false,
            ],
            [
                'email' => 'sri.wahyuni@example.com',
                'name' => 'Sri Wahyuni',
                'phone' => '081910203040',
                'subject' => 'Konfirmasi Sewa 6 Set Kostum Tari Merak',
                'message' => 'Terima kasih atas respons cepatnya melalui WhatsApp, kami jadi memesan 6 set kostum Tari Merak untuk pentas sekolah minggu depan.',
                'is_read' => true,
            ],
            [
                'email' => 'kemahasiswaan@example.com',
                'name' => 'Panitia Festival Kampus',
                'phone' => '082115556677',
                'subject' => 'Kerja Sama Workshop Seni Tradisi',
                'message' => 'Kami mengundang pelatih Dewa Motekar untuk menjadi narasumber workshop pelestarian seni Sunda bagi mahasiswa.',
                'is_read' => true,
            ],
        ];

        foreach ($messages as $item) {
            Inbox::updateOrCreate(
                ['email' => $item['email'], 'subject' => $item['subject']],
                $item,
            );
        }
    }
}
