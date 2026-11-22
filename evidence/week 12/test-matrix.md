# Test Matrix Praktikum 12
## Relasi Database dan Enrollment — KursusKu

| No. | Skenario Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|
| 1 | Menjalankan migration Participants | Tabel participants berhasil dibuat | Migration berhasil dijalankan | PASS |
| 2 | Menjalankan migration Enrollments | Tabel enrollments berhasil dibuat | Migration berhasil dijalankan | PASS |
| 3 | Memeriksa foreign key course_id | Terhubung ke courses.id dengan ON DELETE CASCADE | Foreign key ditemukan dan aturan CASCADE sesuai | PASS |
| 4 | Memeriksa foreign key participant_id | Terhubung ke participants.id dengan ON DELETE CASCADE | Foreign key ditemukan dan aturan CASCADE sesuai | PASS |
| 5 | Memeriksa unique pasangan peserta dan kursus | Kombinasi participant_id dan course_id tidak boleh duplikat | Unique composite index ditemukan | PASS |
| 6 | Membuka form Enrollment | Form menampilkan pilihan peserta dan kursus | Form berhasil ditampilkan | PASS |
| 7 | Mengambil data peserta | Dropdown menampilkan data peserta dari database | Alya Rahma, Bima Putra, dan Citra Nabila tampil | PASS |
| 8 | Mengambil data kursus | Dropdown hanya menampilkan kursus berstatus open | Daftar kursus berstatus open tampil | PASS |
| 9 | Menyimpan Enrollment | Data pendaftaran berhasil disimpan | Pendaftaran berhasil dan tampil di daftar Enrollment | PASS |
| 10 | Menguji pendaftaran ganda | Peserta yang sama tidak dapat mendaftar dua kali pada kursus yang sama | Validasi pendaftaran ganda diuji | PASS |
| 11 | Menghapus Course | Enrollment terkait ikut terhapus, Participant tetap ada | Enrollment menjadi 0 dan Participant tetap 1 | PASS |
| 12 | Menghapus Participant | Enrollment terkait ikut terhapus | Enrollment menjadi 0 dan Participant menjadi 0 | PASS |
| 13 | Membersihkan data pengujian | Data kursus sementara berhasil dihapus | Dua kursus uji berhasil dihapus dan jumlah data tersisa 0 | PASS |

## Kesimpulan

Berdasarkan pengujian yang telah dilakukan, fitur relasi database, pendaftaran Enrollment, validasi pendaftaran ganda, dan Cascade Delete pada proyek KursusKu berhasil diuji.

Seluruh skenario pengujian yang tercantum dalam tabel menunjukkan hasil sesuai dengan yang diharapkan.