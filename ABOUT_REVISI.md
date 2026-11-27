# ABOUT SCHOOL PAGE — UI/UX REDESIGN & POLISHING

## 1. Objective

Lakukan UI/UX redesign dan polishing khusus pada halaman Tentang Sekolah (`/tentang`) menggunakan pendekatan Modern Institutional Profile Design.

Gunakan referensi visual `docs/design-references/about.png` sebagai visual blueprint utama.

Wajib inspeksi gambar referensi sebelum melakukan perubahan. Implementasikan desain semirip mungkin dari segi komposisi, layout, proporsi, typography, visual hierarchy, spacing, alignment, dan penggunaan warna.

Pertahankan identitas visual halaman Beranda serta konsistensi dengan halaman Detail Berita, Detail Ekstrakurikuler, dan Galeri yang telah diperbarui.

Jangan melakukan reinterpretasi desain secara bebas.

## 2. Global Design Direction

Pertahankan:

- Identitas visual MI Darul Hasan.
- Hijau tua sebagai primary dark surface.
- Teal sebagai primary accent.
- Putih dan neutral surface sebagai background utama.
- Amber sebagai aksen terbatas.
- Typography dan font weight existing.
- Design tokens dan reusable components existing.
- Navbar, top contact bar, dan footer existing.
- Logo dan foto asli sekolah.

Gunakan halaman Beranda sebagai referensi identitas visual, sedangkan mockup menjadi acuan struktur layout dan komposisi.

## 3. Hero Section

Ganti hero berwarna navy existing dengan hero hijau tua yang konsisten dengan website publik.

### Struktur Hero

Gunakan layout horizontal pada desktop:

- Logo sekolah di sisi kiri.
- Identitas dan informasi sekolah di bagian tengah.
- Foto asli gedung sekolah atau kegiatan sekolah sebagai background pada sisi kanan apabila tersedia.

Informasi yang ditampilkan:

- Label Profil Sekolah.
- Nama sekolah sebagai heading utama.
- Motto sekolah.
- Deskripsi singkat apabila tersedia.
- NPSN sekolah.

### Styling

- Gunakan dark green overlay yang lebih kuat di sisi kiri dan semakin transparan ke kanan.
- Pertahankan keterbacaan seluruh teks.
- Target tinggi hero sekitar 280–340px pada desktop, menyesuaikan konten termasuk statistik.
- Gunakan logo asli dengan aspect ratio yang benar.
- Jangan memperbesar logo secara berlebihan.
- Gunakan typography yang tegas seperti halaman Beranda.
- Kurangi dekorasi abstrak yang tidak memiliki fungsi.
- Hindari whitespace berlebihan.
- Jangan menggunakan gambar AI-generated atau stock image.

Apabila tidak tersedia foto yang sesuai, gunakan background hijau tua yang clean tanpa membuat placeholder gambar besar.

## 4. School Statistics

Tampilkan statistik sekolah pada bagian bawah hero seperti referensi.

Statistik meliputi:

- Jumlah siswa aktif.
- Jumlah tenaga pendidik.
- Jumlah ekstrakurikuler.
- Tahun berdiri.

### Layout dan Styling

- Gunakan empat kolom pada desktop.
- Gunakan compact information cards dengan subtle transparent surface.
- Setiap item memiliki icon, angka utama, dan label.
- Pertahankan konsistensi ukuran icon dan alignment.
- Hindari shadow, gradient, dan glass effect berlebihan.
- Pastikan statistik berasal dari data aktual.
- Jangan hardcode angka berdasarkan mockup.
- Jangan mengubah definisi perhitungan statistik existing hanya untuk menyesuaikan tampilan.

Pada mobile, gunakan grid dua kolom atau layout lain yang sesuai dengan ruang tersedia.

## 5. Tentang Kami, Pimpinan, dan Sejarah

Gunakan komposisi tiga kolom editorial seperti mockup pada desktop.

### A. Tentang Kami

- Tampilkan judul section yang tegas dengan aksen garis kecil.
- Tampilkan deskripsi sekolah dari CMS.
- Gunakan layout editorial tanpa card besar.
- Optimalkan typography, line-height, dan paragraph spacing.
- Jangan memotong informasi penting.
- Jangan mengubah isi deskripsi.

