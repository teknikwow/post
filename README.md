# Teknik — Company Profile & Admin

Website company profile berbahasa Indonesia untuk layanan instalasi CCTV, solar panel, videotron, mesin antrian, dan jaringan lokal. Permintaan dari formulir kontak disimpan di database dan dapat ditindaklanjuti melalui dashboard admin.

## Fitur

- Halaman company profile responsif dengan daftar layanan dan formulir konsultasi.
- Validasi data dan perlindungan CSRF pada form.
- Login admin dengan password hash dan session.
- Ringkasan permintaan serta pembaruan status: baru, diproses, selesai.
- Permintaan konsultasi dapat dihapus dari dashboard setelah konfirmasi; invoice, penawaran, dan percakapan terkait ikut terhapus.
- Notifikasi WhatsApp untuk admin dapat dikirim melalui Meta WhatsApp Business Cloud API; tautan percakapan yang dikirim hanya membuka halaman admin setelah login.
- Edit konten company profile (hero, tentang, kontak, identitas, dan informasi kontak).
- Kategori layanan dinamis dengan unggah foto kategori; foto tampil pada kartu layanan dan halaman detail kategori.
- Katalog barang admin mendukung unggah foto, pencatatan harga beli, dan perhitungan otomatis harga jual dengan markup 15%; nama, harga jual, serta foto terisi saat barang dipilih pada penawaran. Harga penawaran tetap dapat disesuaikan dan foto katalog hanya tampil untuk admin.
- Portofolio pekerjaan per kategori dengan unggah foto, lokasi, tanggal selesai, dan halaman detail publik.
- CRUD akun admin dengan validasi email, nomor telepon WhatsApp, perlindungan akun yang sedang dipakai, dan kewajiban ganti sandi awal.
- Konsultasi membuat nomor invoice acak seperti `INV` diikuti 20 karakter heksadesimal; pelanggan cukup memasukkan nomor invoice tanpa nomor telepon untuk membuka percakapan.
- Nomor invoice lama tetap dapat dicari menggunakan nomor yang telah diberikan.
- Admin dapat menerbitkan penawaran harga dengan beberapa item, sementara pelanggan dan admin bertukar pesan melalui chat yang diperbarui otomatis.
- Admin dapat mengunduh invoice PDF setelah penawaran diterbitkan; pelanggan mengunduh PDF setelah menyetujui dan menandatangani penawaran.
- Pelanggan wajib menyetujui penawaran dan menyimpan tanda tangan digital sebelum mengunduh invoice; perubahan penawaran admin membatalkan persetujuan sebelumnya.
- Sidebar admin dapat di-scroll dan disembunyikan/ditampilkan kembali, termasuk pada layar kecil.
- Migration dan seeder admin awal.

## Menjalankan secara lokal

Persyaratan: PHP 8.2+, ekstensi `intl`, `mbstring`, dan `mysqli`, Composer, serta MySQL/MariaDB.

1. Buat database MySQL bernama `teknik`.
2. Salin file `env` menjadi `.env`, lalu sesuaikan `app.baseURL` dan pengaturan database jika diperlukan. Untuk Laragon pada `http://localhost/teknik/`, nilai database lokal default adalah user `root` tanpa password.
3. Pasang dependency jika belum tersedia:

   ```sh
   composer install
   ```

4. Jalankan migration dan buat akun admin awal:

   ```sh
   php spark migrate
   php spark db:seed AdminSeeder
   ```

5. Untuk Laragon, aktifkan Apache dan buka `http://localhost/teknik/`. Root proyek sudah diarahkan ke `public/` dan folder internal dibatasi. Jika menggunakan server development CI4, ubah `app.baseURL` di `.env` menjadi `http://localhost:8080/`, lalu jalankan:

   ```sh
   php spark serve
   ```

Buka `http://localhost:8080`. Dashboard admin tersedia di `/admin/login` (atau `/teknik/admin/login` di Laragon). Profil perusahaan dikelola di `/admin/company`, kategori layanan dan portofolio di `/admin/catalog`, sedangkan CRUD akun ada di `/admin/users`.

### Akun admin awal

- Email: `admin@teknik.id`
- Kata sandi: `ubah-segera-123`

Saat pertama kali masuk, dashboard mewajibkan admin mengganti kata sandi awal dengan kata sandi baru minimal 8 karakter. Kontak WhatsApp dan email awal adalah nilai contoh; ubah melalui menu **Company profile** di dashboard.

### Konsultasi, invoice, dan chat

Pelanggan mengirim konsultasi dari formulir di halaman utama dan menerima nomor invoice acak otomatis. Setelah permintaan berhasil dikirim, pelanggan langsung diarahkan ke halaman invoice dan percakapan. Untuk membukanya kembali, cukup masukkan nomor invoice pada bagian pencarian invoice; simpan nomor ini karena nomor invoice menjadi akses ke penawaran dan percakapan. Admin dapat membuka permintaan dari dashboard, membalas pesan, dan menerbitkan penawaran dengan beberapa item serta catatan.

