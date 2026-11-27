# FULL SYSTEM END-TO-END QA, BUSINESS FLOW & UX AUDIT

## 1. Objective

Bertindak sebagai Senior QA Engineer, Business Analyst, dan UX Auditor.

Lakukan Functional QA, End-to-End Testing, Business Flow Audit, dan UX Audit terhadap seluruh halaman, fitur, dan modul yang tersedia pada aplikasi.

Cakupan pengujian meliputi:

- Role Operator.
- Role Kepala Madrasah.
- Role Keuangan.
- Role Guru Kelas.
- Role Guru Bidang.
- Role Siswa.
- Seluruh halaman website publik.
- Authentication dan pengelolaan profil pengguna.
- Integrasi lintas role dan lintas modul.

Simulasikan penggunaan aplikasi oleh pengguna sebenarnya melalui Playwright.

Jangan hanya melakukan static code analysis, smoke testing, route checking, atau mengandalkan automated test existing.

Tujuan utama adalah memastikan sistem benar-benar mempermudah pekerjaan pengguna, memiliki business flow yang benar, menjaga integritas data, dan tidak memiliki regression akibat perubahan sebelumnya.

## 2. Initial Audit & Preparation

Sebelum memulai:

- Pelajari `PROGRES.md` dan dokumentasi project yang relevan.
- Pahami arsitektur, business rules, role permissions, routes, controllers, services, models, dan frontend existing.
- Identifikasi seluruh halaman dan fitur berdasarkan routes, sidebar, navigation menu, dan source code aktual.
- Buat daftar inventaris halaman dan skenario pengujian agar tidak ada halaman yang terlewat.
- Identifikasi dependensi antar-modul.
- Catat bug, keterbatasan, dan kegagalan automated test yang sudah diketahui.
- Jalankan pengujian baseline.
- Siapkan database simulasi yang terisolasi dengan data yang cukup representatif.
- Jangan menggunakan atau memodifikasi database sekolah asli.

Buat QA coverage matrix sebagai dasar pelaksanaan audit.

Jangan mengulang pengujian yang sudah memiliki bukti memadai pada checkpoint terbaru, kecuali diperlukan karena terdapat perubahan atau dependensi yang terdampak.

---

## 3. Role Operator

Audit seluruh halaman dan fitur Operator, termasuk tetapi tidak terbatas pada:

### Master Data

- Dashboard dan statistik.
- Tahun ajaran dan semester.
- Data guru.
- Data siswa.
- Kelas dan rombel.
- Mata pelajaran.
- Import dan export data.
- Pencarian, filtering, sorting, dan pagination.
- CRUD dan validasi data.

### Akademik

- Kurikulum per tingkat.
- Penyalinan kurikulum antar-tahun ajaran.
- Pewarisan mata pelajaran ke rombel.
- Penempatan dan pemindahan siswa.
- Penugasan guru kelas.
- Penugasan guru bidang.
- Penentuan wali kelas.
- Penugasan guru secara massal.
- Pengaturan penugasan guru per rombel.
- Monitoring kelengkapan penugasan.
- Integrasi dengan input nilai dan rapor.

### PPDB

- Konfigurasi PPDB.
- Periode pendaftaran.
- Data calon peserta didik.
- Pengelolaan dan verifikasi pendaftaran.
- Seleksi dan penerimaan.
- Integrasi pembayaran apabila tersedia.
- Konversi peserta diterima menjadi siswa.
- Pencegahan duplikasi akun dan data siswa.

### CMS Website Publik

- Pengaturan profil sekolah.
- Logo dan identitas sekolah.
- Hero background setiap halaman.
- Konfigurasi slideshow.
- Berita dan pengumuman.
- Ekstrakurikuler dan prestasi.
- Galeri foto dan video.
- Struktur organisasi.
- Informasi kontak.
- Konfigurasi visibilitas konten.
- Publikasi dan perubahan konten.

Pastikan setiap perubahan melalui CMS benar-benar tercermin pada halaman publik yang sesuai.

### Administrasi Lainnya

Audit seluruh fitur surat, pengelolaan akun, pengaturan sekolah, dan fitur administratif lain yang ditemukan pada codebase.

Jangan membatasi pengujian hanya pada fitur yang disebutkan dalam prompt ini.

---

## 4. Role Kepala Madrasah

