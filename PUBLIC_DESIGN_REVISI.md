# PUBLIC WEBSITE UI/UX REDESIGN & POLISHING

## 1. Objective

Lakukan UI/UX redesign dan polishing secara terfokus terhadap tiga halaman website publik:

- Halaman Detail Berita dan Pengumuman.
- Halaman Detail Ekstrakurikuler.
- Halaman Galeri.

Gunakan tiga gambar referensi desain yang dilampirkan sebagai visual blueprint utama.

Implementasikan hasil desain semirip mungkin dengan referensi, terutama pada komposisi layout, proporsi, visual hierarchy, typography, spacing, alignment, penempatan komponen, dan penggunaan warna.

Jangan menginterpretasikan ulang desain secara bebas. Targetkan high-fidelity implementation terhadap referensi visual dengan tetap mempertahankan design system dan identitas website yang sudah ada.

## 2. Global Design Direction

Gunakan pendekatan Modern Institutional dan Editorial Design yang profesional, autentik, clean, dan tidak terlihat seperti template generik buatan AI.

Pertahankan:

- Identitas visual MI Darul Hasan.
- Warna hijau tua sebagai primary dark surface.
- Warna teal sebagai primary accent.
- Warna putih dan neutral surface sebagai background utama.
- Warna amber sebagai aksen terbatas untuk PPDB dan prestasi.
- Typography yang sudah digunakan project.
- Icon library yang sudah tersedia.
- Navbar, top contact bar, dan footer yang sudah ada.
- Reusable components dan design tokens existing.

Gunakan warna, ukuran, dan spacing berdasarkan design system aktual. Jangan membuat design system baru.

Pertahankan konsistensi max-width container, horizontal padding, dan alignment antar-section pada ketiga halaman.

---

## 3. Halaman Detail Berita dan Pengumuman

### Design concept: Modern Editorial

Referensi utama adalah gambar mockup halaman detail berita yang dilampirkan.

### A. Hero Section

Gunakan hero berwarna hijau tua dengan layout left-aligned.

Struktur dari atas ke bawah:

1. Breadcrumb Beranda / Berita / Judul Berita.
2. Label kategori berita.
3. Judul artikel.
4. Metadata artikel.

Ketentuan:

- Hero harus compact dan tidak menghabiskan sebagian besar viewport.
- Target tinggi desktop sekitar 200–260px, menyesuaikan panjang judul.
- Gunakan background hijau tua yang konsisten dengan tema existing.
- Dekorasi background diperbolehkan secara minimal apabila sesuai dengan referensi.
- Judul menggunakan font weight tegas dengan line-height yang proporsional.
- Ukuran judul desktop sekitar 32–40px, menyesuaikan typography existing.
- Metadata menampilkan tanggal publikasi, penulis apabila tersedia, dan estimasi waktu baca.
- Estimasi waktu baca dihitung berdasarkan panjang konten aktual.
- Gunakan icon berukuran kecil untuk mendukung metadata.
- Hindari whitespace berlebihan di atas judul.
- Breadcrumb dan judul harus sejajar dengan container artikel.

### B. Main Article Layout

Gunakan layout dua kolom pada desktop.

- Kolom kiri: sekitar 65% lebar container.
- Kolom kanan: sekitar 35% lebar container.
- Gunakan gap yang proporsional, sekitar 24–32px.

Kolom kiri berisi:

1. Cover image.
2. Ringkasan artikel.
3. Isi artikel.
4. Navigasi kembali ke daftar berita.

Kolom kanan berisi:

1. Bagikan Berita.
2. Berita Terkait.

Jangan membungkus seluruh isi artikel dalam card besar. Gunakan background halaman yang bersih dengan fokus pada keterbacaan.

### C. Cover Image

- Gunakan cover image dari data CMS.
- Tampilkan gambar secara lebar mengikuti kolom artikel.
- Gunakan aspect ratio yang proporsional terhadap referensi.
- Gunakan border radius sesuai design system.
- Hindari shadow berlebihan.
- Jangan mendistorsi gambar.
- Hindari cropping yang memotong bagian penting foto.
- Apabila artikel tidak memiliki cover image, hilangkan area gambar dan susun ulang konten secara natural.
- Jangan menampilkan placeholder besar hanya untuk mempertahankan layout.

### D. Ringkasan Artikel

Tampilkan ringkasan tepat di bawah cover image.

