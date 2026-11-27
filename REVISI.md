# UI/UX REVISION & ACADEMIC INTERFACE POLISHING

## 1. Objective

Lakukan UI/UX polishing dan redesign secara terfokus pada tiga halaman berikut:

1. Tentang Sekolah (`/tentang`).
2. Penugasan Guru Index — Role Operator.
3. Pengaturan Penugasan Guru per Rombel — Role Operator.

Gunakan referensi visual berikut:

- `docs/design-references/teacher-assignment-index.png`
- `docs/design-references/teacher-assignment-detail.png`

Wajib inspeksi kedua mockup sebelum implementasi. Targetkan high visual fidelity terhadap referensi dengan tetap mempertahankan design system dashboard existing.

Seluruh Design Rules, Strict Anti AI Slop Rules, Technical Constraints, dan Accessibility Rules pada `PUBLIC_DESIGN_REVISI.md` tetap berlaku.

Functional parity wajib diprioritaskan sebelum visual fidelity.

---

## 2. Halaman Tentang Sekolah

### Temuan Manual QA

Section Tentang Kami, Kepala Madrasah, dan Sejarah Singkat memiliki ukuran dan bobot visual yang tidak seimbang. Card Kepala Madrasah terlalu pendek, sementara Sejarah Singkat memiliki konten yang lebih panjang.

### Kebutuhan Perbaikan

- Pertahankan layout tiga kolom pada desktop.
- Gunakan lebar kolom yang konsisten.
- Samakan tinggi box Tentang Kami dan Kepala Madrasah.
- Card Sejarah Singkat diperbolehkan memiliki tinggi lebih besar untuk mengakomodasi panjang konten.
- Jangan memaksakan ketiga card memiliki tinggi yang mengikuti card Sejarah Singkat.
- Gunakan tinggi adaptif berdasarkan konten, bukan fixed height yang berpotensi menyebabkan clipping.
- Gunakan background putih pada card Kepala Madrasah dengan subtle border dan soft shadow agar batas card terlihat jelas.
- Jika box Tentang Kami menggunakan background putih, berikan styling border dan shadow yang konsisten.
- Optimalkan posisi foto profil, nama, dan jabatan Kepala Madrasah agar komposisinya seimbang.
- Rapikan padding, spacing, alignment, dan typography pada ketiga kolom.
- Pada mobile, gunakan layout satu kolom dengan tinggi natural berdasarkan konten masing-masing.

### Batasan

- Jangan melakukan redesign ulang halaman Tentang Sekolah secara keseluruhan.
- Jangan mengubah hero section, statistik, visi dan misi, struktur organisasi, maupun kontak.
- Pertahankan integrasi CMS.
- Pertahankan hero background slideshow, animasi existing, sticky navbar, dan sinkronisasi foto profil.
- Jangan mengubah atau memotong konten aktual sekolah.

---

## 3. Halaman Penugasan Guru Index

### Design Reference

Gunakan `docs/design-references/teacher-assignment-index.png` sebagai visual blueprint utama.

Halaman existing secara fungsional sudah berjalan, tetapi penyajian informasi masih berupa plain text dan card rombel berukuran besar yang menyebabkan scrolling berlebihan.

Ubah penyajian menjadi compact management interface seperti mockup.

### A. Page Header

- Perbaiki breadcrumb menjadi Akademik / Penugasan Guru.
- Gunakan judul Penugasan Guru dan deskripsi singkat mengenai fungsi halaman.
- Tampilkan konteks tahun ajaran pada sisi kanan header.
- Gunakan mekanisme pemilihan tahun ajaran existing apabila tersedia.
- Jangan memperkenalkan akses perubahan data tahun ajaran arsip yang bertentangan dengan business rules.

### B. Summary Statistics

Tampilkan empat komponen ringkasan dalam satu baris pada desktop:

1. Total Rombel.
2. Penugasan Lengkap.
3. Penugasan Belum Lengkap.
4. Kelengkapan Keseluruhan.

Ketentuan:

- Gunakan compact statistic cards seperti mockup.
- Gunakan icon, label, dan angka utama dengan hierarchy yang jelas.
- Gunakan teal atau hijau untuk status lengkap.
- Gunakan amber untuk status belum lengkap.
- Gunakan progress bar pada Kelengkapan Keseluruhan.
- Seluruh statistik harus dihitung berdasarkan data aktual.
- Definisikan Kelengkapan Keseluruhan sebagai persentase rombel dengan penugasan lengkap terhadap total rombel.
- Jangan mencampurkan persentase kelengkapan rombel dengan persentase jumlah mata pelajaran yang telah ditugaskan.
- Tangani kondisi tanpa rombel dan tanpa kurikulum secara benar.
- Jangan hardcode angka dari mockup.

