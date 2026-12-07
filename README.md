# Chirex

Chirex adalah sistem pakar berbasis web untuk diagnosis penyakit ayam dengan metode **Certainty Factor**. Pengunjung memilih gejala dan tingkat kepastiannya untuk melihat kemungkinan penyakit, skor, dan saran penanganan. Pakar dapat memperbarui data gejala, penyakit, dan aturan yang dipakai dalam perhitungan.

**Teknologi** · Laravel 13 · PHP 8.3+ · MySQL atau MariaDB · Bootstrap 5.3.9

## Tampilan aplikasi

![Beranda Chirex dengan tombol Mulai diagnosis dan ikon pada statistik basis pengetahuan](docs/screenshots/beranda.png)

<details>
<summary>Diagnosis dan riwayat</summary>

### Diagnosis

![Formulir diagnosis dengan pilihan tingkat kepastian berwarna](docs/screenshots/diagnosis.png)

### Riwayat

![Riwayat konsultasi dengan skor Certainty Factor dan diagram donat per penyakit](docs/screenshots/riwayat.png)

### Detail riwayat

![Detail hasil diagnosis dengan indikator skor Certainty Factor 32% dan persentase berwarna untuk kemungkinan lain](docs/screenshots/detail-riwayat.png)

</details>

<details>
<summary>Keterangan penyakit dan info harga</summary>

### Keterangan penyakit

![Kartu penyakit ayam dengan tombol Detail dan Saran](docs/screenshots/keterangan.png)

### Info harga

![Kategori produk unggas dan tabel harga rujukan](docs/screenshots/harga.png)

</details>

<details>
<summary>Login dan panel pakar</summary>

### Login pakar

![Formulir masuk pakar dengan tombol tampilkan kata sandi](docs/screenshots/login.png)

### Panel pakar

![Panel pakar dengan tombol Tambah berikon plus dan tombol aksi ringkas pada tabel penyakit](docs/screenshots/panel-pakar.png)

### Ubah kata sandi

![Formulir ubah kata sandi dengan ikon dan tombol tampilkan pada setiap kolom](docs/screenshots/ubah-kata-sandi.png)

</details>

## Instalasi lokal

Siapkan PHP 8.3 atau lebih baru, Composer, MySQL atau MariaDB, dan ekstensi PHP `pdo_mysql`.

### 1. Siapkan database dan lingkungan

Untuk instalasi baru, buat database kosong dan impor skema serta data contoh lewat phpMyAdmin atau klien MySQL. Jika sudah memiliki database Chirex yang kompatibel, gunakan database tersebut. [Berkas SQL](spkayam%28new%29.sql)

Dari folder proyek, buat `.env` jika belum ada.

```sh
cp -n .env.example .env
```

Atur `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai koneksi database. Contoh bawaan memakai MySQL MAMP di `127.0.0.1:8889` dengan nama database `spkayam`. Untuk koneksi lewat soket Unix, isi `DB_SOCKET`, misalnya `/tmp/mysql.sock`.

### 2. Jalankan dengan Laravel Herd atau MAMP

#### Laravel Herd

Jalankan `herd link chirex` dari folder proyek jika situs belum terdaftar di Herd. Pilih PHP 8.4 untuk situs ini dan pasang dependensi.

```sh
herd isolate 8.4 --site=chirex
herd php -v
herd composer install
```

Isi `APP_URL=http://chirex.test` di `.env`. Jika `APP_KEY` masih kosong, jalankan `herd php artisan key:generate`. Jalankan `herd php artisan config:clear` setelah menyimpan konfigurasi, lalu buka situs. [chirex.test](http://chirex.test)

#### MAMP

Sesuaikan jalur PHP berikut dengan versi PHP 8.3 atau lebih baru yang terpasang di MAMP.

```sh
chirex_php=/Applications/MAMP/bin/php/php8.3.9/bin/php
"$chirex_php" "$(command -v composer)" install
```

Jika `APP_KEY` masih kosong, jalankan `"$chirex_php" artisan key:generate`. Untuk menjalankan aplikasi lewat Apache MAMP, pilih PHP 8.3 atau lebih baru, arahkan Document Root ke folder `public`, dan atur `APP_URL` sesuai alamat Apache. Jalankan `"$chirex_php" artisan config:clear` setelah mengubah `.env`.

