# AI Log Praktikum 12
## Relasi Database dan Enrollment — KursusKu

Dokumentasi ini mencatat penggunaan AI sebagai alat bantu selama pengerjaan Praktikum 12 pada proyek Laravel KursusKu.

| No. | Aktivitas | Pertanyaan atau Bantuan AI | Hasil Penerapan |
|---|---|---|---|
| 1 | Pembuatan migration Participants | Meminta panduan membuat tabel participants dengan kolom name, email, dan phone | Migration berhasil dibuat dan dijalankan |
| 2 | Pembuatan migration Enrollments | Meminta bantuan membuat tabel enrollments dengan foreign key dan unique constraint | Tabel enrollments berhasil dibuat |
| 3 | Pemeriksaan foreign key | Meminta bantuan memeriksa relasi course_id dan participant_id serta aturan ON DELETE CASCADE | Kedua foreign key berhasil diverifikasi |
| 4 | Pembuatan model Participant | Meminta contoh relasi hasMany dan belongsToMany pada Laravel | Model Participant berhasil dibuat |
| 5 | Pembuatan model Enrollment | Meminta panduan membuat relasi belongsTo ke Participant dan Course | Model Enrollment berhasil dibuat |
| 6 | Pengembangan relasi Course | Meminta bantuan menambahkan relasi enrollments dan participants pada model Course | Relasi berhasil ditambahkan |
| 7 | Pembuatan EnrollmentController | Meminta panduan membuat method create dan store serta validasi pendaftaran ganda | Controller berhasil dibuat |
| 8 | Pembuatan form Enrollment | Meminta bantuan membuat tampilan form pendaftaran peserta dan kursus | Form berhasil ditampilkan di browser |
| 9 | Pembuatan halaman daftar Enrollment | Meminta bantuan membuat method index dan tampilan daftar pendaftaran | Data Enrollment berhasil ditampilkan |
| 10 | Pengujian validasi | Meminta panduan menguji pendaftaran peserta pada kursus yang sama | Validasi pendaftaran ganda diuji |
| 11 | Pengujian Cascade Delete | Meminta panduan menguji penghapusan Course dan Participant menggunakan Laravel Tinker | Kedua pengujian Cascade Delete berhasil |
| 12 | Penanganan error | Meminta bantuan mengatasi kode kursus duplikat dan batas panjang kolom code | Pengujian dilanjutkan menggunakan kode kursus yang sesuai |

## Kesimpulan

AI digunakan sebagai alat bantu untuk memahami relasi database Laravel, menyusun kode program, memperbaiki kesalahan, dan melakukan pengujian.

Seluruh kode dan saran yang diberikan AI diterapkan serta diperiksa kembali melalui terminal, database, dan browser.

AI berperan sebagai pendamping pembelajaran, sedangkan proses implementasi dan pengujian dilakukan pada proyek KursusKu.