### C. Penugasan Guru Bidang Massal

Gunakan horizontal form card dengan soft teal surface seperti referensi.

Tampilkan:

- Judul Penugasan Guru Bidang (Massal).
- Deskripsi singkat.
- Dropdown Mata Pelajaran.
- Dropdown Guru Bidang.
- Multi-select Rombel.
- Tombol Tugaskan.

Ketentuan:

- Pertahankan mekanisme pemilihan satu mata pelajaran, satu guru bidang, dan beberapa rombel sekaligus.
- Gunakan reusable multi-select component yang telah tersedia.
- Tampilkan hanya rombel yang memenuhi business rules penugasan.
- Pertahankan pencarian, pilih semua, batalkan semua, dan indikator jumlah rombel terpilih apabila tersedia.
- Jangan mengubah multi-select menjadi single-select hanya karena bentuk dropdown pada mockup.
- Jangan menjadikan pemilihan rombel opsional apabila business rules existing mengharuskannya.
- Pastikan kondisi disabled dan enabled tombol mengikuti validasi aktual.
- Pertahankan feedback setelah penyimpanan.
- Cegah duplicate submission.
- Jangan menimpa penugasan existing tanpa tindakan pengguna yang jelas.

### D. Daftar Rombel — Toolbar

Ikuti mockup revisi terakhir.

Susunan toolbar desktop dari kiri ke kanan:

1. Judul Daftar Rombel.
2. Input pencarian rombel di bagian tengah.
3. Dropdown Filter Rombel di pojok kanan.

Ketentuan:

- Jangan menggunakan segmented filter tingkat kelas yang memanjang secara horizontal.
- Gunakan dropdown filter yang compact.
- Sediakan opsi Semua Tingkat dan Tingkat 1–6.
- Filter status penugasan dapat disediakan apabila relevan tanpa membuat toolbar terlalu kompleks.
- Pastikan pencarian dan filtering dapat digunakan bersamaan.
- Gunakan reusable search input dan dropdown existing.
- Pertahankan alignment, tinggi input, border radius, dan spacing yang konsisten.
- Pada mobile, susun toolbar secara adaptif tanpa horizontal overflow.

### E. Daftar Rombel — Structured Table

Ganti card rombel full-width dan plain text list dengan structured table seperti mockup.

Kolom:

1. Rombel.
2. Wali Kelas / Guru Kelas.
3. Jenis Pengajaran.
4. Kelengkapan Penugasan.
5. Status.
6. Aksi.

**Kolom Rombel**

- Tampilkan nama rombel secara jelas.
- Gunakan icon atau soft teal background yang proporsional.

**Kolom Wali Kelas / Guru Kelas**

- Tampilkan nama guru berdasarkan penugasan aktual.
- Tampilkan Belum Ditentukan apabila belum tersedia.
- Bedakan konteks Guru Kelas dan Wali Kelas sesuai tingkat.

**Kolom Jenis Pengajaran**

- Tingkat 1–3: Guru Kelas.
- Tingkat 4–6: Guru Bidang.
- Gunakan compact status label yang konsisten.

**Kolom Kelengkapan Penugasan**

- Tampilkan jumlah mapel yang telah memiliki pengajar dibandingkan total mapel kurikulum.
- Contoh: 6/9 Mapel.
- Gunakan progress bar sederhana.
- Hitung berdasarkan kurikulum dan penugasan aktual.

**Kolom Status**

- Lengkap.
- Belum Lengkap.
- Kurikulum Belum Dikonfigurasi apabila relevan.

Gunakan warna status yang mudah dibedakan dan memiliki kontras memadai.

**Kolom Aksi**

- Sediakan aksi Lihat dan Atur Penugasan apabila keduanya memiliki fungsi berbeda.
- Gunakan icon button yang konsisten dengan design system dashboard.
- Sediakan tooltip atau accessible label.
- Jika kedua aksi menuju fungsi yang sama, hindari duplikasi tombol.
- Pastikan Atur Penugasan membuka halaman pengaturan penugasan guru rombel yang sesuai.

### F. Table Styling

- Gunakan compact table row.
- Gunakan subtle divider antar-row.
- Pertahankan alignment setiap kolom.
- Hindari nested cards.
- Hindari penggunaan badge dan icon dekoratif berlebihan.
- Jangan menampilkan seluruh mata pelajaran setiap rombel secara langsung pada halaman index.
- Pastikan tampilan tetap efisien apabila jumlah rombel bertambah.
- Gunakan pagination existing apabila tersedia dan diperlukan.
- Sediakan empty state ketika pencarian atau filter tidak menemukan data.

