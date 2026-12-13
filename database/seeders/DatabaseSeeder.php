<?php

namespace Database\Seeders;

use App\Enums\AspirationStatus;
use App\Enums\ElectionStatus;
use App\Enums\UserRole;
use App\Models\Aspiration;
use App\Models\CabinetMember;
use App\Models\Candidate;
use App\Models\Division;
use App\Models\ElectionPeriod;
use App\Models\GalleryItem;
use App\Models\NewsPost;
use App\Models\OrganizationSetting;
use App\Models\User;
use App\Models\Voter;
use App\Models\WorkProgram;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin & User Accounts (4 Role RBAC)
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@hima-asa.org'],
            [
                'name' => 'Super Admin HIMA ASA',
                'password' => Hash::make('AdminAsa#2026'),
                'role' => UserRole::SuperAdmin,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'website@hima-asa.org'],
            [
                'name' => 'Admin Website HIMA ASA',
                'password' => Hash::make('WebAsa#2026'),
                'role' => UserRole::AdminWebsite,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'pemilihan@hima-asa.org'],
            [
                'name' => 'Panitia Pemilihan HIMA ASA',
                'password' => Hash::make('PemiluAsa#2026'),
                'role' => UserRole::AdminPemilihan,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'pemilih@hima-asa.org'],
            [
                'name' => 'Akun Uji Pemilih',
                'password' => Hash::make('PemilihAsa#2026'),
                'role' => UserRole::Pemilih,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. Organization Settings
        $settings = [
            ['org_name', 'HIMA ASA', 'general', 'text'],
            ['org_full_name', 'Accounting Student Association — Universitas Media Nusantara Citra', 'general', 'text'],
            ['logo_path', '/images/logo-hima-asa.jpg', 'general', 'image'],
            ['hero_badge', 'Himpunan Mahasiswa Akuntansi', 'hero', 'text'],
            ['tagline', 'Akuntabel dalam Gerak, Berintegritas dalam Karya.', 'hero', 'text'],
            ['hero_description', 'Pusat informasi resmi Himpunan Mahasiswa Akuntansi (HIMA ASA), publikasi program kerja, layanan aspirasi mahasiswa, serta sistem pemilihan umum raya digital.', 'hero', 'textarea'],
            ['about_profile', "Himpunan Mahasiswa Akuntansi (HIMA ASA) adalah organisasi kemahasiswaan resmi di lingkungan Program Studi Akuntansi yang berfokus pada pengembangan kompetensi akademik, etika profesi, kepemimpinan, dan pengabdian masyarakat.\n\nHIMA ASA hadir sebagai wadah kolaborasi mahasiswa akuntansi dalam mengasah kepekaan analisis keuangan, audit, perpajakan, serta tata kelola organisasi yang akuntabel.", 'about', 'textarea'],
            ['about_history', "Berawal dari forum diskusi mahasiswa akuntansi, HIMA ASA berkembang menjadi himpunan mahasiswa yang aktif menyelenggarakan kajian keilmuan, pelatihan sertifikasi, serta pengabdian literasi keuangan bagi masyarakat.\n\nDalam penyelenggaraan demokrasi kampus, HIMA ASA menerapkan sistem E-Voting terintegrasi agar seluruh mahasiswa aktif—baik di kampus maupun yang sedang magang di kantor akuntan publik atau luar kota—dapat menggunakan hak pilihnya.", 'about', 'textarea'],
            ['vision', 'Terwujudnya HIMA ASA sebagai organisasi mahasiswa yang inklusif, progresif, berintegritas, dan unggul dalam inovasi serta pengabdian.', 'about', 'textarea'],
            ['mission', "1. Menguatkan tata kelola organisasi yang transparan, akuntabel, dan berbasis teknologi digital.\n2. Memfasilitasi pengembangan kompetensi akademik, riset, serta minat bakat mahasiswa.\n3. Menjadi jembatan aspirasi mahasiswa yang responsif terhadap kebutuhan kampus.\n4. Membangun jejaring strategis bersama alumni, industri, dan masyarakat luas.", 'about', 'textarea'],
            ['cabinet_name', 'Kabinet Sinergi Asa', 'cabinet', 'text'],
            ['cabinet_period', '2026/2027', 'cabinet', 'text'],
            ['cabinet_philosophy', 'Sinergi yang kokoh antara gagasan, aksi nyata, dan integritas pelayanan mahasiswa.', 'cabinet', 'textarea'],
            ['email', 'sekretariat@hima-asa.org', 'contact', 'text'],
            ['phone', '+62 812-3456-7890', 'contact', 'text'],
            ['whatsapp', '6281234567890', 'contact', 'text'],
            ['address', 'Gedung Student Center Lantai 2, Ruang Sekretariat HIMA ASA, Kampus Terpadu', 'contact', 'textarea'],
            ['office_hours', 'Senin – Jumat, 09.00 – 16.30 WIB', 'contact', 'text'],
            ['instagram_url', 'https://instagram.com/hima_asa', 'social', 'text'],
            ['youtube_url', 'https://youtube.com/@hima_asa', 'social', 'text'],
            ['linkedin_url', 'https://linkedin.com/company/hima-asa', 'social', 'text'],
            ['footer_text', 'Platform digital resmi Himpunan Mahasiswa ASA untuk publikasi organisasi, kanal aspirasi, dan demokrasi kampus.', 'general', 'textarea'],
            ['copyright_text', '© 2026 HIMA ASA — Kabinet Sinergi Asa. Seluruh hak cipta dilindungi.', 'general', 'text'],
        ];

        foreach ($settings as [$key, $val, $group, $type]) {
            OrganizationSetting::setValue($key, $val, $group, $type);
        }

        // 3. Divisions
        $divisionsData = [
            [
                'name' => 'Inovasi & Riset Teknologi',
                'slug' => 'inovasi-riset-teknologi',
                'short_name' => 'Ristek',
                'tagline' => 'Membangun Budaya Riset & Rekayasa Digital',
                'description' => 'Menggerakkan program pelatihan teknologi, inkubasi proyek mahasiswa, kajian ilmiah, dan kompetisi inovasi kampus.',
                'focus_areas' => ['Workshop & Bootcamp', 'Inkubasi Produk Digital', 'Kompetisi & Hackathon'],
                'icon' => 'cpu',
                'sort_order' => 1,
            ],
            [
                'name' => 'Pengembangan SDM & Akademik',
                'slug' => 'pengembangan-sdm-akademik',
                'short_name' => 'PSDM',
                'tagline' => 'Kaderisasi Berintegritas & Pendampingan Akademik',
                'description' => 'Membina kaderisasi kepemimpinan mahasiswa, bank materi akademik, serta persiapan karier dan magang mahasiswa.',
                'focus_areas' => ['Latihan Kepemimpinan', 'Klinik Akademik', 'Persiapan Karier'],
                'icon' => 'graduation-cap',
                'sort_order' => 2,
            ],
            [
                'name' => 'Media, Informasi & Komunikasi',
                'slug' => 'media-informasi-komunikasi',
                'short_name' => 'Medkom',
                'tagline' => 'Kreativitas Visual & Tata Kelola Informasi Publik',
                'description' => 'Mengelola identitas visual, publikasi digital, dokumentasi kegiatan, dan portal informasi resmi HIMA ASA.',
                'focus_areas' => ['Branding Organisasi', 'Produksi Konten', 'Dokumentasi Visual'],
                'icon' => 'megaphone',
                'sort_order' => 3,
            ],
            [
                'name' => 'Hubungan Masyarakat & Kemitraan',
                'slug' => 'hubungan-masyarakat-kemitraan',
                'short_name' => 'Humas',
                'tagline' => 'Menghubungkan Kampus, Alumni, dan Industri',
                'description' => 'Menjalin relasi strategis dengan organisasi eksternal, jaringan alumni, komunitas profesi, dan mitra industri.',
                'focus_areas' => ['Kunjungan Industri', 'Relasi Alumni', 'Studi Banding'],
                'icon' => 'handshake',
                'sort_order' => 4,
            ],
            [
                'name' => 'Pengabdian Masyarakat & Advokasi',
                'slug' => 'pengabdian-masyarakat-advokasi',
                'short_name' => 'Pengmas',
                'tagline' => 'Hadir Memberi Dampak Nyata & Mengawal Aspirasi',
                'description' => 'Menyalurkan kepedulian sosial melalui gerakan literasi, bakti masyarakat, serta advokasi kesejahteraan mahasiswa.',
                'focus_areas' => ['Desa Binaan', 'Bakti Sosial', 'Advokasi Mahasiswa'],
                'icon' => 'heart-handshake',
                'sort_order' => 5,
            ],
        ];

        $divisions = [];
        foreach ($divisionsData as $d) {
            $divisions[$d['slug']] = Division::updateOrCreate(['slug' => $d['slug']], array_merge($d, ['is_active' => true]));
        }

        // 4. Cabinet Members
        $cabinetData = [
            ['name' => 'Rafi Pratama Putra', 'nim' => '2301011', 'position' => 'Ketua Umum', 'tier' => 'ketua', 'study_program' => 'Akuntansi', 'batch_year' => '2023', 'sort_order' => 1, 'division_id' => null],
            ['name' => 'Nadia Putri Maharani', 'nim' => '2301024', 'position' => 'Wakil Ketua Umum', 'tier' => 'wakil_ketua', 'study_program' => 'Akuntansi', 'batch_year' => '2023', 'sort_order' => 2, 'division_id' => null],
            ['name' => 'Aulia Rahmawati', 'nim' => '2301038', 'position' => 'Sekretaris Umum', 'tier' => 'sekretaris', 'study_program' => 'Akuntansi', 'batch_year' => '2023', 'sort_order' => 3, 'division_id' => null],
            ['name' => 'Bagas Aditya Nugraha', 'nim' => '2301045', 'position' => 'Bendahara Umum', 'tier' => 'bendahara', 'study_program' => 'Akuntansi', 'batch_year' => '2023', 'sort_order' => 4, 'division_id' => null],
            ['name' => 'Dimas Fajar Kurniawan', 'nim' => '2301059', 'position' => 'Kepala Divisi Ristek', 'tier' => 'koordinator', 'study_program' => 'Akuntansi', 'batch_year' => '2023', 'sort_order' => 5, 'division_id' => $divisions['inovasi-riset-teknologi']->id],
            ['name' => 'Siti Nurhaliza', 'nim' => '2401012', 'position' => 'Kepala Divisi PSDM', 'tier' => 'koordinator', 'study_program' => 'Akuntansi', 'batch_year' => '2024', 'sort_order' => 6, 'division_id' => $divisions['pengembangan-sdm-akademik']->id],
            ['name' => 'Kevin Alvaro Wijaya', 'nim' => '2401018', 'position' => 'Kepala Divisi Medkom', 'tier' => 'koordinator', 'study_program' => 'Akuntansi', 'batch_year' => '2024', 'sort_order' => 7, 'division_id' => $divisions['media-informasi-komunikasi']->id],
            ['name' => 'Tari Ayuningtyas', 'nim' => '2401027', 'position' => 'Kepala Divisi Humas', 'tier' => 'koordinator', 'study_program' => 'Akuntansi', 'batch_year' => '2024', 'sort_order' => 8, 'division_id' => $divisions['hubungan-masyarakat-kemitraan']->id],
            ['name' => 'Hendra Wijaksono', 'nim' => '2401033', 'position' => 'Kepala Divisi Pengmas', 'tier' => 'koordinator', 'study_program' => 'Akuntansi', 'batch_year' => '2024', 'sort_order' => 9, 'division_id' => $divisions['pengabdian-masyarakat-advokasi']->id],
            ['name' => 'Fadlan Hakim', 'nim' => '2401049', 'position' => 'Staff Divisi Ristek', 'tier' => 'anggota', 'study_program' => 'Akuntansi', 'batch_year' => '2024', 'sort_order' => 10, 'division_id' => $divisions['inovasi-riset-teknologi']->id],
            ['name' => 'Rania Azzahra', 'nim' => '2401062', 'position' => 'Staff Divisi Medkom', 'tier' => 'anggota', 'study_program' => 'Akuntansi', 'batch_year' => '2024', 'sort_order' => 11, 'division_id' => $divisions['media-informasi-komunikasi']->id],
        ];

        foreach ($cabinetData as $m) {
            CabinetMember::updateOrCreate(
                ['nim' => $m['nim'], 'period' => '2026/2027'],
                array_merge($m, [
                    'period' => '2026/2027',
                    'is_active' => true,
                    'photo_path' => '/images/avatar-cabinet.svg',
                ])
            );
        }

        // 5. Work Programs
        $programsData = [
            [
                'division_id' => $divisions['inovasi-riset-teknologi']->id,
                'title' => 'ASA Tech Summit & Hackathon 2026',
                'slug' => 'asa-tech-summit-hackathon-2026',
                'summary' => 'Kompetisi inovasi digital dan seminar teknologi bersama praktisi industri nasional.',
                'description' => 'Rangkaian acara tahunan yang mempertemukan mahasiswa lintas program studi untuk merancang solusi perangkat lunak berdampak nyata bagi masyarakat.',
                'objectives' => 'Meningkatkan portofolio rekayasa mahasiswa serta membangun kultur kolaborasi tim.',
                'target_audience' => 'Mahasiswa aktif & umum',
                'status' => 'ongoing',
                'is_featured' => true,
                'start_date' => now()->subDays(5),
                'end_date' => now()->addDays(20),
                'location' => 'Auditorium Kampus Terpadu',
                'cover_path' => '/images/gallery-inovasi.svg',
                'sort_order' => 1,
            ],
            [
                'division_id' => $divisions['pengembangan-sdm-akademik']->id,
                'title' => 'Sekolah Kepemimpinan & Manajemen Organisasi (LKMM)',
                'slug' => 'sekolah-kepemimpinan-lkmm',
                'summary' => 'Pembinaan kepemimpinan, manajemen rapat, dan tata kelola proyek organisasi untuk mahasiswa baru.',
                'description' => 'Program kaderisasi berjenjang guna mencetak pengurus organisasi yang adaptif, komunikatif, dan berintegritas.',
                'objectives' => 'Menyiapkan regenerasi kepemimpinan HIMA ASA yang siap mengabdi.',
                'target_audience' => 'Mahasiswa Angkatan 2024 & 2025',
                'status' => 'completed',
                'is_featured' => true,
                'start_date' => now()->subMonths(2),
                'end_date' => now()->subMonths(2)->addDays(2),
                'location' => 'Gedung Serbaguna Kampus',
                'cover_path' => '/images/gallery-kegiatan.svg',
                'sort_order' => 2,
            ],
            [
                'division_id' => $divisions['hubungan-masyarakat-kemitraan']->id,
                'title' => 'ASA Industry Visit & Alumni Connect',
                'slug' => 'asa-industry-visit-alumni-connect',
                'summary' => 'Kunjungan langsung ke perusahaan teknologi sekaligus forum mentoring karier bersama alumni.',
                'description' => 'Membuka wawasan dunia kerja nyata, proses rekrutmen, serta peluang magang bagi mahasiswa.',
                'target_audience' => 'Mahasiswa semester 3–7',
                'status' => 'planned',
                'is_featured' => true,
                'start_date' => now()->addWeeks(3),
                'location' => 'Jakarta & Hybrid Zoom',
                'cover_path' => '/images/gallery-kegiatan.svg',
                'sort_order' => 3,
            ],
            [
                'division_id' => $divisions['pengabdian-masyarakat-advokasi']->id,
                'title' => 'Gerakan ASA Mengajar & Literasi Digital Desa',
                'slug' => 'asa-mengajar-literasi-digital',
                'summary' => 'Pendampingan literasi teknologi dan keamanan digital untuk pelajar dan UMKM desa mitra.',
                'description' => 'Bentuk nyata pengabdian mahasiswa dalam membantu transformasi digital di lingkungan sekitar kampus.',
                'target_audience' => 'Pelajar & pelaku UMKM lokal',
                'status' => 'completed',
                'is_featured' => true,
                'start_date' => now()->subMonths(1),
                'location' => 'Desa Mitra Harapan',
                'cover_path' => '/images/gallery-inovasi.svg',
                'sort_order' => 4,
            ],
        ];

        $programs = [];
        foreach ($programsData as $p) {
            $programs[$p['slug']] = WorkProgram::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // 6. News Posts
        $newsData = [
            [
                'title' => 'Pemilihan Raya HIMA ASA 2026 Resmi Digelar Secara Online dan Terverifikasi',
                'slug' => 'pemilihan-raya-hima-asa-2026-resmi-digelar',
                'category' => 'Pengumuman',
                'excerpt' => 'Panitia Pemilihan meluncurkan sistem E-Voting resmi agar mahasiswa di kampus maupun yang sedang magang di luar kota dapat menggunakan hak pilih secara aman.',
                'content' => "HIMA ASA resmi membuka tahapan Pemilihan Raya Ketua dan Wakil Ketua periode 2026/2027 melalui platform E-Voting terintegrasi.\n\nSistem ini dirancang khusus untuk menjangkau seluruh mahasiswa aktif, termasuk mahasiswa yang sedang melaksanakan program magang, pertukaran pelajar, atau berada di luar kota.\n\nVerifikasi pemilih dilakukan melalui pencocokan NIM pada Daftar Pemilih Tetap serta pengiriman kode OTP satu kali ke email resmi mahasiswa. Pilihan suara dipisahkan sepenuhnya dari identitas pemilih sehingga kerahasiaan tetap terjaga.",
                'status' => 'published',
                'published_at' => now()->subDays(1),
                'is_featured' => true,
                'thumbnail_path' => '/images/gallery-inovasi.svg',
            ],
            [
                'title' => 'Sukses Gelar Sekolah Kepemimpinan Mahasiswa Angkatan 2025/2026',
                'slug' => 'sukses-gelar-sekolah-kepemimpinan-mahasiswa',
                'category' => 'Kegiatan',
                'excerpt' => 'Lebih dari 120 peserta mengikuti pelatihan kepemimpinan, komunikasi publik, dan simulasi manajemen organisasi.',
                'content' => "Divisi PSDM HIMA ASA sukses menyelenggarakan Latihan Kepemimpinan Mahasiswa dengan menghadirkan pembicara dari alumni pengurus serta praktisi pengembangan organisasi.\n\nKegiatan berlangsung selama dua hari penuh dengan sesi studi kasus, forum kelompok, dan perancangan proposal program kerja.",
                'status' => 'published',
                'published_at' => now()->subDays(8),
                'is_featured' => false,
                'thumbnail_path' => '/images/gallery-kegiatan.svg',
            ],
            [
                'title' => 'Tim Delegasi HIMA ASA Raih Juara Inovasi Akuntansi Tingkat Nasional',
                'slug' => 'tim-delegasi-hima-asa-raih-juara-nasional',
                'category' => 'Prestasi',
                'excerpt' => 'Karya aplikasi layanan publik ramah disabilitas mengantarkan delegasi mahasiswa binaan Divisi Ristek meraih penghargaan terbaik.',
                'content' => "Prestasi membanggakan kembali ditorehkan oleh anggota HIMA ASA pada ajang kompetisi teknologi tingkat nasional.\n\nMelalui program inkubasi riset internal, tim berhasil menyusun prototipe hingga implementasi produk yang dinilai unggul oleh dewan juri.",
                'status' => 'published',
                'published_at' => now()->subDays(15),
                'is_featured' => false,
                'thumbnail_path' => '/images/gallery-inovasi.svg',
            ],
        ];

        foreach ($newsData as $n) {
            NewsPost::updateOrCreate(['slug' => $n['slug']], array_merge($n, ['author_id' => $superAdmin->id]));
        }

        // 7. Gallery Items
        $galleryData = [
            ['title' => 'Pembukaan ASA Tech Summit 2026', 'category' => 'Teknologi', 'caption' => 'Sesi keynote bersama praktisi industri dan dosen pembina.', 'image_path' => '/images/gallery-inovasi.svg', 'event_date' => now()->subDays(5), 'is_featured' => true, 'division_id' => $divisions['inovasi-riset-teknologi']->id, 'work_program_id' => $programs['asa-tech-summit-hackathon-2026']->id],
            ['title' => 'Forum Diskusi & LKMM Kader Muda', 'category' => 'Kaderisasi', 'caption' => 'Simulasi perumusan program kerja antar kelompok peserta.', 'image_path' => '/images/gallery-kegiatan.svg', 'event_date' => now()->subMonths(2), 'is_featured' => true, 'division_id' => $divisions['pengembangan-sdm-akademik']->id, 'work_program_id' => $programs['sekolah-kepemimpinan-lkmm']->id],
            ['title' => 'Pelatihan Literasi Digital Desa Mitra', 'category' => 'Pengabdian', 'caption' => 'Pendampingan keamanan akun dan pemasaran digital bagi UMKM lokal.', 'image_path' => '/images/gallery-inovasi.svg', 'event_date' => now()->subMonths(1), 'is_featured' => true, 'division_id' => $divisions['pengabdian-masyarakat-advokasi']->id, 'work_program_id' => $programs['asa-mengajar-literasi-digital']->id],
            ['title' => 'Rapat Kerja Kabinet Sinergi Asa', 'category' => 'Organisasi', 'caption' => 'Penyusunan kalender program kerja satu periode penuh.', 'image_path' => '/images/gallery-kegiatan.svg', 'event_date' => now()->subMonths(3), 'is_featured' => true, 'division_id' => null, 'work_program_id' => null],
        ];

        foreach ($galleryData as $idx => $g) {
            GalleryItem::updateOrCreate(
                ['title' => $g['title']],
                array_merge($g, ['sort_order' => $idx + 1])
            );
        }

        // 8. Sample Aspirations
        Aspiration::updateOrCreate(
            ['tracking_code' => 'ASP-2026-DEMO01'],
            [
                'sender_name' => 'Andika Saputra',
                'sender_nim' => '2401007',
                'study_program' => 'Akuntansi',
                'is_anonymous' => false,
                'category' => 'Fasilitas',
                'subject' => 'Penambahan Stop Kontak di Ruang Baca Mahasiswa',
                'message' => 'Mohon dukungan HIMA ASA untuk mengusulkan penambahan colokan listrik di ruang baca gedung B agar nyaman saat mengerjakan tugas.',
                'status' => AspirationStatus::Selesai,
                'admin_response' => 'Telah disampaikan ke Bagian Sarana Prasarana kampus dan telah dipasang 6 titik stop kontak baru.',
                'responded_by' => $superAdmin->id,
                'responded_at' => now()->subDays(3),
            ]
        );

        Aspiration::updateOrCreate(
            ['tracking_code' => 'ASP-2026-DEMO02'],
            [
                'is_anonymous' => true,
                'study_program' => 'Akuntansi',
                'category' => 'Akademik',
                'subject' => 'Jadwal Klinik Belajar Persiapan UAS',
                'message' => 'Diharapkan klinik belajar algoritma dan basis data diadakan dua minggu sebelum minggu UAS.',
                'status' => AspirationStatus::Diproses,
                'admin_response' => 'Sedang dikoordinasikan oleh Divisi PSDM bersama asisten laboratorium.',
                'responded_by' => $superAdmin->id,
                'responded_at' => now()->subDay(),
            ]
        );

        // 9. Active Election Period
        $period = ElectionPeriod::updateOrCreate(
            ['slug' => 'pemira-hima-asa-2026-2027'],
            [
                'title' => 'Pemilihan Raya Ketua & Wakil Ketua HIMA ASA 2026/2027',
                'period_label' => '2026/2027',
                'description' => 'Pemilihan umum raya mahasiswa secara elektronik untuk memilih Ketua dan Wakil Ketua HIMA ASA periode 2026/2027. Dapat diakses dari kampus maupun jarak jauh.',
                'voting_guide' => "1. Pastikan NIM Anda terdaftar di Daftar Pemilih Tetap (DPT).\n2. Klik tombol Mulai Memilih dan masukkan NIM Anda.\n3. Masukkan kode OTP 6 digit yang dikirim ke email resmi Anda (atau gunakan Kode Panitia bagi pemilih tanpa email aktif).\n4. Pelajari profil, visi, misi, dan program kerja pasangan calon.\n5. Klik PILIH PASANGAN INI, konfirmasi pilihan, dan simpan bukti nomor referensi voting.",
                'announcement_text' => 'Pemungutan suara dibuka penuh secara daring hingga batas akhir periode. Mahasiswa yang sedang magang atau di luar kota dipersilakan memilih menggunakan email resmi kampus atau menghubungi Panitia Pemilihan untuk verifikasi alternatif.',
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addDays(5),
                'status' => ElectionStatus::Active,
                'is_current' => true,
                'results_published' => false,
                'alternative_verification_enabled' => true,
                'alternative_verification_notes' => 'Mahasiswa yang belum memiliki email resmi terverifikasi dapat menghubungi Panitia Pemilihan dengan menunjukkan KTM untuk memperoleh Kode Verifikasi Alternatif satu kali (PAN-XXXX-XXXX).',
                'created_by' => $superAdmin->id,
            ]
        );

        // 10. Candidates
        $candidatesData = [
            [
                'order_number' => 1,
                'pair_tagline' => 'Kolaborasi Inklusif, HIMA ASA Berdaya Saing',
                'chair_name' => 'Ardian Kusuma',
                'chair_nim' => '2401001',
                'chair_study_program' => 'Akuntansi',
                'vice_name' => 'Clarissa Putri',
                'vice_nim' => '2401014',
                'vice_study_program' => 'Akuntansi',
                'vision' => 'Menjadikan HIMA ASA sebagai rumah kolaborasi mahasiswa yang progresif, transparan, dan berdaya saing global.',
                'mission' => "1. Digitalisasi layanan aspirasi dan bank materi akademik.\n2. Memperluas jejaring magang dan sertifikasi bersama mitra industri.\n3. Menguatkan solidaritas antarangkatan melalui program inklusif.",
                'work_programs' => "- ASA Career & Internship Hub\n- Open Data Anggaran & Proker HIMA ASA\n- Festival Inovasi Mahasiswa Tahunan",
                'biography' => 'Ardian aktif sebagai Koordinator Riset Mahasiswa dan Clarissa berpengalaman memimpin komunitas pengembang kampus.',
            ],
            [
                'order_number' => 2,
                'pair_tagline' => 'Aksi Nyata, Advokasi Tegas, Prestasi Maksimal',
                'chair_name' => 'Farhan Maulana',
                'chair_nim' => '2401005',
                'chair_study_program' => 'Akuntansi',
                'vice_name' => 'Zahra Salsabila',
                'vice_nim' => '2401029',
                'vice_study_program' => 'Akuntansi',
                'vision' => 'Mewujudkan HIMA ASA yang responsif terhadap kebutuhan mahasiswa serta unggul dalam karya ilmiah dan pengabdian.',
                'mission' => "1. Mengoptimalkan posko advokasi akademik dan beasiswa mahasiswa.\n2. Mendampingi tim lomba mahasiswa secara terstruktur.\n3. Menggerakkan program pengabdian teknologi tepat guna.",
                'work_programs' => "- Posko Advokasi & Beasiswa Cepat Tanggap\n- Inkubator Prestasi Nasional HIMA ASA\n- Desa Digital Berkelanjutan",
                'biography' => 'Farhan dan Zahra berfokus pada penguatan prestasi mahasiswa serta pelayanan kesejahteraan akademik.',
            ],
            [
                'order_number' => 3,
                'pair_tagline' => 'Harmoni Karya, Inovasi Tanpa Batas',
                'chair_name' => 'Naufal Ramadhan',
                'chair_nim' => '2401009',
                'chair_study_program' => 'Akuntansi',
                'vice_name' => 'Mutiara Lestari',
                'vice_nim' => '2401041',
                'vice_study_program' => 'Akuntansi',
                'vision' => 'Membangun ekosistem HIMA ASA yang kreatif, kolaboratif, dan ramah bagi seluruh potensi mahasiswa.',
                'mission' => "1. Menghadirkan ruang kreatif minat bakat seni, olahraga, dan teknologi.\n2. Membangun mentoring lintas angkatan untuk mahasiswa baru.\n3. Mengintegrasikan publikasi organisasi yang modern.",
                'work_programs' => "- ASA Creative Space & Pekan Olahraga Seni\n- Kakak Asuh Akademik (ASA Buddy)\n- Podcast & Buletin Suara Mahasiswa",
                'biography' => 'Naufal dan Mutiara aktif menggerakkan kegiatan lintas divisi dan forum mahasiswa.',
            ],
        ];

        foreach ($candidatesData as $c) {
            Candidate::updateOrCreate(
                ['election_period_id' => $period->id, 'order_number' => $c['order_number']],
                array_merge($c, [
                    'chair_photo_path' => '/images/avatar-chair.svg',
                    'vice_photo_path' => '/images/avatar-vice.svg',
                ])
            );
        }

        // 11. Registered Official Voters (Demo DPT)
        $votersData = [
            ['2401101', 'Ahmad Fauzan', 'Akuntansi', '2024', '2401101@student.asa.ac.id', true, true],
            ['2401102', 'Salsa Nabila', 'Akuntansi', '2024', '2401102@student.asa.ac.id', true, true],
            ['2401103', 'Budi Santoso', 'Akuntansi', '2024', '2401103@student.asa.ac.id', true, true],
            ['2401104', 'Dina Permatasari', 'Akuntansi', '2024', '2401104@student.asa.ac.id', true, true],
            ['2401105', 'Eko Prasetyo', 'Akuntansi', '2023', '2401105@student.asa.ac.id', true, true],
            ['2401106', 'Fitri Handayani', 'Akuntansi', '2023', '2401106@student.asa.ac.id', true, true],
            ['2401107', 'Gilang Ramadhan', 'Akuntansi', '2025', null, false, true],
            ['2401108', 'Hana Kartika', 'Akuntansi', '2025', '2401108@student.asa.ac.id', true, true],
            ['2401109', 'Indra Wijaya', 'Akuntansi', '2022', '2401109@student.asa.ac.id', true, false], // Tidak memenuhi syarat
        ];

        foreach ($votersData as [$nim, $name, $prodi, $batch, $email, $emailVerified, $eligible]) {
            Voter::updateOrCreate(
                ['election_period_id' => $period->id, 'nim' => $nim],
                [
                    'name' => $name,
                    'study_program' => $prodi,
                    'batch_year' => $batch,
                    'email' => $email,
                    'is_email_verified' => $emailVerified,
                    'is_eligible' => $eligible,
                ]
            );
        }
    }
}