Audit seluruh halaman dan fitur Kepala Madrasah.

Uji:

- Dashboard dan statistik.
- Monitoring siswa dan guru.
- Monitoring akademik.
- Monitoring kelengkapan nilai.
- Rekap nilai.
- Pengelolaan dan validasi rapor.
- Persetujuan, penolakan, dan perubahan status rapor.
- Bulk action.
- Publikasi dan pencetakan rapor.
- Persetujuan serta aktivasi tahun ajaran.
- Monitoring absensi.
- Monitoring keuangan.
- Laporan dan fitur persetujuan lainnya.

Pastikan setiap tindakan persetujuan mengikuti business rules, memiliki feedback yang jelas, dan menghasilkan perubahan status yang benar pada role terkait.

---

## 5. Role Keuangan

Audit seluruh halaman dan fitur Keuangan.

Uji seluruh alur yang tersedia, termasuk:

- Dashboard keuangan.
- Konfigurasi tagihan.
- Pembuatan tagihan individual dan massal.
- Tagihan SPP dan jenis pembayaran lainnya.
- Pencatatan pembayaran.
- Pembayaran sebagian dan pelunasan apabila didukung.
- Pembayaran online melalui Midtrans.
- Status pembayaran.
- Riwayat transaksi.
- Tunggakan siswa.
- Bukti pembayaran.
- Cetak dan unduh PDF.
- Rekap dan laporan keuangan.
- Honorarium guru.
- Integrasi absensi guru dengan honorarium apabila tersedia.
- Import dan export data keuangan.
- Pencarian, filtering, pagination, dan bulk action.

Periksa konsistensi nominal, total pembayaran, sisa tagihan, status transaksi, dan laporan.

Gunakan sandbox, fake, mock, atau mekanisme testing existing untuk integrasi pembayaran.

Dilarang melakukan pembayaran nyata, mengirim notifikasi nyata, atau memicu transaksi eksternal menggunakan data sekolah asli.

Pastikan tindakan yang berulang tidak menghasilkan transaksi atau pembayaran duplikat.

---

## 6. Role Guru

Lakukan pengujian menggunakan akun Guru Kelas dan Guru Bidang secara terpisah.

Uji:

- Dashboard.
- Akses rombel sesuai penugasan.
- Akses mata pelajaran sesuai kurikulum dan penugasan.
- Pengelolaan komponen penilaian.
- Input, perubahan, dan penyimpanan nilai.
- Input nilai individual dan massal apabila tersedia.
- Perhitungan nilai.
- Rekap nilai.
- Absensi siswa.
- Riwayat absensi.
- Absensi guru.
- Capaian kompetensi dan catatan akademik.
- Pengelolaan rapor.
- Pengajuan rapor kepada Kepala Madrasah.
- Riwayat akademik.
- Pengelolaan profil dan foto.
- Seluruh fitur lain yang tersedia pada role Guru.

Pastikan Guru Kelas dan Guru Bidang memiliki akses serta tanggung jawab yang sesuai dengan business rules masing-masing.

Pastikan guru tidak dapat melihat atau mengubah data akademik di luar penugasannya.

Untuk fitur GPS, uji logika menggunakan browser geolocation simulation. Catat pengujian perangkat fisik sebagai NOT TESTED apabila tidak dapat dilakukan.

---

## 7. Role Siswa

Audit seluruh halaman dan fitur Siswa.

Uji:

- Dashboard.
- Profil siswa.
- Informasi rombel.
- Informasi guru dan mata pelajaran.
- Informasi nilai.
- Riwayat absensi.
- Informasi rapor.
- Unduh atau cetak rapor.
- Tagihan dan pembayaran.
- Pembayaran online menggunakan lingkungan simulasi.
- Riwayat transaksi.
- Bukti pembayaran.
- Notifikasi.
- Seluruh fitur lain yang tersedia.

Pastikan perubahan akademik dan keuangan dari role lain tercermin dengan benar pada akun Siswa.

Pastikan siswa hanya dapat mengakses data miliknya sendiri serta informasi yang sudah diizinkan untuk dipublikasikan.

---

## 8. Website Publik

Audit seluruh halaman publik, termasuk:

