# Metamorgana Fitness

Aplikasi Laravel MVC untuk pencatatan membership UMKM gym. Aplikasi memakai Blade, Eloquent, SQLite, dan zona waktu Asia/Jakarta. Membutuhkan PHP 8.2 atau lebih baru dengan `pdo_sqlite`, serta Composer.

# anggota kelompok
1. Deden 
2. kian
3. hadin
4. pramandhika
5. izzah 

## Menjalankan aplikasi

Jalankan dari folder proyek.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate
php artisan serve
```

Jika `.env` dan database sudah tersedia, jalankan `php artisan migrate` lalu `php artisan serve`. Buka [http://127.0.0.1:8000](http://127.0.0.1:8000).

Untuk mencoba dengan data contoh pada database lokal yang kosong, jalankan `php artisan db:seed --class=GymDemoSeeder`. Masuk dengan **demo@ruanggym.test** dan **RuangGymDemo!26**. Profil dan transaksi pada database demo adalah data fiktif. Isian jawaban wawancara tetap kosong. Gunakan database terpisah untuk data usaha.

Untuk database usaha, buat akun pengelola dengan `php artisan gym:admin pengelola@contoh.id --name="Pengelola Gym"`. Masukkan kata sandi ketika diminta. Jika perlu database SQLite terpisah, buat file baru dan atur `DB_DATABASE` dengan path absolut ke file tersebut sebelum migrasi.

Untuk memperbarui checkout yang sudah ada, simpan perubahan lokal terlebih dahulu, lalu jalankan git pull --ff-only origin main, composer install dan php artisan migrate. Akun lama mempertahankan akses Owner.

Untuk menguji kedua role pada lingkungan lokal, jalankan php artisan db:seed setelah migrasi. Akun contoh owner@metamorgana.test dan staf@metamorgana.test memakai kata sandi password.

## Cakupan wawancara

| Pertanyaan | Bagian aplikasi |
| --- | --- |
| 1–3 | Profil gym menyimpan tanggal mulai operasi, pemilik atau pengelola, dan jumlah staf. |
| 4 | Profil dan ringkasan menampilkan jumlah member dari data yang terdaftar. |
| 5 | Profil menampilkan layanan dan paket yang tersedia. Harga, durasi, serta status paket dikelola dari menu Paket membership. |
| 6–7 | Pengelola mendaftarkan, mencari, dan mengedit member. Jawaban tentang proses yang berjalan di gym dicatat pada menu Catatan wawancara. |
| 8 | Pembayaran dicatat dari detail member. Sistem menyimpan nominal, metode, petugas pencatat, dan bukti transaksi. |
| 9 | Status dan tanggal akhir dihitung dari periode pembayaran. Ringkasan menampilkan membership yang berakhir dalam 7 hari ke depan. |
| 10 | Laporan merangkum pembayaran berdasarkan rentang tanggal, jumlah transaksi, dan metode bayar. |
| 11–14 | Catatan wawancara menyimpan kendala, riwayat kesalahan atau kehilangan data, pekerjaan yang menyita waktu, dan prioritas perbaikan berdasarkan jawaban narasumber. |

Pembayaran dicatat manual setelah uang diterima. Nominal diambil dari paket pada saat pencatatan dan tersimpan di transaksi. Durasi paket dihitung dalam hari kalender dan mencakup tanggal mulai serta tanggal akhir. Jika membership masih aktif, perpanjangan mulai sehari setelah periode terakhir. Laporan memakai tanggal pencatatan pembayaran.

## Struktur MVC dan pengecekan

- `routes/web.php` mendaftarkan halaman dan aksi.
- `app/Http/Controllers` menangani request dan validasi.
- `app/Models` menyimpan model dan relasi Eloquent.
- `app/Services/RecordPayment.php` mencatat pembayaran dan periode dalam satu transaksi database.
- `resources/views` berisi halaman Blade. CSS disajikan langsung dari `public/gym.css`.

Jalankan `php artisan test` untuk menguji alur membership dan laporan pada database tes. Gunakan `php artisan view:cache` untuk memeriksa kompilasi Blade.