---

## 4. Halaman Pengaturan Penugasan Guru per Rombel

### Design Reference

Gunakan `docs/design-references/teacher-assignment-detail.png` sebagai visual blueprint utama.

Mockup menggunakan rombel 6A sebagai contoh. Implementasi harus berlaku secara dinamis untuk seluruh rombel dan tahun ajaran yang diizinkan oleh business rules.

### A. Page Header

- Gunakan breadcrumb Akademik / Penugasan Guru / Nama Rombel.
- Sediakan tombol Kembali menuju halaman Penugasan Guru Index.
- Gunakan judul Pengaturan Penugasan Guru.
- Tampilkan deskripsi singkat dengan nama rombel secara dinamis.

### B. Classroom Information Banner

Gunakan compact horizontal banner seperti mockup.

Tampilkan:

- Identitas rombel.
- Nama rombel.
- Tingkat kelas.
- Tahun ajaran.
- Sistem pengajaran Guru Kelas atau Guru Bidang.

Gunakan soft teal surface, subtle border, typography yang jelas, dan spacing yang proporsional.

### C. Assignment Summary

Tampilkan:

1. Total Mata Pelajaran.
2. Sudah Ditugaskan.
3. Belum Ditugaskan.
4. Kelengkapan Penugasan dalam persentase.

Ketentuan:

- Gunakan compact statistic cards dan progress bar seperti mockup.
- Hitung berdasarkan data kurikulum dan penugasan aktual.
- Perbarui statistik secara reaktif ketika pilihan pengajar berubah.
- Bedakan perubahan sementara yang belum disimpan dengan data tersimpan.
- Tangani kondisi kurikulum kosong tanpa menghasilkan perhitungan persentase yang salah.

### D. Wali Kelas

Untuk tingkat 4–6, tampilkan pengaturan Wali Kelas pada horizontal information card tersendiri.

Susunan desktop:

- Icon, judul, dan deskripsi singkat di sisi kiri.
- Searchable dropdown guru di sisi kanan.

Pertahankan aturan kelayakan wali kelas, validasi, dan mekanisme penyimpanan existing.

Jangan mencampurkan penugasan wali kelas dengan penugasan guru bidang.

### E. Penugasan Mata Pelajaran

Gunakan structured table seperti mockup.

**Section Header**

- Judul Penugasan Mata Pelajaran.
- Deskripsi bahwa daftar mapel mengikuti kurikulum tingkat.
- Input pencarian mata pelajaran.

**Filter Status**

- Semua.
- Sudah Ditugaskan.
- Belum Ditugaskan.

Tampilkan jumlah mapel pada setiap filter berdasarkan data aktual.

**Kolom Tabel**

1. Nomor.
2. Mata Pelajaran.
3. Guru Pengajar.
4. Status Penugasan.

Ketentuan:

- Daftar mata pelajaran otomatis mengikuti kurikulum tingkat dan tahun ajaran rombel.
- Jangan menyediakan konfigurasi mapel manual yang bertentangan dengan kurikulum per tingkat.
- Gunakan compact searchable dropdown untuk guru pengajar.
- Tampilkan selected value berdasarkan penugasan yang telah tersimpan.
- Tampilkan placeholder Pilih Guru apabila belum ditugaskan.
- Pertahankan perubahan pilihan ketika pengguna melakukan pencarian atau filtering.
- Pastikan guru yang ditampilkan memenuhi business rules.
- Gunakan status Ditugaskan dan Belum Ditugaskan dengan visual hierarchy yang jelas.
- Gunakan subtle divider, row height, dan alignment yang konsisten.
- Hindari plain text list dan whitespace berlebihan.

### F. Action Bar

Gunakan horizontal action bar di bagian bawah seperti mockup.

Sisi kiri:

- Jumlah mapel yang telah ditugaskan.
- Informasi kelengkapan penugasan.

Sisi kanan:

- Tombol Reset.
- Tombol Simpan Penugasan.

Ketentuan:

- Prioritaskan penyimpanan seluruh perubahan dalam satu tindakan.
- Izinkan penyimpanan penugasan sebagian sesuai business rules.
- Reset harus mengembalikan formulir ke kondisi terakhir yang tersimpan, bukan menghapus seluruh penugasan.
- Sediakan loading, disabled, validation error, dan success state.
- Cegah duplicate submission.
- Berikan unsaved changes warning apabila pengguna meninggalkan halaman dengan perubahan yang belum disimpan.
- Pastikan action bar mudah diakses.
- Jika menggunakan sticky action bar, pastikan tidak menutupi konten.