- Gunakan soft teal atau neutral tinted background.
- Gunakan aksen border kiri berwarna teal.
- Gunakan label Ringkasan dengan font weight yang sedikit lebih tegas.
- Pastikan ringkasan menyatu dengan konten artikel.
- Hindari padding dan ukuran card yang berlebihan.
- Apabila ringkasan tidak tersedia, jangan membuat konten pengganti secara otomatis.

### E. Article Typography

- Gunakan typography yang nyaman untuk membaca artikel panjang.
- Atur line-height sekitar 1.65–1.8.
- Gunakan paragraph spacing yang konsisten.
- Pertahankan formatting artikel dari CMS.
- Pastikan heading, bold text, italic, blockquote, list, link, gambar, dan tabel tampil dengan baik.
- Hindari teks yang terlalu besar atau terlalu kecil.
- Jangan mengubah isi artikel.

### F. Bagikan Berita

Buat section compact pada sidebar kanan seperti referensi.

Sediakan:

- WhatsApp.
- Facebook.
- Telegram.
- Salin Tautan.

Ketentuan:

- Gunakan URL artikel aktual.
- Pastikan seluruh tombol benar-benar berfungsi.
- Gunakan icon yang familiar dan konsisten.
- Berikan feedback setelah tautan berhasil disalin.
- Jangan menambahkan social sharing platform yang tidak relevan.
- Pertahankan ukuran tombol dan spacing yang proporsional.

### G. Berita Terkait

Tampilkan maksimal tiga atau empat artikel relevan dalam sidebar.

Setiap item berisi:

- Thumbnail apabila tersedia.
- Judul berita.
- Tanggal publikasi.

Gunakan layout horizontal dengan thumbnail di kiri dan informasi di kanan.

- Prioritaskan artikel dengan kategori yang sama.
- Jangan menampilkan artikel yang sedang dibaca.
- Hanya tampilkan artikel yang sudah dipublikasikan.
- Gunakan divider halus antar-item.
- Hindari card terpisah pada setiap item.
- Jika tidak tersedia berita terkait, hilangkan section tersebut.

### H. Responsive Behavior

Pada tablet dan mobile:

- Ubah layout menjadi satu kolom.
- Pertahankan urutan baca yang natural.
- Cover image mengikuti lebar container.
- Bagikan Berita dan Berita Terkait berada setelah isi artikel.
- Pastikan judul panjang tidak menyebabkan overflow.
- Pertahankan readability dan touch target yang nyaman.

---

## 4. Halaman Detail Ekstrakurikuler

### Design concept: Modern Institutional

Gunakan gambar mockup halaman Pramuka sebagai visual blueprint.

### A. Hero Section

Gunakan hero full-width dengan foto kegiatan asli ekstrakurikuler sebagai background.

Struktur konten hero:

1. Tombol Kembali.
2. Label Ekstrakurikuler.
3. Nama ekstrakurikuler.
4. Deskripsi singkat apabila tersedia.

Ketentuan:

- Gunakan layout left-aligned.
- Target tinggi hero desktop sekitar 280–340px, menyesuaikan konten.
- Gunakan dark green overlay yang lebih kuat pada sisi kiri dan semakin transparan ke kanan.
- Pastikan area teks memiliki kontras yang baik.
- Foto kegiatan harus tetap terlihat jelas.
- Jangan menggelapkan seluruh foto secara berlebihan.
- Atur object-position agar bagian penting foto tidak terpotong.
- Jangan mengubah foto asli sekolah.
- Gunakan nama ekstrakurikuler sebagai elemen visual paling dominan.
- Hindari hero yang memenuhi hampir seluruh viewport seperti implementasi sebelumnya.

Apabila cover image tidak tersedia, gunakan background hijau tua yang clean dan proporsional.

### B. Summary Information

Tampilkan informasi utama tepat di bawah hero dalam satu horizontal information strip.

Terdiri dari tiga kolom:

1. Pelatih atau Pembina.
2. Jadwal Latihan.
3. Total Prestasi.

Setiap informasi memiliki:

- Icon dengan soft tinted background.
- Label berukuran lebih kecil.
- Value dengan font weight lebih tegas.

Ketentuan:

- Gunakan background putih.
- Gunakan divider atau spacing untuk memisahkan informasi.
- Jangan membuat tiga floating card yang terlalu besar.
- Pertahankan alignment dan ukuran icon yang konsisten.
- Warna aksen digunakan secara terbatas dan memiliki makna.
- Total prestasi harus berasal dari data aktual.
- Apabila informasi tidak tersedia, gunakan empty state yang natural.

### C. Tentang Ekstrakurikuler

