# Pengembangan Fitur Pencarian, Filter Status, dan Pagination pada Sistem Pengelolaan Kursus Berbasis Laravel

**Nama Penulis:** [Isi nama mahasiswa]  
**Program Studi:** [Isi program studi]  
**Institusi:** UIN Sjech M. Djamil Djambek Bukittinggi

## Abstrak

Pengelolaan data kursus membutuhkan fasilitas untuk menemukan dan menampilkan data secara terstruktur. Ketika jumlah data bertambah, daftar kursus yang panjang dapat menyulitkan pengguna dalam menemukan informasi tertentu. Praktikum ini berfokus pada pengembangan fitur pencarian, filter status, dan pagination pada halaman Course dalam aplikasi KursusKu berbasis Laravel. Pencarian digunakan untuk menemukan kursus berdasarkan kode atau nama, filter digunakan untuk membatasi data berdasarkan status, sedangkan pagination membagi data menjadi beberapa halaman dengan batas 10 data per halaman. Pengujian dilakukan melalui lima skenario fungsional, yaitu pencarian tanpa hasil, pencarian satu hasil, pagination lebih dari 10 data, pencarian dengan keyword yang mengandung spasi, serta kombinasi pencarian dan filter pada halaman kedua. Hasil pengujian awal menunjukkan kelima skenario tersebut berhasil sesuai hasil yang diharapkan.

**Kata kunci:** Laravel, pencarian, filter status, pagination, pengelolaan kursus.

## 1. Pendahuluan

### 1.1 Latar Belakang

Aplikasi pengelolaan kursus dapat memiliki banyak data Course yang perlu ditampilkan dan dikelola. Jika seluruh data ditampilkan dalam satu daftar panjang, pengguna akan membutuhkan waktu lebih banyak untuk menemukan kursus tertentu.

Fasilitas pencarian dapat membantu pengguna menemukan data berdasarkan kode atau nama kursus. Filter status membantu membatasi daftar berdasarkan kondisi kursus, sedangkan pagination membantu membagi daftar data ke dalam beberapa halaman.

### 1.2 Problem Statement

Permasalahan yang menjadi fokus praktikum ini adalah bagaimana mempermudah pengguna dalam menemukan data kursus ketika jumlah data semakin banyak, tanpa harus menelusuri seluruh daftar secara manual.

### 1.3 Gap

Sebelum penambahan fitur, halaman daftar Course belum menyediakan kombinasi pencarian, filter status, dan pembagian halaman seperti yang dibutuhkan untuk mengelola daftar data yang lebih banyak.

Pengembangan pada praktikum ini berupaya memenuhi kebutuhan tersebut melalui pencarian dan filter berbasis request serta pagination pada halaman Course.

## 2. Tujuan

1. Mengimplementasikan pencarian Course berdasarkan kode dan nama.
2. Mengimplementasikan filter berdasarkan status `open`, `closed`, dan `draft`.
3. Membatasi tampilan menjadi 10 data pada setiap halaman.
4. Mempertahankan parameter pencarian dan filter ketika pengguna berpindah halaman.
5. Menguji fungsi yang telah dikembangkan melalui skenario fungsional.

## 3. Metode

Metode pengerjaan dilakukan melalui beberapa tahap:

1. **Identifikasi kebutuhan:** memeriksa halaman Course dan kebutuhan pencarian, filter, serta pagination.
2. **Implementasi pencarian:** menambahkan parameter pencarian `q` untuk mencari kode atau nama Course.
3. **Implementasi filter:** menambahkan parameter `status` untuk membatasi data berdasarkan status Course.
4. **Implementasi pagination:** menggunakan pagination dengan batas 10 data per halaman.
5. **Pemeliharaan query:** menggunakan `withQueryString()` agar parameter pencarian dan filter tetap terbawa ketika berpindah halaman.
6. **Pengujian:** menjalankan lima skenario fungsional melalui browser dan mencatat hasil aktual.

## 4. Hasil dan Pengujian

Pengujian dilakukan pada halaman daftar Course di aplikasi KursusKu.

| No. | Skenario | Hasil aktual | Status |
|---|---|---|---|
| 1 | Pencarian tanpa hasil | Empty state muncul | Pass |
| 2 | Pencarian satu hasil | Laravel Dasar ditemukan | Pass |
| 3 | Pagination lebih dari 10 data | Halaman pertama 10 data, halaman kedua 2 data untuk filter Open | Pass |
| 4 | Keyword mengandung spasi | Web Dasar ditemukan | Pass |
| 5 | Pencarian dan filter pada halaman kedua | Parameter pencarian dan filter tetap dipertahankan | Pass |

### 4.1 Pembahasan

Hasil pengujian menunjukkan pencarian dapat menemukan data berdasarkan kata kunci yang dimasukkan. Ketika tidak ditemukan data yang sesuai, halaman menampilkan pesan empty state.

Filter status dapat membatasi daftar Course sesuai status yang dipilih. Pagination membagi hasil menjadi beberapa halaman dengan batas 10 data per halaman. Penggunaan `withQueryString()` membantu mempertahankan parameter pencarian dan filter ketika pengguna berpindah halaman.

**Catatan:** Pengujian fallback tanpa JavaScript masih perlu dilengkapi dan hasilnya akan ditambahkan setelah pengujian dilakukan.

## 5. Kesimpulan Sementara

Berdasarkan lima skenario pengujian, fitur pencarian, filter status, dan pagination pada halaman Course berhasil berjalan sesuai hasil yang diharapkan. Fitur tersebut membantu pengguna menemukan data kursus dan menelusuri daftar Course secara lebih terstruktur.

## 6. Referensi Awal

1. Laravel Documentation. *Pagination*. https://laravel.com/docs/pagination
2. Laravel Documentation. *Database: Query Builder*. https://laravel.com/docs/queries
3. Laravel Documentation. *Requests*. https://laravel.com/docs/requests

**Catatan akademik:** Referensi dan metadata sumber penelitian tambahan perlu diperiksa kembali. Draft ini merupakan rancangan awal berdasarkan implementasi dan evidence praktikum, bukan artikel ilmiah final.