### G. Business Rules Berdasarkan Tingkat

**Tingkat 1–3 — Guru Kelas**

- Pertahankan mekanisme pemilihan guru kelas.
- Seluruh mata pelajaran mengikuti kurikulum tingkat.
- Tampilkan mapel dan pengajarnya secara informatif.
- Jangan memaksakan dropdown guru bidang pada setiap mata pelajaran.

**Tingkat 4–6 — Guru Bidang**

- Pertahankan penugasan guru berdasarkan masing-masing mata pelajaran.
- Wali kelas ditentukan secara terpisah.
- Pertahankan integrasi dengan bulk assignment pada halaman index.

Pastikan perubahan penugasan tetap terintegrasi dengan input nilai, rekap nilai, dan rapor.

---

## 5. Mandatory Functional Parity Rules

WAJIB dilakukan sebelum mengubah tampilan.

Identifikasi dan dokumentasikan seluruh fungsionalitas existing pada halaman, layout, dan komponen yang terdampak.

Pertahankan seluruh:

- Integrasi CMS.
- Hero background image dan slideshow.
- Animasi, transition, dan scroll reveal existing.
- Sticky navbar.
- Sinkronisasi foto profil.
- Data binding dan dynamic props.
- Pencarian dan filtering.
- Multi-select dan bulk action.
- Validasi dan authorization.
- Navigasi dan routing.
- Loading, empty, error, dan success state.
- Responsive behavior.
- Kurikulum per tingkat.
- Penugasan guru kelas, guru bidang, dan wali kelas.
- Tahun ajaran dan histori akademik.
- Integrasi input nilai, rekap nilai, dan rapor.

Mockup merupakan referensi visual, bukan spesifikasi fungsional yang lengkap.

Dilarang menghilangkan fungsionalitas hanya karena fitur tersebut tidak terlihat dalam mockup.

Apabila terdapat konflik antara mockup dan implementasi fungsional existing, pertahankan fungsionalitas dan adaptasikan desain secara natural.

Setelah implementasi, bandingkan daftar fungsionalitas sebelum dan sesudah perubahan untuk memastikan tidak ada regression.

Functional parity first. Visual fidelity second.

---

## 6. Design System & Anti AI Slop

Seluruh Strict Anti AI Slop Rules pada `PUBLIC_DESIGN_REVISI.md` tetap berlaku.

Khusus halaman Operator:

- Pertahankan identitas visual dashboard existing.
- Gunakan sidebar dan navbar existing, bukan versi ilustratif pada mockup.
- Gunakan reusable components dan design tokens existing.
- Pertahankan color palette, typography, spacing, border radius, dan icon library existing.
- Jangan menambahkan dekorasi ilustratif yang tidak memberikan manfaat.
- Jangan menggunakan gradient, shadow, badge, dan card secara berlebihan.
- Jangan menghapus animasi existing yang halus dan relevan.
- Jangan hardcode data, statistik, nama guru, nama rombel, maupun daftar mapel berdasarkan mockup.

Targetkan tampilan dashboard yang profesional, compact, konsisten, dan nyaman digunakan untuk pekerjaan administratif sehari-hari.

---

## 7. Responsive Behavior & Accessibility

**Desktop**

- Ikuti kedua mockup sedekat mungkin.
- Gunakan horizontal summary cards, form, toolbar, dan structured table.

**Tablet**

- Sesuaikan jumlah kolom statistik.
- Pertahankan keterbacaan dan akses terhadap seluruh tindakan.

**Mobile**

- Gunakan statistik dalam grid yang proporsional.
- Susun form penugasan massal secara vertikal.
- Susun search dan filter secara adaptif.
- Gunakan stacked rows atau compact list untuk daftar rombel dan pengaturan guru apabila tabel tidak sesuai.
- Jangan sekadar mengecilkan layout desktop.
- Pastikan dropdown, multi-select, dan tombol mudah digunakan.

Pastikan:

- Tidak ada horizontal overflow.
- Tidak ada text clipping.
- Tidak ada nested scrolling yang tidak diperlukan.
- Focus state dan touch target memadai.
- Icon-only button memiliki accessible label.
- Kontras teks dan status memadai.
- Animasi menghormati prefers-reduced-motion.

---

## 8. Technical Constraints