Gunakan layout dua kolom editorial seperti referensi.

- Kolom kiri sekitar 25–30%: judul section Tentang Ekskul dan icon.
- Kolom kanan sekitar 70–75%: deskripsi ekstrakurikuler.
- Gunakan vertical divider yang halus apabila sesuai dengan layout.
- Jangan membungkus seluruh deskripsi ke dalam card besar.
- Gunakan whitespace secukupnya.
- Pertahankan isi deskripsi dari CMS.
- Pastikan teks nyaman dibaca.

Pada mobile, tampilkan judul section di atas deskripsi tanpa vertical divider.

### D. Section Prestasi

Gunakan konsep achievement timeline berdasarkan tahun seperti gambar referensi.

Struktur desktop:

- Judul Prestasi di bagian atas.
- Garis divider horizontal setelah judul.
- Vertical timeline di sisi kiri.
- Timeline marker dan label tahun.
- Daftar prestasi di sisi kanan label tahun.
- Gunakan dua kolom untuk card prestasi apabila ruang mencukupi.

Ketentuan:

- Urutkan tahun dari terbaru ke terlama.
- Kelompokkan prestasi berdasarkan tahun aktual.
- Gunakan timeline marker berwarna teal.
- Label tahun menggunakan background hijau tua yang compact.
- Jangan menggunakan label tahun yang terlalu besar.
- Jarak antar-tahun harus konsisten.
- Card prestasi harus memiliki tinggi visual yang proporsional.

### E. Achievement Cards

Setiap card menampilkan:

- Icon prestasi.
- Nama kegiatan atau kompetisi.
- Peringkat atau penghargaan.
- Tingkat kompetisi.

Styling:

- Gunakan soft neutral surface.
- Gunakan subtle border.
- Gunakan warna amber secara terbatas untuk penghargaan atau juara.
- Gunakan teal untuk aksen umum.
- Hindari penggunaan terlalu banyak warna berbeda pada setiap card.
- Hindari badge berlebihan.
- Peringkat dan tingkat kompetisi dapat ditampilkan sebagai teks dengan emphasis yang jelas seperti referensi.
- Jangan menggunakan shadow yang terlalu kuat.
- Jangan membuat hover effect pada card yang tidak interaktif.

Apabila belum ada prestasi, tampilkan empty state yang sederhana dan tidak memenuhi halaman.

### F. Responsive Behavior

Pada mobile:

- Hero tetap proporsional.
- Summary information berubah menjadi layout stacked atau grid yang sesuai.
- Deskripsi menggunakan satu kolom.
- Timeline tetap terbaca.
- Card prestasi menggunakan satu kolom.
- Hindari label tahun yang mengambil terlalu banyak ruang horizontal.
- Jangan menyebabkan horizontal overflow.

---

## 5. Halaman Galeri

### Design concept: Visual Gallery

Gunakan gambar mockup halaman Galeri sebagai visual blueprint untuk komposisi layout, hero, filter, dan media grid.

### A. Hero Section

Ganti hero galeri lama yang menggunakan background cokelat, grid pattern, dan dekorasi abstrak menjadi hero yang lebih konsisten dengan identitas website publik.

Struktur:

1. Breadcrumb Beranda / Galeri.
2. Judul Galeri.
3. Deskripsi singkat halaman.

Ketentuan:

- Gunakan layout left-aligned.
- Gunakan background hijau tua dengan foto asli sekolah atau kegiatan sebagai elemen visual di sisi kanan apabila tersedia.
- Gunakan overlay hijau tua yang menjaga keterbacaan teks.
- Target tinggi desktop sekitar 200–260px.
- Gunakan aksen teal secara minimal.
- Hindari background cokelat yang tidak konsisten dengan halaman publik lainnya.
- Hilangkan dekorasi grid dan bentuk abstrak yang tidak memiliki tujuan.
- Jangan menampilkan statistik foto dan video sebagai pill dekoratif di hero apabila informasi tersebut sudah tersedia pada filter.

Jika tidak tersedia foto yang sesuai, gunakan background hijau tua yang sederhana.

### B. Filter & Navigation

Pertahankan fungsi filter existing:

- Semua.
- Foto.
- Video.

Gunakan horizontal filter bar tepat di bawah hero.

Ketentuan:

- Active state menggunakan primary teal.
- Inactive state menggunakan background putih dan subtle border.
- Tampilkan jumlah item jika relevan dan berdasarkan data aktual.
- Gunakan ukuran tombol yang compact.
- Pastikan filter nyaman digunakan pada mobile.
- Tambahkan filter kategori kegiatan atau tahun hanya apabila metadata tersebut sudah tersedia dan relevan.
- Jangan menggantikan filter Foto dan Video dengan filter kategori.
- Jangan membuat kategori, tahun, atau metadata palsu hanya untuk mengikuti mockup.

### C. Media Gallery Grid

Gunakan layout editorial gallery yang menonjolkan foto dan video sebagai konten utama.

Pada desktop:

- Gunakan grid empat kolom sebagai struktur dasar.
- Jika tersedia media featured yang layak ditampilkan, gunakan satu item dengan span dua kolom pada baris pertama.
- Media lainnya mengikuti grid yang proporsional seperti referensi.
- Hindari pola masonry yang menyebabkan alignment berantakan.
- Jangan memaksakan featured item apabila jumlah atau jenis media tidak mendukung.
- Pastikan media dengan judul pendek maupun panjang memiliki alignment yang konsisten.

Pada tablet:

- Gunakan dua atau tiga kolom sesuai ruang tersedia.

Pada mobile:

- Gunakan satu atau dua kolom sesuai ukuran layar dan keterbacaan.

### D. Media Cards

Setiap item galeri menampilkan:

- Foto atau thumbnail video.
- Judul kegiatan.
- Tanggal kegiatan atau publikasi apabila tersedia.

Styling:

- Gunakan aspect ratio yang konsisten.
- Prioritaskan media sebagai elemen visual utama.
- Gunakan border radius sesuai design system.
- Gunakan subtle border apabila diperlukan.
- Hindari shadow berlebihan.
- Hindari padding yang terlalu besar.
- Judul harus mudah dibaca dengan font weight yang proporsional.
- Gunakan metadata tanggal yang lebih kecil.
- Pertahankan tinggi dan alignment card antar-item.

### E. Photo Interaction

- Foto dapat dibuka melalui lightbox atau image viewer.
- Gunakan komponen existing apabila tersedia.
- Sediakan tombol tutup yang mudah ditemukan.
- Dukung navigasi antar-foto apabila sesuai dengan implementasi existing.
- Dukung keyboard Escape untuk menutup viewer.
- Pastikan foto dapat ditampilkan secara utuh tanpa distorsi.
- Jangan mengubah kualitas atau keaslian foto.

### F. Video Interaction

- Pertahankan dukungan video existing, termasuk integrasi YouTube apabila sudah digunakan.
- Tampilkan thumbnail video dengan aspect ratio 16:9.
- Gunakan play button overlay yang proporsional.
- Hindari label VIDEO merah yang terlalu dominan apabila play button sudah cukup menjelaskan jenis media.
- Gunakan thumbnail aktual dari sumber video.
- Jangan menggunakan gambar AI atau thumbnail palsu.
- Jangan memutar video secara otomatis.
- Hindari memuat seluruh iframe video ketika halaman pertama kali dibuka.
- Gunakan lazy loading atau deferred loading untuk menjaga performa.
- Pastikan video player atau modal dapat digunakan dengan baik pada desktop dan mobile.
- Tangani video yang tidak tersedia dengan fallback yang jelas.

### G. Empty State & Pagination

- Jika kategori Foto belum memiliki data, tampilkan empty state sederhana.
- Jika kategori Video belum memiliki data, gunakan pola empty state yang sama.
- Jangan mengisi galeri menggunakan konten buatan.
- Gunakan pagination existing apabila tersedia.
- Pertahankan filter ketika pengguna berpindah halaman.
- Pastikan pagination memiliki styling konsisten dengan website.

---

## 6. Strict Anti AI Slop Rules

Seluruh perubahan wajib mengikuti aturan berikut:

1. Jangan menghasilkan desain generik yang menyerupai template website buatan AI.
2. Jangan menambahkan gradient berlebihan.
3. Jangan menambahkan neon glow, glassmorphism, atau efek dekoratif yang tidak sesuai dengan design system.
4. Overlay pada foto diperbolehkan untuk keterbacaan dan mengikuti referensi.
5. Jangan menggunakan bento grid tanpa kebutuhan fungsional. Featured gallery grid pada referensi diperbolehkan.
6. Jangan membungkus setiap section ke dalam card.
7. Hindari card di dalam card tanpa alasan yang jelas.
8. Jangan menggunakan badge dan pill secara berlebihan.
9. Jangan menggunakan border radius besar pada seluruh elemen.
10. Jangan menggunakan shadow berlebihan.
11. Jangan menggunakan floating elements yang tidak memiliki fungsi.
12. Jangan menambahkan decorative shapes atau background pattern yang tidak diperlukan.
13. Jangan menggunakan whitespace berlebihan.
14. Jangan membuat halaman terlalu padat atas nama efisiensi ruang.
15. Jangan membuat hero section terlalu besar.
16. Jangan menggunakan animasi yang mengganggu pengguna.
17. Jangan menambahkan emoji sebagai elemen UI.
18. Jangan menambahkan icon pada setiap teks tanpa tujuan yang jelas.
19. Jangan menambahkan section hanya untuk mengisi ruang kosong.
20. Jangan membuat copywriting marketing generik.
21. Jangan membuat statistik, prestasi, berita, atau informasi sekolah palsu.
22. Jangan menggunakan aset AI-generated atau stock image sebagai pengganti foto asli sekolah.
23. Jangan mengganti, meregenerasi, atau memodifikasi logo sekolah.
24. Jangan memaksakan semua halaman memiliki layout identik.
25. Jangan mengorbankan usability demi estetika.
26. Jangan melakukan redesign bagian yang tidak termasuk scope.
27. Jangan menambahkan fitur kompleks hanya karena terlihat menarik pada mockup.

Setiap keputusan visual harus memiliki tujuan fungsional, informasional, atau hierarki yang jelas.

Prioritaskan kualitas desain melalui:

- Typography.
- Composition.
- Alignment.
- Proportion.
- Visual hierarchy.
- Consistent spacing.
- Intentional color usage.
- Authentic photography.
- Information clarity.

Target akhir adalah desain yang terlihat seperti hasil pekerjaan professional UI/UX designer, bukan hasil generasi template AI.

---

## 7. Visual Fidelity Rules

Ketiga gambar referensi merupakan acuan utama implementasi.

Prioritaskan kesamaan pada:

- Struktur layout.
- Penempatan section.
- Proporsi antar-kolom.
- Tinggi hero.
- Visual hierarchy.
- Alignment.
- Typography scale.
- Spacing.
- Warna dan karakter visual.
- Penempatan media.
- Struktur card.
- Timeline prestasi.
- Sidebar berita terkait.
- Komposisi gallery grid.

Jangan melakukan reinterpretasi kreatif yang menghasilkan desain berbeda jauh dari referensi.

Namun, jangan menyalin secara literal:

- Foto siswa atau kegiatan yang terdapat pada mockup.
- Logo yang tergambar pada mockup.
- Nama, tanggal, atau berita ilustratif.
- Metadata yang tidak tersedia.
- Jumlah prestasi atau galeri ilustratif.

Gunakan aset asli dan data dinamis dari CMS.

Mockup merupakan referensi visual, bukan sumber data.

Apabila ada perbedaan antara referensi dan keterbatasan data aktual, pertahankan komposisi desain sedekat mungkin tanpa membuat data palsu atau mengorbankan fungsi existing.

---

## 8. Technical Constraints

- Gunakan stack dan arsitektur project yang sudah tersedia.
- Pelajari komponen Vue, layout Inertia, Tailwind utilities, dan design tokens existing.
- Gunakan reusable components sebelum membuat komponen baru.
- Jangan membuat duplikasi styling yang tidak diperlukan.
- Jangan menambahkan dependency baru tanpa kebutuhan yang jelas.
- Jangan mengubah database schema hanya untuk mengikuti mockup.
- Jangan mengubah business logic CMS, authorization, dan alur publik yang sudah berjalan, kecuali benar-benar diperlukan.
- Apabila diperlukan penyesuaian backend untuk berita terkait atau metadata, lakukan perubahan minimal dan tetap mengikuti arsitektur existing.
- Pertahankan SEO, semantic HTML, metadata artikel, dan performa website.
- Pertahankan fungsi navigasi dan visibilitas menu sesuai business rules.
- Jangan mengubah halaman Beranda, Tentang Sekolah, daftar Ekskul, daftar Berita, PPDB, atau dashboard seluruh role.
- Hindari perubahan global yang menyebabkan regression pada halaman di luar scope.

---

## 9. Accessibility & Responsive Quality

Pastikan:

- Kontras warna teks memadai.
- Focus state terlihat jelas.
- Elemen interaktif dapat diakses melalui keyboard.
- Icon-only button memiliki accessible label.
- Gambar memiliki alt text yang sesuai.
- Modal atau lightbox dapat ditutup menggunakan Escape.
- Touch target nyaman pada mobile.
- Tidak ada horizontal overflow.
- Tidak ada layout shift berlebihan.
- Tidak ada nested scrolling yang tidak diperlukan.
- Tidak ada elemen yang tertutup navbar atau footer.
- Tidak ada text clipping pada judul panjang.

