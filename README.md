# Metamorgana Fitness

Aplikasi Laravel MVC untuk pencatatan membership UMKM gym. Aplikasi memakai Blade, Eloquent, MySQL, dan zona waktu Asia/Jakarta. Membutuhkan PHP 8.2 atau lebih baru dengan `pdo_mysql`, serta Composer.

# anggota kelompok
1. Hadin Pramiadi
2. Kiandra Narashreya Adji Prasdhian
3. Deden Shaputra
4. Pramandika Daffa Erlangga
5. Izzah Nailil Hiyaroh

## Menjalankan aplikasi

Jalankan dari folder proyek.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
mysql -u root -e "CREATE DATABASE IF NOT EXISTS metamorgana_gym CHARACTER SET utf8mb4;"
php artisan migrate
php artisan serve
```

Jika `.env` dan database sudah tersedia, jalankan `php artisan migrate` lalu `php artisan serve`. Buka [http://127.0.0.1:8000](http://127.0.0.1:8000).

Untuk mencoba dengan data contoh pada database lokal yang kosong, jalankan `php artisan db:seed --class=GymDemoSeeder`. Masuk dengan **demo@metamorgana.test** dan **MetamorganaDemo!26**. Profil dan transaksi pada database demo adalah data fiktif. Isian jawaban wawancara tetap kosong. Gunakan database terpisah untuk data usaha.

Untuk database usaha, buat akun pengelola dengan `php artisan gym:admin pengelola@contoh.id --name="Pengelola Gym"`. Masukkan kata sandi ketika diminta. Untuk akun staf, gunakan opsi `--role=staf`. Atur DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, dan DB_PASSWORD sesuai MySQL lokal.

Untuk memperbarui checkout yang sudah ada, simpan perubahan lokal terlebih dahulu, lalu jalankan git pull --ff-only origin main, composer install dan php artisan migrate. Akun lama mempertahankan akses Owner.

Untuk menguji role Owner dan Staff pada lingkungan lokal, jalankan `php artisan db:seed` setelah migrasi. Akun contoh Owner adalah `owner@demo.com` dengan kata sandi `owner123`, sedangkan Staff adalah `staff@demo.com` dengan kata sandi `staff123`.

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

## Hak akses

- Owner melihat dashboard, data operasional dan laporan pendapatan.
- Staf membuka Member → Daftarkan member, mengisi akun, memilih paket dan metode bayar, lalu mengonfirmasi pembayaran setelah uang diterima. Akun dan membership aktif bersamaan. Bukti pembayaran langsung tampil.
- Hanya member yang dapat melakukan check-in, sekali sehari melalui Membership saya. Staf dapat memantau kehadiran dan membatalkan kesalahan pada hari yang sama.
- Member masuk dengan email dan kata sandi dari staf, mengajukan perpanjangan serta check-in saat membership aktif.
- Untuk pengujian, buat database MySQL terpisah metamorgana_gym_test sebelum menjalankan php artisan test.
