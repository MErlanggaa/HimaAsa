# Panduan Instalasi & Deployment — Official Website & E-Voting HIMA ASA

## 1. Persiapan Lokal (XAMPP)

1. Pastikan Apache dan MySQL berjalan di XAMPP Control Panel.
2. Buat database MySQL bernama `hima_asa` melalui phpMyAdmin (`utf8mb4_unicode_ci`).
3. Salin `.env.example` ke `.env` (atau sesuaikan `.env` yang ada untuk menggunakan `DB_CONNECTION=mysql`, `DB_DATABASE=hima_asa`, `DB_USERNAME=root`, `DB_PASSWORD=`).
4. Jalankan perintah berikut pada terminal di folder proyek:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   npm install
   npm run build
   php artisan serve
   ```
5. Untuk pengujian OTP email di lokal tanpa SMTP eksternal, ubah `MAIL_MAILER=log` pada `.env` (kode OTP tercatat di `storage/logs/laravel.log`), atau gunakan Mailpit / SMTP kampus pada `MAIL_MAILER=smtp`.

---

## 2. Deployment ke Shared Hosting / cPanel

1. Di lingkungan build (lokal/CI), jalankan `npm run build` agar aset Tailwind CSS, Chart.js, dan Lucide Icons terkompilasi ke dalam `public/build/` (tidak memerlukan Node.js di server cPanel).
2. Unggah seluruh direktori proyek ke folder privat di luar `public_html` (misal `/home/username/hima-asa-app/`).
3. Pindahkan isi folder `public/` ke `public_html/` (atau buat symlink), lalu sesuaikan dua baris path di `public_html/index.php` mengarah ke `../hima-asa-app/vendor/autoload.php` dan `../hima-asa-app/bootstrap/app.php`.
4. Buat database MySQL dan user di cPanel -> MySQL Databases, lalu isi kredensial pada `.env` produksi dengan `APP_ENV=production` dan `APP_DEBUG=false`.
5. Isi konfigurasi SMTP resmi organisasi pada `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, dan `MAIL_FROM_ADDRESS`.
6. Jalankan migrasi dan symlink storage via Terminal cPanel (atau SSH):
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

---

## 3. Akun Demo Default (Hasil Seeder)

| Role | Email | Kata Sandi |
| :--- | :--- | :--- |
| Super Admin | `superadmin@hima-asa.org` | `AdminAsa#2026` |
| Admin Website | `website@hima-asa.org` | `WebAsa#2026` |
| Admin Pemilihan | `pemilihan@hima-asa.org` | `PemiluAsa#2026` |
| Pemilih (Ditolak di `/admin`) | `pemilih@hima-asa.org` | `PemilihAsa#2026` |

Segera ubah kata sandi default melalui menu **Manajemen Admin** sebelum deployment produksi.

---

## 4. Arsitektur Keamanan E-Voting

- **Pemisahan Identitas & Pilihan Suara**: Tabel `voters` dan `voter_participations` hanya mencatat status kelayakan dan keikutsertaan (`has_voted`), tanpa kolom `candidate_id` atau `receipt_hash`. Tabel `votes` hanya mencatat `election_period_id`, `candidate_id`, `receipt_hash`, dan waktu yang dibulatkan per 5 menit (`cast_bucket_at`).
- **Pencegahan Double Voting**: Kombinasi `DB::transaction`, `lockForUpdate()`, dan unique constraint `(election_period_id, voter_id)` pada tabel `voter_participations`.
- **Verifikasi OTP & Alternatif Panitia**: OTP 6-digit acak di-hash menggunakan HMAC-SHA256, berlaku 10 menit, sekali pakai, dibatasi maksimal 5 percobaan dan rate limiting. Bagi pemilih tanpa email resmi, Admin Pemilihan dapat menerbitkan kode verifikasi alternatif (`PAN-XXXX-XXXX`) setelah verifikasi KTM.
