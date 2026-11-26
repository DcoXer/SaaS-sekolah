# Catatan lanjut kerja · 23 November 2026

## Tahun ajaran

- Operator membuat pengajuan dan bisa mengoreksinya sebelum disetujui. Pengajuan yang belum dipakai bisa dibatalkan. Kepala Madrasah bisa meminta perbaikan dengan catatan.
- Persetujuan dan aktivasi merupakan dua tindakan terpisah. Aktivasi dilakukan selama periode baru berjalan dan setelah periode aktif sebelumnya berakhir. Kedua role mendapat penjelasan jika tahun yang masih aktif sudah melewati tanggal akhir.
- Pratinjau aktivasi menampilkan tahun yang akan ditutup, jumlah siswa naik tingkat, lulus, masuk dari PPDB, dan perlu penempatan rombel.
- Operator memilih tahun masuk untuk setiap periode PPDB. Periode lama yang belum terhubung perlu dipetakan oleh operator. Aktivasi hanya mengonversi pendaftar diterima untuk tahun tujuan.
- Saat pergantian tahun, siswa aktif tingkat 1 sampai 5 yang terdaftar di rombel tahun sebelumnya naik satu tingkat dan memulai tahun baru tanpa rombel. Penempatan awal mereka di tahun baru dilepas. Riwayat rombel lama tetap tersimpan. Siswa aktif tingkat 6 dari rombel tahun sebelumnya lulus.
- Operator menempatkan siswa yang sudah naik tingkat melalui menu Kelas.

## Verifikasi terakhir

- Suite tahun ajaran lulus dengan 27 tes dan 72 pemeriksaan. Build frontend berhasil.
- Playwright menguji peran Kamad dan operator menggunakan database SQLite terpisah. Ayu dan Bima dari 2A naik ke tingkat 3. Penempatan awal Ayu di 3A terlepas dan keduanya memulai tahun baru tanpa rombel. Setelah operator menempatkan Ayu ke 3B dan memuat ulang halaman, Ayu tercatat di 3B, Bima tetap tanpa rombel, dan riwayat 2A keduanya masih terlihat.
- Uji aktivasi tersebut memakai data simulasi. Data sekolah asli tidak digunakan untuk percobaan.

## Titik lanjut

Permintaan terakhir, yaitu uji browser untuk alur kenaikan tingkat tanpa rombel, sudah selesai. Belum ada tugas berikutnya yang ditentukan. Implementasi utama berada di `app/Services/AcademicYearService.php` dan pengujian regresinya di `tests/Unit/Services/AcademicYearServiceTest.php`.