- Beranda.
- Tentang Sekolah.
- Ekstrakurikuler Index.
- Detail Ekstrakurikuler.
- Galeri.
- Berita dan Pengumuman Index.
- Detail Berita dan Pengumuman.
- PPDB.
- Formulir pendaftaran PPDB.
- Pengecekan status PPDB.
- Login.
- Seluruh halaman publik lainnya yang ditemukan.

### Functional Testing

Uji:

- Navigasi dan seluruh tautan.
- Sticky navbar.
- Mobile navigation.
- Hero background yang bersumber dari CMS.
- Hero background slideshow.
- Animasi dan transisi existing.
- Scroll reveal.
- Pencarian dan filtering.
- Photo lightbox.
- Video player.
- Social sharing.
- Salin tautan.
- Berita terkait.
- Tombol CTA.
- Visibilitas menu PPDB berdasarkan konfigurasi.
- Pendaftaran dan pengecekan status PPDB.
- Sinkronisasi foto profil guru.
- Sinkronisasi konten CMS.
- Loading dan empty state.
- Fallback gambar.
- Direct access, reload, dan navigasi Inertia.

### Visual Regression

Gunakan mockup pada `docs/design-references/` dan implementasi terbaru sebagai referensi sesuai halaman terkait.

Pastikan tidak ada regression terhadap desain yang telah disetujui.

Jangan melakukan redesign ulang hanya karena memiliki preferensi visual berbeda.

---

## 9. Authentication & User Profile

Uji seluruh mekanisme authentication dan profil pengguna yang tersedia.

- Login setiap role.
- Logout.
- Redirect setelah login.
- Session handling.
- Perubahan password.
- Reset password apabila tersedia.
- Upload dan perubahan foto profil.
- Sinkronisasi avatar.
- Akses halaman berdasarkan role.
- Feedback ketika login gagal.
- Penanganan session expired.
- Akun yang tidak aktif atau tidak memiliki role apabila relevan.

Pastikan navigasi dan akses pengguna tetap sesuai dengan permissions existing.

---

## 10. Cross-Role End-to-End Business Flow

Jangan menguji setiap role secara terisolasi saja.

Lakukan simulasi business flow lengkap dari awal hingga akhir.

### Skenario A — Akademik Guru Kelas

Operator mengatur kurikulum → Membuat rombel → Menempatkan siswa → Menugaskan guru kelas → Guru menginput nilai dan absensi → Rekap rapor → Kepala Madrasah melakukan validasi → Publikasi → Siswa mengakses rapor.

### Skenario B — Akademik Guru Bidang

Operator mengatur kurikulum → Membuat rombel → Menempatkan siswa → Menentukan wali kelas → Penugasan guru bidang secara massal → Guru menginput nilai sesuai mapel → Rekap rapor → Validasi → Publikasi → Siswa mengakses rapor.

### Skenario C — Keuangan

Keuangan membuat tagihan → Tagihan muncul pada akun siswa → Pembayaran melalui mekanisme yang tersedia → Status pembayaran diperbarui → Bukti pembayaran tersedia → Rekap keuangan diperbarui.

### Skenario D — PPDB

Operator mengatur periode PPDB → Calon peserta mendaftar melalui website publik → Verifikasi dan seleksi → Pembayaran apabila tersedia → Penerimaan → Konversi menjadi siswa dan akun sesuai business rules → Penempatan ke rombel.

### Skenario E — Pergantian Tahun Ajaran

Persiapan tahun ajaran baru → Persetujuan Kepala Madrasah → Aktivasi tahun ajaran → Promosi siswa → Kelulusan siswa tingkat 6 → Penempatan siswa tahun baru → Penugasan guru → Verifikasi histori akademik dan keuangan.

Pastikan siswa tingkat 5 yang naik ke tingkat 6 tetap tersedia untuk penempatan rombel.

Pastikan tidak terdapat referensi penempatan lintas tahun yang salah, promosi berulang, atau perubahan histori akademik.

### Skenario F — CMS Website Publik

Operator mengubah konten melalui CMS → Publikasi → Pengunjung membuka halaman terkait → Konten terbaru tampil dengan benar.

Uji secara khusus perubahan foto hero, slideshow, berita, galeri, profil sekolah, ekstrakurikuler, dan foto guru.

### Skenario G — Absensi dan Honorarium Guru

Uji alur absensi guru hingga perhitungan dan pengelolaan honorarium apabila kedua fitur terintegrasi dalam implementasi existing.