- Gunakan Vue, Inertia, Tailwind, dan arsitektur existing.
- Prioritaskan reusable components.
- Jangan menambahkan dependency baru tanpa kebutuhan yang jelas.
- Jangan mengubah database schema hanya untuk kebutuhan tampilan.
- Jangan melakukan refactoring backend secara menyeluruh.
- Apabila dibutuhkan penyesuaian backend untuk mendukung UX penyimpanan, statistik, atau filtering, lakukan perubahan minimal dan pertahankan seluruh business rules serta authorization.
- Jangan mengubah histori akademik.
- Jangan melakukan redesign sidebar atau navbar.
- Jangan mengubah halaman lain di luar scope.
- Hindari perubahan global yang berpotensi menyebabkan regression.
- Pertahankan seluruh fitur existing yang tidak disebutkan secara eksplisit dalam mockup.

---

## 9. Implementation Workflow

Kerjakan secara berurutan:

1. Audit tiga halaman existing dan functional parity.
2. Inspeksi kedua mockup.
3. Selesaikan minor polishing halaman Tentang Sekolah.
4. Lakukan visual verification dan regression testing.
5. Simpan checkpoint di PROGRES.md.
6. Implementasikan Penugasan Guru Index.
7. Lakukan visual verification dan functional testing.
8. Simpan checkpoint di PROGRES.md.
9. Implementasikan Pengaturan Penugasan Guru per Rombel.
10. Lakukan visual verification dan functional testing.
11. Simpan checkpoint di PROGRES.md.
12. Lakukan final consistency pass dan pengujian regresi terkait.
13. Jalankan build produksi.

Jangan menunggu seluruh pekerjaan selesai untuk menyimpan checkpoint.

---

## 10. Playwright Verification

Lakukan pengujian pada viewport:

- Desktop: 1440px.
- Laptop: 1280px.
- Tablet: 768px.
- Mobile: 390px.

### Halaman Tentang Sekolah

- Konsistensi ukuran box.
- Konten CMS pendek dan panjang.
- Foto profil tersedia dan tidak tersedia.
- Hero background CMS dan slideshow tetap berfungsi.
- Animasi dan sticky navbar tetap berjalan.

### Penugasan Guru Index

- Statistik berdasarkan data aktual.
- Pencarian rombel.
- Dropdown filter tingkat.
- Bulk assignment ke beberapa rombel.
- Persistensi pilihan multi-select.
- Penyimpanan dan reload.
- Navigasi menuju pengaturan penugasan.
- Kondisi penugasan lengkap, sebagian, dan kosong.
- Kondisi kurikulum belum dikonfigurasi.

### Pengaturan Penugasan Guru per Rombel

- Rombel tingkat 1–3.
- Rombel tingkat 4–6.
- Pemilihan guru kelas.
- Pemilihan wali kelas.
- Pemilihan guru bidang.
- Pencarian dan filter status.
- Persistensi pilihan selama filtering.
- Penyimpanan sebagian dan lengkap.
- Reset ke kondisi terakhir tersimpan.
- Validasi dan authorization.
- Integrasi input nilai setelah perubahan penugasan.

Ambil screenshot desktop dan mobile. Bandingkan dengan mockup terkait dan lakukan koreksi apabila terdapat perbedaan visual yang signifikan.

Gunakan database simulasi untuk pengujian yang membutuhkan perubahan data.

Jangan mengubah data sekolah asli untuk kebutuhan QA.

---

## 11. Definition of Done

Pekerjaan dianggap selesai apabila:

- Ketiga halaman telah diperbaiki sesuai scope.
- Section Tentang Sekolah memiliki komposisi yang seimbang.
- Penugasan Guru Index dan Detail memiliki high visual fidelity terhadap mockup.
- Search berada di tengah toolbar Index dan dropdown filter berada di sisi kanan.
- Seluruh fungsionalitas existing tetap tersedia.
- Tidak terdapat regression CMS, slideshow, animasi, maupun business logic.
- Tidak terdapat AI slop.
- Layout responsif dan nyaman digunakan.
- Seluruh pengujian relevan telah dijalankan.
- Build produksi berhasil.
- Tidak ditemukan kegagalan tes baru dibandingkan baseline.
- Screenshot hasil implementasi tersedia.
- Perubahan, hasil pengujian, batas cakupan audit, dan checkpoint terdokumentasi di PROGRES.md.

Apabila terdapat keterbatasan usage limit, prioritaskan penyimpanan checkpoint dan dokumentasikan pekerjaan yang belum selesai secara jelas.

FINAL OBJECTIVE:

Deliver a professional, cohesive, high-fidelity, and efficient school management interface while preserving existing functionality, academic business rules, data integrity, and design identity.

Functional parity first.
Visual fidelity second.
No unnecessary scope expansion.
No creative reinterpretation.
No AI slop.