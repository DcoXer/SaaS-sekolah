# Audit browser sistem sekolah

Target lokal `school-management.test`, 22 November 2026. Playwright memakai lima sesi akun demo independen. Prioritas tinggi berarti pekerjaan utama pengguna terhenti atau hasil resmi yang ditampilkan keliru.

| Prioritas | Jalur pengguna | Hasil aktual dan hasil yang diharapkan |
|---|---|---|
| Tinggi | Wali Rizky → Rapor → Semester 1 | Enam mapel tampil dengan nilai dan predikat “—”. Respons halaman memuat angka KI-3 dan KI-4, termasuk 62,5 dan 67,3 untuk PAI. Tabel perlu menampilkan nilai pada aspek yang sesuai. Lihat `resources/js/Pages/Siswa/ReportCard/Show.vue:118` dan `app/Services/ReportCardService.php:163`. |
| Tinggi | Guru wali 1A → Raport → baris Draft | Dua draf hanya menyediakan Catatan dan Export PDF. Guru perlu aksi Ajukan ke Kamad untuk memindahkan draf ke antrean persetujuan. Route submit sudah tersedia. Lihat `resources/js/Pages/Guru/ReportCard/Index.vue`. |
| Tinggi | Publik → verifikasi rapor | Pengujian dengan kode yang tidak ada menghasilkan HTTP 500. Vite menyebut `Public/ReportCardVerify.vue` hilang. Halaman perlu memberi hasil verifikasi atau pesan kode tidak ditemukan. Kode valid belum dipindai. |
| Sedang | Operator → /operator/teacher-subjects | HTTP 500. Vite menyebut `Operator/TeacherSubject/Index.vue` hilang. Halaman penugasan lewat detail kelas merupakan jalur tersendiri. |
| Sedang | Guru → Export PDF pada baris Draft | HTTP 403 dengan pesan bahwa rapor harus disetujui. Sembunyikan atau nonaktifkan aksi dengan alasan pada baris tersebut. |
| Sedang | Kamad → Raport → kelas dengan rapor menunggu | Layar menampilkan hitungan per status serta Generate dan Setujui Semua. Kamad perlu bisa membaca rapor individu sebelum menyetujui kelas. |
| Sedang | Wali → Surat → Notifikasi | Isi pemberitahuan memiliki tinggi 140 px dan dipotong di 60 px. Di area utama hanya tersedia Minta Surat dan dua tombol tab. Tambahkan cara membaca isi penuh dan menandai surat sudah dibaca. |
| Sedang | Wali → rapor disetujui | Notifikasi persetujuan dalam controller mengarahkan siswa mengunduh rapor. Di halaman detail yang diuji hanya ada Kembali. Teks tanggal publikasi juga tampil “Dipublish pada -”. |

## Cakupan dan bukti pembanding

- Login kelima role berhasil. Semua tujuan menu yang diperiksa memberi HTTP 200 dan merender isi. Ada 20 kunjungan operator, 8 Kamad, 6 TU, 5 guru dan 5 siswa, termasuk halaman profil yang sama untuk tiap role.
- Operator menambahkan mapel sintetis. Jumlah naik dari 9 ke 10, lalu mapel dihapus lewat dialog konfirmasi. Setelah reload nama uji sudah hilang.
- TU memilih Kurang Bayar. Daftar yang tadinya mencakup 30 siswa menyisakan dua siswa, masing-masing memiliki tagihan parsial.
- PPDB operator menampilkan pengaturan belum dibuat. Halaman publik menunjukkan pendaftaran sedang tutup. Form mencoba mengambil data wilayah dan browser mencatat Failed to fetch. Pengisian formulir pada periode terbuka belum diverifikasi di instalasi ini.
- Halaman utama berhasil dirender pada pengamatan awal. Pemeriksaan cepat yang mengambil teks sebelum Vue selesai merender tidak dipakai sebagai bukti halaman rusak.

## Temuan dari kode yang masih perlu uji transaksi

| Alur | Risiko dan lokasi |
|---|---|
| SPP bulanan | Service mengurai hasil firstOrCreate sebagai pasangan model dan penanda baru. Eloquent mengembalikan model. Daftar jenis baru untuk pembuatan invoice dapat kosong. `app/Services/PaymentTypeService.php:68` |
| PPDB ke tahun ajaran baru | PPDB memakai male/female sedangkan siswa memakai L/P. Konversi menyalin nilai langsung dalam transaksi aktivasi. `app/Services/AcademicYearService.php:74` |
| Tagihan masuk PPDB | Konversi memindahkan student_id, tetapi mempertahankan tahun tagihan lama. Daftar PPDB menyaring student_id kosong dan portal siswa menyaring tahun aktif. `app/Services/AcademicYearService.php:93` |
| Rapor resmi | Nilai untuk tampilan dan ekspor dirakit ulang dari nilai aktif. Perubahan nilai setelah persetujuan dapat mengubah isi rapor. `app/Services/ReportCardService.php:121` |
| Kontak wali | Form meminta nomor wali, tetapi pemetaan data create/update siswa mengabaikannya. Pengingat SPP melewati siswa tanpa nomor. `app/Services/StudentService.php`, `app/Jobs/SendSppReminderJob.php` |
| Rekap honor | Kelengkapan membandingkan jumlah record dengan jumlah hari kerja. Absensi akhir pekan dapat menutupi hari kerja yang kosong. `app/Services/TeacherAttendanceService.php:112` |
| Ekspor keuangan | Penyusun laporan mengakses nama jenis pembayaran, sedangkan invoice PPDB dapat memiliki payment_type_id kosong. `app/Services/FinancialReportService.php:42` |

Pengujian browser ini mencakup navigasi kelima role dan interaksi yang tercantum. Transaksi Midtrans, pengiriman WhatsApp, pergantian tahun, pembayaran honor, seluruh kombinasi formulir, impor berkas dan persetujuan massal belum terbukti end-to-end.