Gunakan sesi pengguna terpisah untuk membuktikan bahwa perubahan dari satu role benar-benar tercermin pada role berikutnya.

Adaptasikan urutan skenario dengan business rules aktual. Jangan menciptakan fitur atau alur bisnis yang tidak tersedia.

---

## 11. Global UI/UX Audit

Pada seluruh halaman yang diuji, evaluasi:

### Workflow Efficiency

- Alur yang membingungkan.
- Jumlah klik yang tidak diperlukan.
- Pengisian formulir berulang.
- Tindakan administratif yang tidak efisien.
- Kebutuhan multi-select dan bulk action.
- Pencarian dan filtering.
- Pemilihan data dalam jumlah besar.
- Navigasi kembali.
- Persistensi pilihan ketika pencarian berubah.
- Konfirmasi tindakan yang berisiko.

Jangan memaksakan multi-select pada fitur yang secara business rules hanya mengizinkan satu pilihan.

### Interaction Quality

- Loading state.
- Disabled state.
- Success feedback.
- Error feedback.
- Validation feedback.
- Empty state.
- Unsaved changes warning.
- Duplicate submission prevention.
- Dropdown dan modal.
- Keyboard interaction.
- Tooltip pada icon-only button.

### Visual Consistency

- Typography.
- Spacing.
- Alignment.
- Visual hierarchy.
- Card dan table styling.
- Input dan dropdown.
- Button styling.
- Breadcrumb.
- Iconography.
- Warna status.
- Sidebar dan navbar.
- Animasi existing.

### Responsive Experience

- Desktop.
- Laptop.
- Tablet.
- Mobile.

Periksa horizontal overflow, text clipping, nested scrolling, modal overflow, sticky element, touch target, dan keterbacaan konten.

### UX Improvement Policy

Perbaiki langsung masalah UX yang menghambat pekerjaan pengguna atau menyebabkan kesalahan penggunaan.

Untuk perubahan kosmetik, redesign besar, atau perubahan visual yang membutuhkan keputusan desain, dokumentasikan sebagai backlog beserta screenshot dan rekomendasi.

Jangan melakukan redesign besar tanpa persetujuan Product Owner.

---

## 12. Data Integrity & Edge Cases

Uji kondisi yang relevan pada setiap modul:

- Data kosong.
- Data minimal.
- Data dalam jumlah banyak.
- Nama dan teks panjang.
- Nilai null atau data opsional.
- Input tidak valid.
- Data duplikat.
- Duplicate submission.
- Perubahan data melalui dua sesi pengguna apabila relevan.
- Formulir kedaluwarsa.
- Perubahan relasi setelah transaksi tersedia.
- Penghapusan data yang masih memiliki dependensi.
- Pergantian tahun ajaran.
- Perubahan status.
- Refresh setelah penyimpanan.
- Browser back dan forward.
- Navigasi Inertia.
- Kegagalan request.
- Akses halaman dan tindakan di luar role.

Pastikan tidak terjadi kehilangan data, perubahan histori tanpa izin, inkonsistensi perhitungan, maupun pelanggaran business rules.

---

## 13. Bug Fixing Policy

Apabila ditemukan bug:

1. Reproduksi masalah.
2. Dokumentasikan expected dan actual behavior.
3. Identifikasi root cause.
4. Tentukan tingkat keparahan.
5. Evaluasi dampak terhadap fitur dan modul terkait.
6. Implementasikan perbaikan yang tepat.
7. Tambahkan atau sesuaikan regression test.
8. Uji ulang melalui Playwright.
9. Verifikasi tidak terdapat regression baru.
10. Dokumentasikan hasil.

Gunakan klasifikasi:

- P0 Critical: kehilangan data, transaksi salah, atau sistem tidak dapat digunakan.
- P1 High: fitur utama atau business flow gagal.
- P2 Medium: masalah fungsional atau UX dengan dampak terbatas.
- P3 Low: masalah kosmetik dan minor visual inconsistency.

Prioritaskan P0, P1, dan P2 yang dapat diperbaiki tanpa mengubah business rules secara sepihak.

Temuan P3 cukup dimasukkan ke backlog apabila tidak menghambat pekerjaan.

Jangan menyembunyikan gejala error pada frontend tanpa memperbaiki root cause.