Rincian harga hanya ditampilkan setelah penawaran diterbitkan. Admin dapat mengunduh invoice PDF dari detail permintaan. Pelanggan perlu mengisi nama, menyetujui pernyataan DP 50% di awal dan pelunasan setelah pekerjaan selesai, serta menggambar tanda tangan digital sebelum tautan unduhan PDF tersedia. PDF memuat penawaran dan, jika sudah ditandatangani, pernyataan, nama penandatangan, tanda tangan, dan waktu persetujuan; pesan konsultasi dan riwayat chat tidak disertakan. Jika admin mengubah penawaran, persetujuan lama dihapus dan pelanggan perlu menyetujuinya kembali. Percakapan diperbarui otomatis selama halaman invoice atau detail permintaan admin terbuka.

### Notifikasi WhatsApp admin

Untuk notifikasi otomatis, siapkan Meta WhatsApp Business Cloud API dan tambahkan nilai `WHATSAPP_ACCESS_TOKEN`, `WHATSAPP_PHONE_NUMBER_ID`, dan `WHATSAPP_ADMIN_PHONE` ke `.env` (jangan commit nilai rahasia). `WHATSAPP_ADMIN_PHONE` harus berformat internasional, misalnya `+6281234567890`. Pastikan nomor admin telah menyetujui penerimaan pesan bisnis.

Buat dan tunggu persetujuan template Utility bernama `new_consultation_alert` (atau sesuaikan `WHATSAPP_TEMPLATE_NAME`) dengan bahasa `id` dan body seperti `Ada permintaan konsultasi baru. Invoice: {{1}}. Buka chat admin: {{2}}.` Notifikasi dikirim hanya untuk konsultasi baru; tautan dashboard hanya dikirim ke nomor admin yang dikonfigurasi dan tetap memerlukan login. Atur `app.baseURL` ke alamat HTTPS publik yang dapat dibuka dari ponsel admin; tautan `localhost` hanya berlaku di komputer server. Jika API gagal atau belum dikonfigurasi, permintaan pelanggan tetap tersimpan dan kegagalannya dicatat di log aplikasi.

## Deployment Render Free + Supabase

Konfigurasi [Dockerfile](./Dockerfile) dan [render.yaml](./render.yaml) menyiapkan CI4 pada Render dengan PostgreSQL Supabase dan domain utama `https://teknikwow.net`. Hubungkan repo pada Render melalui **Blueprint**; jangan memasukkan password database atau sandi admin ke file konfigurasi. Domain harus sudah terdaftar dan dapat dikelola: tambahkan record DNS yang ditampilkan Render pada pengaturan domain, lalu tunggu verifikasi DNS dan penerbitan sertifikat HTTPS. `APP_BASE_URL` harus tetap `https://teknikwow.net` untuk deployment publik; gunakan URL Codespaces hanya sebagai `APP_BASE_URL` sementara saat menjalankan preview di Codespaces.

Dump `teknik-database-backup.sql` yang tersedia adalah MySQL, sehingga tidak dapat diimpor langsung ke PostgreSQL/Supabase. Migrasikan skema dan data ke PostgreSQL terlebih dahulu sebelum memakai database tersebut untuk deployment; menjalankan migration aplikasi hanya membuat skema baru dan tidak memindahkan data dari dump. Jika backup berisi akun admin, seeder tidak mengganti password akun yang sudah ada; reset password admin setelah import dan sebelum membuka URL publik.

Jika file `teknik-postgres-backup.sql` hasil konversi tersedia secara lokal, import ke database Supabase baru dengan `psql "$SUPABASE_DB_URL" --set ON_ERROR_STOP=on --file teknik-postgres-backup.sql`. Simpan URL database hanya di environment lokal/private; jangan commit file backup maupun connection string. Kredensial database yang sebelumnya tertanam dalam arsip telah dihapus dari Blueprint, tetapi tetap rotasi sebelum deployment dan simpan nilai baru hanya sebagai secret di dashboard.

Isi environment variables yang diminta saat membuat service:

- `DB_HOST`: host pooler Supabase.
- `DB_PORT`: `5432`; `DB_DATABASE`: `postgres`; `DB_USERNAME`: username pooler dari Supabase.
- `DB_PASSWORD`: password database Supabase, masukkan hanya sebagai secret di dashboard Render.
- `DB_DRIVER`: `Postgre`; `DB_SCHEMA`: `public`; `DB_SSLMODE`: `require`.
- `APP_BASE_URL`: `https://teknikwow.net` untuk deployment publik.
- `ADMIN_INITIAL_EMAIL` dan `ADMIN_INITIAL_PASSWORD`: kredensial admin pertama, isi password kuat sebagai secret. Akun dibuat otomatis saat startup hanya jika tabel pengguna admin masih kosong.

Container menjalankan migrasi dan seeder admin sebelum Apache mulai. File upload aplikasi saat ini berada di filesystem lokal, sedangkan filesystem Render Free bersifat sementara; foto yang diunggah dapat hilang saat restart atau deploy. Pindahkan upload ke object storage persisten sebelum mengandalkannya untuk data penting. Render Free juga tidur saat tidak aktif dan memiliki batas kuota; Supabase Free memiliki batas database/storage serta dapat dijeda setelah tidak aktif. Kombinasi ini cocok untuk demo, bukan layanan dengan uptime terjamin.
