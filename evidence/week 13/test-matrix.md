# Test Matrix Praktikum 13 – KursusKu

**Project:** KursusKu  
**Materi:** Pagination, Searching, dan Filter Status  
**Tanggal pengujian:** 22 November 2026

| No. | Skenario | Input | Expected Result | Actual Result | Status |
|---|---|---|---|---|---|
| 1 | Pencarian tanpa hasil | `q=XYZTIDAKADA` | Empty state ditampilkan | Pesan empty state muncul ketika tidak ada data yang cocok | Pass |
| 2 | Pencarian satu hasil | `q=Laravel Dasar` | Satu record ditemukan | Course Laravel Dasar (LRV-101) ditemukan | Pass |
| 3 | Pagination lebih dari 10 data | `status=open` | Data dibagi menjadi beberapa halaman, maksimal 10 item per halaman | Halaman pertama menampilkan 10 data dan halaman kedua menampilkan 2 data | Pass |
| 4 | Keyword mengandung spasi | `q=Web Dasar` | Keyword terbaca dan hasil yang sesuai ditemukan | Web Dasar berhasil ditemukan | Pass |
| 5 | Kombinasi pencarian, filter, dan halaman | `q=a&status=open&page=2` | Query pencarian dan filter tetap dipertahankan pada halaman kedua | Pencarian dan filter tetap dipertahankan saat membuka halaman kedua | Pass |

## Kesimpulan

Berdasarkan lima skenario pengujian yang dilakukan, fitur pencarian, filter status, empty state, dan pagination pada halaman Course berhasil berjalan sesuai hasil yang diharapkan.

**Catatan:** Pengujian fallback tanpa JavaScript perlu dicatat secara terpisah sebelum seluruh checklist Praktikum 13 dinyatakan selesai.