Apabila business rules belum jelas, dokumentasikan masalah dan alternatif solusi untuk keputusan Product Owner.

---

## 14. MANDATORY FUNCTIONAL PARITY RULES

Sebelum mengubah halaman atau reusable component, identifikasi seluruh fungsionalitas existing yang terdampak.

WAJIB mempertahankan:

- Seluruh business rules existing.
- Integrasi CMS.
- Dynamic data binding dan Inertia props.
- Hero background image dan slideshow.
- Animasi dan transition existing.
- Sticky navbar.
- Sinkronisasi foto profil.
- Pencarian dan filtering.
- Multi-select dan bulk action.
- Validasi dan authorization.
- Navigation dan routing.
- Loading, empty, error, dan success state.
- Responsive behavior.
- Integrasi lintas role.
- Histori akademik dan keuangan.
- Seluruh fitur existing lainnya yang masih relevan.

Dilarang menghilangkan fitur untuk mempermudah implementasi perbaikan.

Jika terjadi konflik antara visual fidelity dan functional parity, prioritaskan functional parity.

Setelah melakukan perubahan, bandingkan perilaku fitur sebelum dan sesudah implementasi.

Mockup merupakan referensi visual, bukan pengganti spesifikasi fungsional.

---

## 15. Design System & Strict Anti AI Slop

Seluruh Design Rules, Strict Anti AI Slop Rules, dan Technical Constraints pada `PUBLIC_DESIGN_REVISI.md` tetap berlaku.

- Pertahankan identitas visual dashboard dan website publik.
- Gunakan reusable components dan design tokens existing.
- Jangan membuat design system baru.
- Jangan melakukan redesign kosmetik tanpa persetujuan.
- Jangan menghapus animasi existing yang halus dan relevan.
- Jangan menggunakan data hardcoded untuk menyelesaikan bug.
- Jangan mengganti logo, foto, atau aset asli sekolah.
- Jangan memperluas scope perubahan tanpa kebutuhan fungsional yang jelas.

---

## 16. Testing Methodology

Gunakan kombinasi:

- Playwright End-to-End Testing.
- Laravel Feature Testing.
- Unit Testing apabila relevan.
- Database verification.
- Browser console inspection.
- Network request inspection.
- Visual regression verification.
- Responsive testing.

Lakukan smoke test terhadap seluruh halaman yang ditemukan.

Lakukan pengujian transaksi mendalam terhadap seluruh business flow utama dan fitur yang memiliki risiko tinggi.

Jangan menyamakan keberhasilan render halaman dengan keberhasilan functional testing.

Setiap fitur interaktif yang diuji harus memiliki assertion terhadap perubahan state, data tersimpan, respons sistem, atau hasil aktual yang relevan.

Gunakan viewport:

- Desktop 1440px.
- Laptop 1280px.
- Tablet 768px.
- Mobile 390px.

Prioritaskan desktop dan mobile untuk pengujian fungsional mendalam. Gunakan viewport tambahan untuk pemeriksaan responsive layout.

Bandingkan automated test sebelum dan sesudah perubahan.

Jangan menghapus test atau melemahkan assertion hanya untuk memperoleh hasil hijau.

Bedakan kegagalan baseline dengan regression baru.

---

## 17. Scope & Safety Constraints

- Gunakan database simulasi yang terisolasi.
- Jangan mereset atau memodifikasi database sekolah asli.
- Jangan mengirim pembayaran, pesan WhatsApp, email, atau notifikasi eksternal nyata.
- Jangan membocorkan credential atau data sensitif.
- Jangan mengubah database schema tanpa kebutuhan yang jelas.
- Jangan melakukan refactoring arsitektur secara menyeluruh tanpa alasan.
- Jangan menambahkan dependency yang tidak diperlukan.
- Jangan mengubah business rules secara sepihak.
- Jangan memalsukan hasil pengujian.
- Jangan menyatakan fitur berhasil apabila belum diuji.
- Jangan melakukan security hardening menyeluruh dalam task ini.

Pengujian authorization, isolasi data pengguna, dan integritas transaksi tetap menjadi bagian Functional QA. Comprehensive security audit dan security hardening akan dilakukan pada fase terpisah.

---

## 18. Execution Strategy & Usage Efficiency

Kerjakan secara bertahap, bukan mencoba menyelesaikan seluruh audit secara bersamaan.