Lakukan verifikasi minimal pada viewport:

- Desktop: 1440px.
- Laptop: 1280px.
- Tablet: 768px.
- Mobile: 390px.

---

## 10. Implementation Workflow

Kerjakan secara bertahap dengan urutan:

1. Audit ketiga halaman existing dan design system.
2. Pelajari ketiga gambar referensi secara detail.
3. Identifikasi reusable components yang dapat digunakan.
4. Implementasikan halaman Detail Berita.
5. Lakukan visual verification dan functional testing.
6. Implementasikan halaman Detail Ekstrakurikuler.
7. Lakukan visual verification dan functional testing.
8. Implementasikan halaman Galeri.
9. Lakukan visual verification dan functional testing.
10. Periksa konsistensi ketiga halaman.
11. Jalankan build produksi dan pengujian regresi yang relevan.

Jangan memperluas scope ke halaman lain.

---

## 11. Playwright Visual Verification

Gunakan Playwright untuk membuka hasil implementasi secara langsung di browser.

Ambil screenshot pada viewport desktop dan mobile untuk setiap halaman.

Bandingkan screenshot hasil implementasi dengan gambar referensi, terutama:

- Komposisi layout.
- Proporsi hero.
- Posisi dan ukuran komponen.
- Visual hierarchy.
- Lebar container.
- Spacing.
- Typography.
- Warna.
- Responsive behavior.

Jika hasil masih berbeda secara signifikan dari referensi, lakukan koreksi visual sebelum menyatakan pekerjaan selesai.

Uji juga:

- Navigasi breadcrumb.
- Tombol kembali.
- Social sharing dan salin tautan.
- Berita terkait.
- Filter galeri.
- Photo lightbox.
- Video player.
- Pagination apabila tersedia.
- Empty state.
- Halaman dengan data lengkap dan data minimal.
- Browser console error.
- HTTP error.
- Horizontal overflow.

Gunakan data simulasi untuk pengujian yang memerlukan perubahan data. Jangan mengubah data sekolah asli untuk kebutuhan QA.

---

## 12. Definition of Done

Pekerjaan dianggap selesai apabila:

- Ketiga halaman telah diimplementasikan dengan high visual fidelity terhadap referensi.
- Tema dan identitas visual website tetap terjaga.
- Seluruh konten menggunakan aset dan data aktual.
- Tidak ada AI slop atau dekorasi yang tidak diperlukan.
- Layout desktop, tablet, dan mobile berfungsi dengan baik.
- Seluruh fungsi existing tetap berjalan.
- Fitur interaktif yang ditambahkan telah diuji.
- Tidak ditemukan regression baru pada pengujian yang relevan.
- Build produksi berhasil.
- Screenshot hasil akhir tersedia.
- Hasil implementasi, batas pengujian, dan pekerjaan tersisa terdokumentasi di PROGRES.md.

Simpan checkpoint di PROGRES.md setiap menyelesaikan satu halaman. Jangan menunggu seluruh pekerjaan selesai untuk menyimpan checkpoint.

Apabila usage limit atau keterbatasan lain menginterupsi pekerjaan, pastikan kondisi terakhir, file yang berubah, hasil pengujian, dan pekerjaan yang belum selesai telah terdokumentasi dengan jelas.

FINAL OBJECTIVE:

Deliver a high-fidelity, intentional, professional, authentic, and cohesive school website experience. Follow the supplied visual references closely while preserving the existing design system, original school assets, functionality, and data integrity.

Visual fidelity is the priority. Creative reinterpretation is not.

Gunakan referensi visual berikut sebagai acuan utama implementasi:

- `docs/design-references/news-detail.png` — Halaman Detail Berita.
- `docs/design-references/extracurricular-detail.png` — Halaman Detail Ekstrakurikuler.
- `docs/design-references/gallery.png` — Halaman Galeri.

Wajib inspeksi ketiga gambar sebelum melakukan perubahan. Gunakan mockup sebagai visual blueprint, bukan sekadar inspirasi.

Bandingkan screenshot hasil implementasi melalui Playwright dengan masing-masing referensi. Lakukan koreksi apabila terdapat perbedaan visual yang signifikan.

Gunakan aset asli sekolah dan data CMS aktual. Jangan menggunakan gambar mockup sebagai aset website.