### B. Profil Kepala Madrasah

Gunakan compact leadership profile card.

Tampilkan:

- Foto profil asli Kepala Madrasah.
- Jabatan.
- Nama lengkap dan gelar.
- Deskripsi atau sambutan apabila tersedia.

Ketentuan:

- Foto berada di sisi kiri dan informasi di sisi kanan.
- Gunakan soft neutral atau soft teal surface.
- Gunakan border radius sesuai design system.
- Hindari card yang terlalu lebar dengan sedikit informasi.
- Gunakan avatar fallback apabila foto belum tersedia.
- Pastikan foto mengikuti sumber data profil yang benar.
- Jangan menggunakan foto ilustratif dari mockup.
- Jangan menampilkan alamat sekolah sebagai metadata pribadi Kepala Madrasah.

### C. Sejarah Singkat

- Gunakan section sejarah yang proporsional seperti referensi.
- Gunakan soft neutral atau subtle amber-tinted background.
- Tampilkan judul Sejarah Singkat dengan typography yang tegas.
- Gunakan icon secara terbatas.
- Tampilkan isi sejarah dari CMS tanpa mengubah informasi.
- Jangan membuat sejarah atau milestone sekolah palsu.
- Hindari fixed height yang menyebabkan konten terpotong atau ruang kosong berlebihan.

Ketiga kolom harus tetap nyaman dibaca ketika panjang konten berbeda.

Pada tablet dan mobile, susun menjadi dua atau satu kolom sesuai ruang yang tersedia.

## 6. Visi dan Misi

Gunakan layout asimetris dua kolom seperti mockup.

- Kolom Visi sekitar 40%.
- Kolom Misi sekitar 60%.

### A. Visi

- Gunakan dark green surface.
- Gunakan heading Visi yang jelas.
- Tampilkan isi visi dengan typography yang lebih ekspresif dan proporsional.
- Gunakan warna teks putih dengan kontras memadai.
- Gunakan dekorasi minimal apabila diperlukan.
- Hindari gradient dan ornamen berlebihan.
- Jangan mengubah isi visi.

### B. Misi

- Gunakan light neutral surface.
- Tampilkan setiap poin misi dalam numbered list.
- Gunakan indikator nomor yang compact dan konsisten.
- Optimalkan jarak antar-poin.
- Pastikan seluruh poin dapat dibaca tanpa terpotong.
- Jangan mengubah urutan atau isi misi.

Jangan memaksakan tinggi kedua kolom sama apabila menghasilkan whitespace berlebihan. Prioritaskan komposisi yang natural berdasarkan panjang konten aktual.

Pada mobile, gunakan layout satu kolom dengan Visi terlebih dahulu, kemudian Misi.

## 7. Struktur Organisasi

Pertahankan seluruh informasi struktur organisasi existing, tetapi sederhanakan penyajian visual agar lebih compact dan profesional.

Jangan menghilangkan anggota organisasi hanya karena tidak seluruhnya terlihat dalam mockup.

### A. Organizational Hierarchy

Pertahankan hierarki organisasi sesuai struktur sekolah yang sebenarnya.

Tampilkan informasi:

- Kepala Madrasah.
- TU Keuangan.
- Operator Sekolah.
- Guru Kelas.
- Guru Bidang Studi.
- Anggota organisasi lain apabila tersedia.

Ketentuan:

- Gunakan connector line hanya apabila mencerminkan hubungan hierarki yang sebenarnya.
- Kurangi jarak vertikal yang berlebihan.
- Hindari penggunaan warna berbeda untuk setiap jabatan tanpa tujuan yang jelas.
- Gunakan teal dan neutral surface sebagai warna utama.
- Gunakan amber secara terbatas apabila diperlukan.
- Hindari card jabatan yang terlalu besar.
- Jangan membuat struktur organisasi baru berdasarkan asumsi.

### B. Daftar Guru

Pertahankan pengelompokan Guru Kelas dan Guru Bidang Studi.

Gunakan layout dua kolom pada desktop dengan alignment dari atas.

Setiap item guru menampilkan:

- Foto profil atau avatar fallback.
- Nama lengkap dan gelar.
- Jabatan atau informasi mengajar yang relevan untuk publik.