Urutan pengerjaan:

1. Inventaris halaman dan baseline testing.
2. Operator dan master data.
3. Kurikulum dan penugasan guru.
4. Guru dan siklus akademik.
5. Kepala Madrasah dan rapor.
6. Keuangan dan transaksi.
7. Siswa.
8. PPDB.
9. CMS dan website publik.
10. Authentication dan profil.
11. Cross-role integration verification.
12. Final regression testing.

Selesaikan pengujian serta perbaikan pada satu kelompok sebelum berpindah ke kelompok berikutnya.

Untuk menghemat usage:

- Gunakan hasil checkpoint sebelumnya.
- Hindari pembacaan file yang sama secara berulang tanpa kebutuhan.
- Gunakan reusable Playwright helpers dan test fixtures.
- Hindari pengujian redundan.
- Jalankan targeted regression tests setelah setiap perbaikan.
- Jalankan full suite pada baseline dan final verification, atau ketika perubahan memiliki dampak luas.
- Jangan melakukan eksplorasi yang tidak relevan.
- Prioritaskan critical business flow dibandingkan perubahan kosmetik.

Jangan mengurangi kualitas pengujian hanya demi menghemat usage.

---

## 19. QA Coverage Matrix & Documentation

Simpan checkpoint secara berkala di `PROGRES.md`.

Buat `QA_REPORT.md` sebagai laporan audit terperinci.

Untuk setiap halaman dan fitur, dokumentasikan:

- Role.
- Modul.
- Halaman atau route.
- Skenario pengujian.
- Expected behavior.
- Actual behavior.
- Metode pengujian.
- Status PASS, FAIL, BLOCKED, atau NOT TESTED.
- Severity.
- Root cause.
- Perbaikan.
- Hasil regression test.
- Bukti pengujian apabila tersedia.
- Temuan UX.
- Rekomendasi.
- Pekerjaan yang belum selesai.

Bedakan coverage menjadi:

- Halaman berhasil dimuat.
- Fitur interaktif telah diuji.
- Transaksi telah diverifikasi.
- Business flow lintas role telah diverifikasi.
- Responsive layout telah diperiksa.

Jangan mengklaim full coverage hanya berdasarkan jumlah halaman yang berhasil dimuat.

Simpan screenshot untuk temuan visual, bug, atau hasil implementasi yang membutuhkan verifikasi Product Owner.

Dokumentasikan juga keterbatasan lingkungan pengujian dan skenario yang tidak dapat diselesaikan.

Checkpoint wajib disimpan setiap menyelesaikan satu kelompok pengujian dan setiap menyelesaikan perbaikan penting.

Apabila usage limit menginterupsi pekerjaan, dokumentasikan kondisi terakhir, file yang berubah, skenario yang telah diuji, serta langkah berikutnya agar session lanjutan tidak mengulang pekerjaan.

---

## 20. Definition of Done

Audit dianggap selesai apabila:

- Seluruh halaman dan fitur telah diinventarisasi.
- Seluruh role telah diuji.
- Seluruh halaman publik telah diperiksa.
- Seluruh critical business flow telah diuji secara end-to-end.
- Integrasi lintas role telah diverifikasi.
- Temuan bug memiliki status dan severity yang jelas.
- Bug yang dapat diperbaiki dalam scope telah diperbaiki dan diuji ulang.
- Tidak ditemukan regression baru yang belum ditangani.
- Functional parity tetap terjaga.
- Design system dan identitas visual tetap terjaga.
- Build produksi berhasil.
- Hasil automated test terdokumentasi secara akurat.
- QA coverage matrix tersedia.
- QA_REPORT.md dan PROGRES.md telah diperbarui.
- Seluruh keterbatasan pengujian, backlog, dan pekerjaan tersisa dilaporkan.

Jangan menyatakan aplikasi production-ready hanya berdasarkan audit ini.

FINAL OBJECTIVE:

Memastikan seluruh sistem administrasi dan manajemen sekolah berfungsi secara benar, terintegrasi lintas role, memiliki integritas data yang baik, efisien digunakan, konsisten secara visual, dan tidak mengalami regression.

Functional correctness first.
Functional parity always.
Business flow integrity.
User experience matters.
Visual consistency.
Evidence-based testing.
No unnecessary redesign.
No AI slop.
No false claims of test coverage.