Jika ingin memakai server Artisan dengan PHP MAMP, isi `APP_URL=http://127.0.0.1:8000` dan jalankan perintah berikut. [Buka aplikasi lokal](http://127.0.0.1:8000)

```sh
"$chirex_php" artisan config:clear
"$chirex_php" artisan serve --host=127.0.0.1 --port=8000
```

Jika Composer melaporkan PHP 7.4, periksa versi PHP yang dipakai server web dan terminal. Keduanya harus memenuhi persyaratan PHP 8.3 atau lebih baru.

## Halaman dan penggunaan

| Halaman | Alamat | Fungsi |
| --- | --- | --- |
| Beranda | `/` | Akses diagnosis dan riwayat. |
| Diagnosis | `/diagnosa` | Pilih kondisi pada gejala yang diamati, lalu klik **Lihat hasil diagnosis**. |
| Riwayat | `/riwayat` | Buka hasil konsultasi dan lihat ringkasannya dalam diagram donat. |
| Keterangan penyakit | `/keterangan` | Baca keterangan penyakit dan saran penanganan. |
| Info harga | `/harga` | Lihat harga rujukan produk unggas dari Ardhi Borneo Gemilang. |
| Bantuan dan tentang | `/bantuan`, `/tentang` | Baca panduan penggunaan dan informasi proyek. |
| Login dan panel pakar | `/formlogin`, `/admin` | Masuk untuk mengelola gejala, penyakit, dan aturan diagnosis. |

Untuk instalasi lokal dari data contoh, gunakan nama pengguna `admin` dan kata sandi `admin`, lalu ubah kata sandi melalui menu pakar. Untuk database lama, gunakan akun yang sudah terdaftar.

Formulir kontak di halaman Bantuan memakai alamat tujuan pada `MAIL_CONTACT_ADDRESS`. Untuk pengujian lokal, `MAIL_MAILER=log` mencatat pesan ke log aplikasi. Untuk pengiriman email, gunakan `MAIL_MAILER=smtp` dan isi pengaturan SMTP.

## Cara kerja Certainty Factor

Setiap aturan menghubungkan satu gejala dengan satu penyakit. Pakar mengisi nilai MB (*measure of belief*) dan MD (*measure of disbelief*). Aplikasi menghitung skor aturan dengan mengalikan selisih keduanya dengan bobot kondisi yang dipilih pengguna.

```text
Skor aturan = (MB - MD) × bobot kondisi
```

Aplikasi menggabungkan skor positif dan negatif dalam kelompok masing-masing untuk setiap penyakit. Kedua hasil kelompok kemudian digabungkan menjadi skor akhir. Jika dukungan dan penolakan sama-sama mutlak (`+1` dan `−1`), penyebut menjadi nol dan Chirex memberi skor akhir `0`. Skor akhir positif diurutkan dari yang tertinggi dan disimpan ke riwayat bersama gejala yang dipilih. [Implementasi diagnosis](app/Diagnosis.php)

### Rumus penggabungan CF menurut Toto Haryanto

Jika dua aturan mendukung kesimpulan yang sama, gabungkan nilai `CF1` dan `CF2` sesuai tanda keduanya. Rujukan dari README awal adalah tulisan Toto Haryanto, 25 November 2011. [Artikel asli di IPB](https://totoharyanto.staff.ipb.ac.id/2011/11/25/certainty-factor-cf/) · [Salinan artikel](https://id.scribd.com/document/354059636/Toto-Haryanto-certainty-Factor-Cf)

| Kondisi | Rumus CF gabungan |
| --- | --- |
| Kedua nilai positif | `CF1 + CF2 × (1 − CF1)` |
| Kedua nilai negatif | `CF1 + CF2 × (1 + CF1)` |
| Tanda kedua nilai berbeda | `(CF1 + CF2) / (1 − min(abs(CF1), abs(CF2)))` |

**Contoh perhitungan.** Empat aturan pada contoh Pak Toto memiliki skor `−0,40`, `−0,50`, `0,75`, dan `0,60`.

1. Gabungkan dua skor negatif. `−0,40 + (−0,50) × (1 + (−0,40)) = −0,70`.
2. Gabungkan dua skor positif. `0,75 + 0,60 × (1 − 0,75) = 0,90`.
3. Gabungkan kedua hasil. `(−0,70 + 0,90) / (1 − min(0,70, 0,90)) = 0,20 / 0,30 ≈ 0,67`.

## Kredit dan dokumentasi

Chirex dikembangkan oleh **Fajar Januriawan** untuk keperluan pembelajaran di Universitas Amikom Yogyakarta, dengan **Drh. Rizky Yuni Utami** sebagai pakar dan **Kusrini, Dr. M.Kom** sebagai pembimbing. Ketentuan proyek asli membatasi penggunaan untuk belajar dan melarang penjualan kembali kode sumber. [Profil pengembang](https://github.com/januriawan/) · [Dokumentasi skripsi](https://www.scribd.com/document/431280343/Dokumentasi-Sistem-Pakar-Ayam-Skripsi) · [Dukung pengembang](https://saweria.co/januriawan)