Ketentuan:

- Gunakan tinggi container berdasarkan jumlah data aktual.
- Jangan memaksakan container Guru Kelas dan Guru Bidang Studi memiliki tinggi yang sama.
- Hindari area kosong yang besar ketika jumlah anggota berbeda.
- Gunakan divider halus antar-item.
- Gunakan ukuran avatar yang konsisten.
- Pertahankan sinkronisasi foto profil dengan sumber data existing.
- Hindari badge dan penomoran dekoratif yang tidak diperlukan.
- Pastikan layout tetap nyaman apabila jumlah guru bertambah.

Pada mobile, gunakan layout satu kolom.

## 8. Kontak Sekolah

Gunakan compact contact information layout seperti referensi.

Informasi yang ditampilkan:

- Alamat sekolah.
- Nomor telepon.
- Email.
- Website.

### Styling dan Interaction

- Gunakan grid dua kolom apabila ruang mencukupi.
- Gunakan icon berukuran proporsional.
- Gunakan label kecil dan value yang mudah dibaca.
- Hindari card kontak yang terlalu tinggi.
- Hindari layout tiga kolom yang menghasilkan satu card terpisah pada baris berikutnya.
- Pastikan alamat panjang dapat membungkus secara natural.
- Gunakan tautan tel dan mailto yang berfungsi.
- Pastikan tautan website menggunakan alamat aktual dari data sekolah.
- Jangan menampilkan tautan domain development sebagai website resmi sekolah.

Struktur Organisasi dan Kontak dapat ditempatkan berdampingan seperti mockup apabila jumlah data memungkinkan. Jika jumlah anggota organisasi banyak, gunakan layout full-width agar informasi tetap nyaman dibaca.

## 9. Data Integrity & Public Information

Mockup hanya merupakan referensi visual, bukan sumber data.

- Gunakan seluruh data aktual dari CMS dan database.
- Jangan menyalin nama, alamat, statistik, deskripsi, visi, misi, atau sejarah ilustratif dari mockup.
- Jangan mengganti logo atau foto asli sekolah.
- Jangan membuat foto Kepala Madrasah menggunakan AI.
- Jangan menghapus informasi existing hanya untuk mencapai kesamaan visual.
- Jangan menampilkan NIP lengkap guru pada halaman publik apabila tidak memiliki kebutuhan yang jelas.
- Pastikan data internal yang tidak diperlukan publik tidak dikirim melalui Inertia props.
- Jangan mengubah penyimpanan data internal guru.
- Catat inkonsistensi konten atau data dummy yang ditemukan tanpa mengubah data sekolah secara sepihak.

## 10. Strict Anti AI Slop Rules

Seluruh aturan Anti AI Slop pada PUBLIC_DESIGN_REVISI.md tetap berlaku.

Secara khusus:

- Jangan membuat tampilan generik seperti template AI.
- Jangan membungkus seluruh section ke dalam card.
- Hindari nested cards.
- Jangan menggunakan bento grid tanpa kebutuhan fungsional.
- Hindari gradient, neon glow, dan glass effect berlebihan.
- Jangan menambahkan decorative shapes tanpa tujuan.
- Hindari badge, pill, icon, dan shadow berlebihan.
- Jangan menggunakan border radius besar pada seluruh komponen.
- Jangan membuat hero terlalu tinggi.
- Jangan menggunakan whitespace berlebihan.
- Jangan memaksakan tinggi card yang sama jika jumlah kontennya berbeda.
- Jangan menambahkan copywriting generik atau data palsu.
- Jangan menambahkan section hanya untuk mengisi ruang kosong.
- Jangan mengganti foto asli dengan aset AI-generated atau stock image.
- Jangan menggunakan animasi yang tidak memberikan manfaat terhadap UX.
- Jangan mengorbankan readability dan usability demi kesamaan visual.

Kualitas desain harus berasal dari composition, typography, alignment, proportion, visual hierarchy, intentional color usage, dan konsistensi design system.

## 11. Visual Fidelity Rules

Gunakan about.png sebagai acuan utama untuk:

