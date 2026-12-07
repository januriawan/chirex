# Chirex.1.0
> Sistem Pakar Diagnosa Penyakit Pada Ayam Menggunakan Metode Certainty Factor Berbasis Website Responsive.
>

## Donation

* Bagi yang ingin <b>berdonasi</b> untuk pengembangan sistem yang lain, boleh kirim ke saweria saya 
   * Saweria.co : [Donasi Sekarang](https://saweria.co/januriawan)
   * Siapapun, berapapun, saya ucapkan terimakasih sebanyak-banyaknya.

## Berikut tampilan sistem yang di buat.

* Home

![alt text](https://github.com/januriawan/Chirex.1.0/blob/master/Home%201.png)
![alt text](https://github.com/januriawan/Chirex.1.0/blob/master/Home%202.png)
![alt text](https://github.com/januriawan/Chirex.1.0/blob/master/Home%203.png)
![alt text](https://github.com/januriawan/Chirex.1.0/blob/master/Home%205.png)

* Admin

![alt text](https://github.com/januriawan/Chirex.1.0/blob/master/Admin%201.png)
![alt text](https://github.com/januriawan/Chirex.1.0/blob/master/Admin%202.png)

## Menjalankan Chirex secara lokal

Chirex menggunakan **PHP 8.1**, **Laravel 10**, dan **MySQL atau MariaDB**. Siapkan Composer dan ekstensi PHP `pdo_mysql`. PHP 8.1 dan Laravel 10 sudah melewati masa dukungan keamanan. Gunakan konfigurasi ini untuk pengembangan lokal. [PHP](https://www.php.net/eol.php) · [Laravel](https://laravel.com/docs/10.x/releases)

### Siapkan database

Untuk instalasi baru, buat database kosong dan impor [spkayam(new).sql](spkayam%28new%29.sql) melalui phpMyAdmin atau klien MySQL. Berkas ini berisi skema dan data contoh. Jika sudah memiliki database Chirex, langsung gunakan database tersebut.

Dari folder proyek, buat `.env` jika belum ada.

```sh
cp -n .env.example .env
```

Isi `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai database Anda. Contoh di `.env.example` memakai MySQL MAMP di `127.0.0.1:8889`. Untuk MariaDB yang memakai soket Unix, isi `DB_SOCKET` dengan jalur soketnya, misalnya `/tmp/mysql.sock`. Konfigurasi lokal yang diuji memakai database `chirex` di MariaDB melalui soket tersebut.

### Laravel Herd

Setelah folder proyek terdaftar di Herd sebagai `chirex.test`, jalankan perintah berikut dari dalam folder proyek.

```sh
herd isolate 8.1 --site=chirex
herd php -v
herd composer install
```

Atur `APP_URL=http://chirex.test` di `.env`. Jika `APP_KEY` masih kosong, jalankan `herd php artisan key:generate`. Setelah mengubah `.env`, jalankan `herd php artisan config:clear` lalu buka [chirex.test](http://chirex.test).

Jika halaman menampilkan pesan Composer bahwa PHP masih versi 7.4, jalankan ulang `herd isolate 8.1 --site=chirex`. Perintah ini mengatur versi PHP untuk domain Chirex. [Panduan Herd](https://herd.laravel.com/docs/macos/technology/php-versions#per-site-php-versions)

### PHP MAMP dan server Artisan

Sesuaikan jalur PHP dengan versi 8.1 yang terpasang di MAMP, lalu pasang dependensi.

```sh
php81=/Applications/MAMP/bin/php/php8.1.29/bin/php
"$php81" "$(command -v composer)" install
```

Atur `APP_URL=http://127.0.0.1:8000`. Jika `APP_KEY` masih kosong, jalankan `"$php81" artisan key:generate`.

```sh
"$php81" artisan config:clear
"$php81" artisan serve --host=127.0.0.1 --port=8000
```

Buka [127.0.0.1:8000](http://127.0.0.1:8000). Jika memakai Apache MAMP, pilih PHP 8.1, arahkan Document Root ke folder `public`, dan isi `APP_URL` sesuai alamat Apache.

### Halaman aplikasi

| Halaman | Lokasi |
| --- | --- |
| Diagnosis penyakit | `/diagnosa` |
| Riwayat konsultasi | `/riwayat` |
| Login pakar | `/formlogin` |

Untuk data contoh, masuk dengan akun `admin` dan kata sandi `admin`. Jika menyambungkan database lama, gunakan akun yang sudah terdaftar.

Untuk mengaktifkan formulir kontak, isi `MAIL_CONTACT_ADDRESS`. `MAIL_MAILER=log` mencatat pesan secara lokal. Untuk pengiriman email, atur `MAIL_MAILER=smtp` dan isi konfigurasi SMTP.

## Formula yang digunakan:
```
Posted by totoharyanto on November 25th, 2011 / totoharyanto.staff.ipb.ac.id/2011/11/25/certainty-factor-cf/

Certainty Factor (CF) merupakan salah satu teknik yang digunakan untuk mengatasi ketidakpastian dalam pengambilan keputusan. Certainty Factor (CF) dapat terjadi dengan berbagai kondisi. 
Diantara kondisi yang terjadi adalah terdapat beberapa antensenden (dalam rule yang berbeda) dengan satu konsekuen yang sama. 
Dalam kasus ini, kita harus mengagregasikan nilai CF keseluruhan dari setiap kondisi yang ada. Berikut formula yang digunakan:

CFc (CF1,CF2) = CF1 + CF2 (1- CF1)                            ; jika CF1 dan CF2 keduanya posistif

CFc (CF1,CF2) = CF1 + CF2 (1+ CF1)                            ; jika CF1 dan CF2 keduanya negative

CFc (CF1,CF2) = {CF1 + CF2} / (1-min{| CF1|,| CF2|})          ; jika salah satu negatif

Contoh :

[R1] : IF fever THEN thypus {cf : -0.40}

[R2] : IF amount of tromobsit low THEN thypus {cf : -0.50}

[R3] : IF body is weak THEN thypus {cf : 0.75}

[R4] :IF diarhea THEN thypus {cf : 0.60}

Tentukan Nilai dari CF gabungannya:

Jawab:
1.R1 dan R2 ::  CFc (CF1,CF2) = CF1 + CF2 (1+ CF1)

= -0,40 + (-0,50)(1+(-0,40))

= -0,40 + (-0,50)(0,60)

= -0,40 – 0,30

= -0,70  ………………………..………………………………….(a)

2. R3 dan R4 :: CFc (CF1,CF2) = CF1 + CF2 (1- CF1)

= 0,75 + 0,6 (1-0,75)

= 0,75 + 0,6. 0,25

= 0,75 + 0,15

= 0,9 …………………………………………………..(b)

3.Gabungkan (a) dan (b) :: CFc (CF1,CF2) = {CF1 + CF2} / (1-min{| CF1|,| CF2|})

= {-0,70+0,9}/(1-min{|-0,70|,|0,90|})

= 0,20 / ( 1-{0,70})

= 0,20 / 0,30

= 0,67

Kesimpulannya: Suatu penyakit thypus disebabkan oleh gejala-gejala 
tersebut di atas memiliki nilai Certainty Factor ( CF) sebesar 0,67
```

## Usage example

Semoga hasil karya ini dapat berguna serta bermanfaat bagi perkembangan Teknologi dan Informasi pada khususnya. Serta sebagai kajian bagi mahasiswa dalam pengambilan skripsi.

## Release History

* 0.0.1
    * Work in progress
    
 * 0.0.2
    * Updated to Php.7 by https://github.com/triannoviandi
    
 * 0.0.3
    * Bug Fix Update

## License

Copyright – [@januriawan](https://twitter.com/januriawan) – januriawan@duck.com

Distributed under the XYZ license. See ``LICENSE`` for more information.

[https://github.com/januriawan](https://github.com/januriawan/)

## Disclaimer & Documentation

* Dilarang keras di perjual-belikan, source ini saya publikasi untuk keperluan belajar saja.
    * Untuk yang mau file dokumentasi / skripsi bisa request dengan menghubungi saya (gratis).
    * <b>Update</b> (Karena banyak yang meminta via Email, Sosmed dll. Mohon maaf karena keterbatasan waktu saya tidak bisa membalas, satu persatu
    untuk itu silakan <b>download</b> di [Link Ini](https://www.scribd.com/document/431280343/Dokumentasi-Sistem-Pakar-Ayam-Skripsi)