- Struktur hero.
- Penempatan logo dan identitas sekolah.
- Posisi statistik.
- Komposisi Tentang Kami, Kepala Madrasah, dan Sejarah.
- Layout asimetris Visi dan Misi.
- Penyajian Struktur Organisasi.
- Layout Kontak.
- Typography scale.
- Spacing dan alignment.
- Color distribution.
- Visual density.

Targetkan high visual fidelity tanpa menyalin data ilustratif atau menghilangkan informasi aktual.

Jika mockup tidak mengakomodasi seluruh data yang tersedia, adaptasikan layout secara natural dengan tetap mempertahankan karakter desain referensi.

## 12. Technical Constraints

- Gunakan stack Vue, Inertia, Tailwind, dan arsitektur existing.
- Prioritaskan reusable components dan design tokens.
- Gunakan komponen publik yang telah diperbarui apabila relevan.
- Jangan menambahkan dependency baru tanpa kebutuhan yang jelas.
- Jangan mengubah database schema untuk mengikuti mockup.
- Jangan mengubah business logic atau authorization yang sudah berjalan.
- Lakukan penyesuaian backend minimal apabila diperlukan untuk keamanan atau penyajian data publik.
- Pertahankan SEO, semantic HTML, metadata, dan performa.
- Jangan mengubah desain halaman Beranda.
- Jangan mengubah navbar dan footer global.
- Jangan melakukan redesign ulang terhadap tiga halaman publik yang telah diselesaikan.
- Jangan memperluas scope ke dashboard atau halaman role lainnya.

## 13. Responsive & Accessibility

Lakukan pemeriksaan pada viewport:

- Desktop: 1440px.
- Laptop: 1280px.
- Tablet: 768px.
- Mobile: 390px.

Pastikan:

- Tidak ada horizontal overflow.
- Tidak ada text clipping.
- Tidak ada konten yang tertutup navbar.
- Kontras teks memadai.
- Foto dan logo tidak terdistorsi.
- Struktur organisasi nyaman dibaca pada mobile.
- Focus state dan touch target memadai.
- Tautan kontak dapat diakses menggunakan keyboard.
- Tidak ada layout shift berlebihan.
- Tampilan tetap proporsional ketika data kosong, sedikit, atau banyak.

## 14. Playwright Verification

Gunakan Playwright untuk memeriksa hasil implementasi secara langsung.

- Ambil screenshot desktop dan mobile.
- Bandingkan screenshot dengan about.png.
- Evaluasi kesamaan komposisi, proporsi, typography, warna, dan spacing.
- Lakukan koreksi apabila terdapat perbedaan visual yang signifikan.
- Uji tampilan dengan foto profil tersedia dan tidak tersedia.
- Uji struktur organisasi dengan jumlah guru yang berbeda.
- Uji konten deskripsi, visi, misi, dan sejarah yang panjang.
- Uji tautan kontak dan navigasi.
- Periksa browser console, HTTP error, dan horizontal overflow.
- Pastikan data internal yang tidak diperlukan tidak terekspos melalui respons halaman publik.
- Gunakan database simulasi untuk pengujian yang membutuhkan perubahan data.

## 15. Definition of Done

Pekerjaan dianggap selesai apabila:

- Halaman Tentang Sekolah memiliki high visual fidelity terhadap mockup.
- Identitas visual Beranda dan halaman publik lainnya tetap terjaga.
- Seluruh informasi aktual sekolah tetap tersedia.
- Struktur organisasi tetap lengkap.
- Layout tidak memiliki whitespace berlebihan.
- Tidak terdapat AI slop.
- Aset asli sekolah tetap digunakan.
- Tampilan responsif dan nyaman dibaca.
- Tidak ditemukan regression baru pada pengujian terkait.
- Build produksi berhasil.
- Screenshot hasil implementasi tersedia.
- Seluruh perubahan dan batas cakupan pengujian terdokumentasi di PROGRES.md.

Simpan checkpoint secara berkala sebelum terkena usage limit.

FINAL OBJECTIVE:

Deliver a professional, authentic, high-fidelity institutional school profile page that follows the supplied visual reference while preserving the existing visual identity, complete organizational information, original school assets, functionality, and data integrity.

Visual fidelity is the priority, but completeness of information and usability must not be sacrificed.