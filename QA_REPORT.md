# Audit fungsional sistem sekolah

Audit menggunakan salinan SQLite QA terpisah dan sesi Playwright per peran. Data fixture dan nominal pada laporan adalah simulasi.

## Hasil dan batas bukti

Baseline Laravel pada SQLite in-memory menghasilkan 288 tes lulus dan 16 gagal (804 assertion). Setelah perbaikan, seluruh 306 tes lulus (847 assertion). Build produksi Vite dan precache PWA berhasil. Pemulihan suite mencakup konstruktor surat yang usang, fixture status surat/rapor, kontrak logout dan registrasi publik yang dinonaktifkan. Tes surat membentuk status melalui permintaan dan persetujuan yang sebenarnya; registrasi memeriksa bahwa akun tidak tersimpan.

| Temuan | Severity | Dampak awal dan akar masalah | Perbaikan dan bukti |
|---|---|---|---|
| Daftar wilayah PPDB gagal dimuat | Tinggi | Pada jaringan terputus fetch provinsi ditolak tanpa penanganan, dropdown kosong dan alamat wajib tidak bisa dilanjutkan. Kegagalan tingkat berikutnya hanya masuk konsol. | Pesan kontekstual dan tombol Coba lagi memuat ulang tingkat yang gagal. Playwright 390 px memutus permintaan pertama, memulihkannya dengan data wilayah simulasi, lalu menyelesaikan lima langkah dan tiga unggahan sampai tersimpan. [Screenshot](docs/qa/ppdb-retry-390.png) |
| Tagihan PPDB periode mendatang masuk tahun berjalan | Tinggi | Penerimaan memakai tahun aktif global untuk tagihan; konversi siswa kemudian hanya mengaitkan student_id. Akibatnya tagihan dapat berada di luar periode masuk siswa. | Tagihan baru memakai tahun periode penerimaan, dengan fallback tahun aktif untuk konfigurasi lama tanpa tahun. Tes regresi memeriksa nominal, calon peserta dan tahun tujuan sebelum aktivasi. Tagihan historis tidak dimigrasi otomatis. |
| Siswa kehilangan jalur ke rapor setelah tahun ditutup | Sedang | Daftar dan detail semester selalu membaca tahun aktif. Rekaman persetujuan masih ada, tetapi siswa tidak memiliki tautan arsip. Pesan status juga mengarahkan tanggung jawab publikasi ke guru. | Daftar arsip menautkan semester dan tahun secara eksplisit. Detail memeriksa pemilik dan status approved. Tes menutup tahun, membuka arsip, lalu membuktikan draf tetap tidak tersedia. |

## Alur lintas peran

| Alur | Bukti yang diperiksa |
|---|---|
| A. Guru kelas | Operator mengonfigurasi kurikulum, membuat rombel, menempatkan siswa dan guru kelas, lalu membuat komponen. Guru memasukkan 91. Kamad menyiapkan draf, wali mengajukan, Kamad menyetujui. Siswa melihat 91 dan PDF. Absensi di aplikasi adalah absensi guru sendiri. |
| B. Guru bidang | Dua guru pada rombel tingkat 4 mengisi dua komponen dengan nilai 83 dan 97. Kamad dan wali memproses rapor; kedua nilai dan berkas PDF diperiksa dari akun siswa. Pilihan massal lintas rombel sudah diuji pada checkpoint sebelumnya di PROGRES.md. |
| C. Keuangan | Transaksi tunai pada tagihan Rp450.000 diperiksa sampai cicilan, pelunasan, dan kuitansi PDF siswa. Tagihan baru Rp37.000 diikuti permintaan tunai siswa dan kuitansi. UI Midtrans menampilkan verifikasi setelah callback sukses simulasi. Settlement penyedia dan pengiriman pesan nyata tetap di luar lingkungan simulasi. |
| D. PPDB | Form pendaftaran dengan unggahan sintetis, penerimaan operator, pembuatan siswa untuk periode aktif, penagihan uang masuk dan pengecekan publik menggunakan nomor pendaftaran. Detail per langkah ada pada ledger transaksi. |
| E. Tahun ajaran | Checkpoint 26 November membuktikan promosi tanpa rombel, kelulusan, penempatan tahun baru, dan riwayat termasuk tingkat 5 ke 6. Uji arsip rapor menggunakan data sendiri. |
| F. CMS | Operator menerbitkan artikel; sesi pengunjung menemukan artikel dan membuka detailnya. Bukti terdahulu memeriksa sinkronisasi avatar dan slideshow CMS pada Tentang, Galeri, dan Ekstrakurikuler, termasuk tanpa foto dan setelah perubahan unggahan. |
| G. Absensi dan honor | 21 hari hadir disiapkan sebagai data awal. Guru mencatat hari kerja ke-22 lewat kalender. Keuangan menghasilkan slip total Rp720.000 dengan uang transport Rp220.000. Kamad melihat entri guru yang sama. PDF diperiksa. |

## Lingkungan dan pekerjaan terbuka

Seluruh nominal simulasi. Browser Chromium mengakses salinan SQLite QA dan menggunakan konteks pengguna terpisah. Data wilayah eksternal dimodelkan untuk pengujian pemulihan. Email dan pengiriman pesan eksternal tidak dijalankan. Status transaksi di bawah memerlukan hasil pengguna atau data persisten; HTTP 200 saja hanya memberi bukti muat. Ukuran layar diperiksa dengan emulasi. GPS fisik, transaksi settlement penyedia nyata, dan pengantaran WhatsApp ke perangkat tidak diuji. Fitur layanan eksternal yang membutuhkan kredensial berstatus BLOCKED untuk pengujian penyedia. Rincian CRUD, dialog, aksi massal, dan ekspor tanpa entri transaksi atau tes spesifik tetap NOT TESTED di browser. Matriks aksi perlu dilanjutkan untuk interaksi tersebut.

## Regresi otomatis per modul

Suite Laravel menggunakan SQLite in-memory. Angka menunjukkan kasus yang lulus di tiap kelas uji.

| Kelas uji | Kasus PASS |
|---|---|
| `Tests\Unit\ExampleTest` | 1 |
| `Tests\Unit\Services\AcademicYearServiceTest` | 13 |
| `Tests\Unit\Services\AssessmentComponentServiceTest` | 6 |
| `Tests\Unit\Services\ClassroomServiceTest` | 13 |
| `Tests\Unit\Services\InvoiceServiceTest` | 9 |
| `Tests\Unit\Services\LetterServiceTest` | 12 |
| `Tests\Unit\Services\LetterTemplateServiceTest` | 5 |
| `Tests\Unit\Services\LetterTypeServiceTest` | 5 |
| `Tests\Unit\Services\PaymentServiceTest` | 6 |
| `Tests\Unit\Services\PaymentTypeServiceTest` | 9 |
| `Tests\Unit\Services\PredicateConfigServiceTest` | 5 |
| `Tests\Unit\Services\ReportCardServiceTest` | 6 |
| `Tests\Unit\Services\SchoolSettingServiceTest` | 5 |
| `Tests\Unit\Services\StudentAssessmentServiceTest` | 7 |
| `Tests\Unit\Services\StudentServiceTest` | 5 |
| `Tests\Unit\Services\SubjectServiceTest` | 4 |
| `Tests\Unit\Services\TeacherServiceTest` | 5 |
| `Tests\Unit\Services\TeacherSubjectServiceTest` | 6 |
| `Tests\Feature\Auth\AuthenticationTest` | 4 |
| `Tests\Feature\Auth\EmailVerificationTest` | 3 |
| `Tests\Feature\Auth\PasswordConfirmationTest` | 3 |
| `Tests\Feature\Auth\PasswordResetTest` | 4 |
| `Tests\Feature\Auth\PasswordUpdateTest` | 2 |
| `Tests\Feature\Auth\RegistrationTest` | 2 |
| `Tests\Feature\CurriculumFlowTest` | 2 |
| `Tests\Feature\ExampleTest` | 1 |
| `Tests\Feature\Http\Controllers\Guru\AssessmentControllerTest` | 8 |
| `Tests\Feature\Http\Controllers\Guru\ReportCardControllerTest` | 7 |
| `Tests\Feature\Http\Controllers\Kamad\AcademicYearControllerTest` | 8 |
| `Tests\Feature\Http\Controllers\Kamad\LetterControllerTest` | 8 |
| `Tests\Feature\Http\Controllers\Kamad\ReportCardControllerTest` | 8 |
| `Tests\Feature\Http\Controllers\Keuangan\InvoiceControllerTest` | 5 |
| `Tests\Feature\Http\Controllers\Keuangan\PaymentControllerTest` | 7 |
| `Tests\Feature\Http\Controllers\Keuangan\PaymentTypeControllerTest` | 9 |
| `Tests\Feature\Http\Controllers\Operator\AcademicYearControllerTest` | 7 |
| `Tests\Feature\Http\Controllers\Operator\ClassroomControllerTest` | 8 |
| `Tests\Feature\Http\Controllers\Operator\LetterControllerTest` | 6 |
| `Tests\Feature\Http\Controllers\Operator\LetterTemplateControllerTest` | 8 |
| `Tests\Feature\Http\Controllers\Operator\LetterTypeControllerTest` | 8 |
| `Tests\Feature\Http\Controllers\Operator\StudentControllerTest` | 11 |
| `Tests\Feature\Http\Controllers\Operator\SubjectControllerTest` | 6 |
| `Tests\Feature\Http\Controllers\Operator\TeacherControllerTest` | 7 |
| `Tests\Feature\Http\Controllers\Operator\TeacherSubjectControllerTest` | 7 |
| `Tests\Feature\Http\Controllers\Siswa\InvoiceControllerTest` | 5 |
| `Tests\Feature\Http\Controllers\Siswa\LetterControllerTest` | 8 |
| `Tests\Feature\Http\Controllers\Siswa\PaymentControllerTest` | 3 |
| `Tests\Feature\Http\Controllers\Siswa\ReportCardControllerTest` | 7 |
| `Tests\Feature\ProfileTest` | 5 |
| `Tests\Feature\PublicAboutTest` | 2 |
| `Tests\Feature\PublicActivityDirectoryTest` | 2 |
| `Tests\Feature\PublicEditorialTest` | 3 |

## Matriks inventaris awal

Sumber: route:list --except-vendor, menu dashboard dan halaman Vue. Setiap baris merepresentasikan satu operasi. Status awal NOT TESTED; ledger pengujian di bawah melengkapi matriks berdasarkan metode dan URI. Endpoint file, callback dan JSON dibedakan dari layar.

| Peran/modul | Operasi | Route | Nama | Sidebar | Bukti browser sesi ini |
|---|---|---|---|---| --- |
| Publik / bersama | GET | / | welcome | - | PASS muat; lihat ledger |
| Publik / bersama | GET | /berita | berita.index | - | PASS muat; lihat ledger |
| Publik / bersama | GET | /berita/{post:slug} | berita.show | - | PASS muat; lihat ledger |
| Publik / bersama | GET | /confirm-password | password.confirm | - | NOT TESTED |
| Publik / bersama | POST | /confirm-password | - | - | NOT TESTED |
| Publik / bersama | GET | /ekskul | ekskul | - | PASS muat; lihat ledger |
| Publik / bersama | GET | /ekskul/{extracurricular} | ekskul.show | - | PASS muat; lihat ledger |
| Publik / bersama | POST | /email/verification-notification | verification.send | - | NOT TESTED |
| Publik / bersama | GET | /forgot-password | password.request | - | PASS muat; lihat ledger |
| Publik / bersama | POST | /forgot-password | password.email | - | NOT TESTED |
| Publik / bersama | GET | /galeri | galeri | - | PASS muat; lihat ledger |
| guru | GET | /guru/assessments | guru.assessments.index | Ya | PASS muat; lihat ledger |
| guru | POST | /guru/assessments/{assessmentComponent}/bulk | guru.assessments.bulk-store | - | PASS aksi |
| guru | GET | /guru/assessments/{classroom}/{assessmentComponent} | guru.assessments.show | - | PASS muat; lihat ledger |
| guru | GET | /guru/attendance | guru.attendance.index | Ya | PASS muat; lihat ledger |
| guru | POST | /guru/attendance | guru.attendance.store | Ya | PASS aksi |
| guru | GET | /guru/attendance/history | guru.attendance.history | - | PASS muat; lihat ledger |
| guru | PATCH | /guru/attendance/{attendance} | guru.attendance.update | - | NOT TESTED |
| guru | DELETE | /guru/attendance/{attendance} | guru.attendance.destroy | - | NOT TESTED |
| guru | GET | /guru/dashboard | guru.dashboard | Ya | PASS muat; lihat ledger |
| guru | GET | /guru/report-cards | guru.report-cards.index | Ya | PASS muat; lihat ledger |
| guru | GET | /guru/report-cards/{reportCard}/export | guru.report-cards.export | - | NOT TESTED |
| guru | PATCH | /guru/report-cards/{reportCard}/notes | guru.report-cards.update-notes | - | NOT TESTED |
| guru | PATCH | /guru/report-cards/{reportCard}/submit | guru.report-cards.submit | - | PASS aksi |
| kamad | GET | /kamad/academic-years | kamad.academic-years.index | Ya | PASS muat; lihat ledger |
| kamad | PATCH | /kamad/academic-years/{academicYear}/activate | kamad.academic-years.activate | - | PASS aksi |
| kamad | PATCH | /kamad/academic-years/{academicYear}/approve | kamad.academic-years.approve | - | PASS aksi |
| kamad | PATCH | /kamad/academic-years/{academicYear}/return | kamad.academic-years.return | - | NOT TESTED |
| kamad | GET | /kamad/dashboard | kamad.dashboard | Ya | PASS muat; lihat ledger |
| kamad | GET | /kamad/honorariums | kamad.honorariums.index | Ya | PASS muat; lihat ledger |
| kamad | GET | /kamad/letters | kamad.letters.index | Ya | PASS muat; lihat ledger |
| kamad | PATCH | /kamad/letters/{letter}/approve | kamad.letters.approve | - | NOT TESTED |
| kamad | GET | /kamad/letters/{letter}/pdf | kamad.letters.pdf | - | NOT TESTED |
| kamad | PATCH | /kamad/letters/{letter}/reject | kamad.letters.reject | - | NOT TESTED |
| kamad | GET | /kamad/ppdb | kamad.ppdb.index | Ya | PASS muat; lihat ledger |
| kamad | GET | /kamad/report-cards | kamad.report-cards.index | Ya | PASS muat; lihat ledger |
| kamad | POST | /kamad/report-cards/generate-selected | kamad.report-cards.generate-selected | - | NOT TESTED |
| kamad | PATCH | /kamad/report-cards/{classroom}/approve-all | kamad.report-cards.approve-all | - | PASS aksi |
| kamad | POST | /kamad/report-cards/{classroom}/generate | kamad.report-cards.generate | - | PASS aksi |
| kamad | PATCH | /kamad/report-cards/{reportCard}/approve | kamad.report-cards.approve | - | NOT TESTED |
| kamad | GET | /kamad/report-cards/{reportCard}/review | kamad.report-cards.review | - | PASS muat; lihat ledger |
| kamad | GET | /kamad/teacher-attendances/recap | kamad.teacher-attendances.recap | Ya | PASS muat; lihat ledger |
| keuangan | GET | /keuangan/dashboard | keuangan.dashboard | Ya | PASS muat; lihat ledger |
| keuangan | GET | /keuangan/honorariums | keuangan.honorariums.index | Ya | PASS muat; lihat ledger |
| keuangan | POST | /keuangan/honorariums/generate | keuangan.honorariums.generate | - | NOT TESTED |
| keuangan | POST | /keuangan/honorariums/generate-all | keuangan.honorariums.generate-all | - | PASS aksi |
| keuangan | POST | /keuangan/honorariums/mark-all-paid | keuangan.honorariums.mark-all-paid | - | NOT TESTED |
| keuangan | POST | /keuangan/honorariums/send-all-slips | keuangan.honorariums.send-all-slips | - | NOT TESTED |
| keuangan | DELETE | /keuangan/honorariums/{honorarium} | keuangan.honorariums.destroy | - | NOT TESTED |
| keuangan | PATCH | /keuangan/honorariums/{honorarium}/mark-paid | keuangan.honorariums.mark-paid | - | NOT TESTED |
| keuangan | POST | /keuangan/honorariums/{honorarium}/send-slip | keuangan.honorariums.send-slip | - | NOT TESTED |
| keuangan | GET | /keuangan/honorariums/{honorarium}/slip | keuangan.honorariums.slip | - | PASS aksi |
| keuangan | GET | /keuangan/invoices | keuangan.invoices.index | Ya | PASS muat; lihat ledger |
| keuangan | POST | /keuangan/invoices/send-spp-reminders | keuangan.invoices.send-spp-reminders | - | NOT TESTED |
| keuangan | POST | /keuangan/invoices/{invoice}/payments | keuangan.payments.store | - | PASS aksi |
| keuangan | GET | /keuangan/invoices/{invoice}/receipt | keuangan.payments.receipt | - | PASS muat; lihat ledger |
| keuangan | GET | /keuangan/invoices/{invoice}/receipt/pdf | keuangan.payments.receipt-pdf | - | NOT TESTED |
| keuangan | GET | /keuangan/invoices/{student} | keuangan.invoices.show | - | PASS muat; lihat ledger |
| keuangan | GET | /keuangan/payment-types | keuangan.payment-types.index | Ya | PASS muat; lihat ledger |
| keuangan | POST | /keuangan/payment-types | keuangan.payment-types.store | Ya | PASS aksi |
| keuangan | POST | /keuangan/payment-types/generate-spp | keuangan.payment-types.generate-spp | - | NOT TESTED |
| keuangan | PUT | /keuangan/payment-types/{payment_type} | keuangan.payment-types.update | - | NOT TESTED |
| keuangan | DELETE | /keuangan/payment-types/{payment_type} | keuangan.payment-types.destroy | - | NOT TESTED |
| keuangan | DELETE | /keuangan/payments/{payment} | keuangan.payments.destroy | - | NOT TESTED |
| keuangan | GET | /keuangan/ppdb-invoices | keuangan.ppdb-invoices.index | Ya | PASS muat; lihat ledger |
| keuangan | GET | /keuangan/ppdb-invoices/{invoice}/history | keuangan.ppdb-invoices.history | - | PASS aksi |
| keuangan | GET | /keuangan/reports/export | keuangan.reports.export | - | NOT TESTED |
| Publik / bersama | GET | /login | login | - | PASS muat; lihat ledger |
| Publik / bersama | POST | /login | - | - | PASS aksi |
| Publik / bersama | POST | /logout | logout | - | PASS aksi |
| Publik / bersama | GET | /manifest.json | pwa.manifest | - | NOT TESTED |
| Publik / bersama | POST | /midtrans/callback | midtrans.callback | - | NOT TESTED |
| Publik / bersama | GET | /notifications/poll | notifications.poll | - | NOT TESTED |
| Publik / bersama | PATCH | /notifications/read-all | notifications.read-all | - | NOT TESTED |
| Publik / bersama | PATCH | /notifications/{notification}/read | notifications.read | - | NOT TESTED |
| operator | GET | /operator/academic-years | operator.academic-years.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/academic-years | operator.academic-years.store | Ya | PASS aksi |
| operator | PATCH | /operator/academic-years/{academicYear} | operator.academic-years.update | - | NOT TESTED |
| operator | DELETE | /operator/academic-years/{academicYear} | operator.academic-years.destroy | - | NOT TESTED |
| operator | GET | /operator/assessment-components | operator.assessment-components.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/assessment-components | operator.assessment-components.store | Ya | PASS aksi |
| operator | PUT | /operator/assessment-components/{assessment_component} | operator.assessment-components.update | - | NOT TESTED |
| operator | DELETE | /operator/assessment-components/{assessment_component} | operator.assessment-components.destroy | - | NOT TESTED |
| operator | GET | /operator/classrooms | operator.classrooms.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/classrooms | operator.classrooms.store | Ya | PASS aksi |
| operator | GET | /operator/classrooms/{classroom} | operator.classrooms.show | - | PASS muat; lihat ledger |
| operator | PUT | /operator/classrooms/{classroom} | operator.classrooms.update | - | NOT TESTED |
| operator | DELETE | /operator/classrooms/{classroom} | operator.classrooms.destroy | - | NOT TESTED |
| operator | POST | /operator/classrooms/{classroom}/assign-guru-kelas | operator.classrooms.assign-guru-kelas | - | NOT TESTED |
| operator | POST | /operator/classrooms/{classroom}/assign-students | operator.classrooms.assign-students | - | PASS aksi |
| operator | POST | /operator/classrooms/{classroom}/assign-wali-kelas | operator.classrooms.assign-wali-kelas | - | NOT TESTED |
| operator | GET | /operator/classrooms/{classroom}/available-students | operator.classrooms.available-students | - | NOT TESTED |
| operator | GET | /operator/classrooms/{classroom}/available-teachers | operator.classrooms.available-teachers | - | NOT TESTED |
| operator | PATCH | /operator/classrooms/{classroom}/move-students | operator.classrooms.move-students | - | NOT TESTED |
| operator | DELETE | /operator/classrooms/{classroom}/remove-students | operator.classrooms.remove-students | - | NOT TESTED |
| operator | PATCH | /operator/classrooms/{classroom}/subjects/{subject}/teacher | operator.classrooms.subjects.assign-teacher | - | NOT TESTED |
| operator | GET | /operator/curriculum | operator.curriculum.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/curriculum/{academicYear}/copy | operator.curriculum.copy | - | NOT TESTED |
| operator | PUT | /operator/curriculum/{academicYear}/{grade} | operator.curriculum.update | - | PASS aksi |
| operator | GET | /operator/dashboard | operator.dashboard | Ya | PASS muat; lihat ledger |
| operator | GET | /operator/extracurriculars | operator.extracurriculars.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/extracurriculars | operator.extracurriculars.store | Ya | NOT TESTED |
| operator | GET | /operator/extracurriculars/create | operator.extracurriculars.create | - | PASS muat; lihat ledger |
| operator | GET | /operator/extracurriculars/{extracurricular} | operator.extracurriculars.show | - | PASS muat; lihat ledger |
| operator | PUT | /operator/extracurriculars/{extracurricular} | operator.extracurriculars.update | - | NOT TESTED |
| operator | DELETE | /operator/extracurriculars/{extracurricular} | operator.extracurriculars.destroy | - | NOT TESTED |
| operator | POST | /operator/extracurriculars/{extracurricular}/achievements | operator.extracurriculars.achievements.store | - | NOT TESTED |
| operator | PATCH | /operator/extracurriculars/{extracurricular}/achievements/{achievement} | operator.extracurriculars.achievements.update | - | NOT TESTED |
| operator | DELETE | /operator/extracurriculars/{extracurricular}/achievements/{achievement} | operator.extracurriculars.achievements.destroy | - | NOT TESTED |
| operator | GET | /operator/extracurriculars/{extracurricular}/edit | operator.extracurriculars.edit | - | PASS muat; lihat ledger |
| operator | POST | /operator/extracurriculars/{extracurricular}/photos | operator.extracurriculars.photos.store | - | NOT TESTED |
| operator | DELETE | /operator/extracurriculars/{extracurricular}/photos/{photo} | operator.extracurriculars.photos.destroy | - | NOT TESTED |
| operator | GET | /operator/letter-templates | operator.letter-templates.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/letter-templates | operator.letter-templates.store | Ya | NOT TESTED |
| operator | GET | /operator/letter-templates/create | operator.letter-templates.create | - | PASS muat; lihat ledger |
| operator | PUT | /operator/letter-templates/{letter_template} | operator.letter-templates.update | - | NOT TESTED |
| operator | DELETE | /operator/letter-templates/{letter_template} | operator.letter-templates.destroy | - | NOT TESTED |
| operator | GET | /operator/letter-templates/{letter_template}/edit | operator.letter-templates.edit | - | PASS muat; lihat ledger |
| operator | GET | /operator/letter-types | operator.letter-types.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/letter-types | operator.letter-types.store | Ya | NOT TESTED |
| operator | PUT | /operator/letter-types/{letter_type} | operator.letter-types.update | - | NOT TESTED |
| operator | DELETE | /operator/letter-types/{letter_type} | operator.letter-types.destroy | - | NOT TESTED |
| operator | GET | /operator/letters | operator.letters.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/letters/notification | operator.letters.store-notification | - | NOT TESTED |
| operator | GET | /operator/letters/{letter}/pdf | operator.letters.pdf | - | NOT TESTED |
| operator | PATCH | /operator/letters/{letter}/submit | operator.letters.submit | - | NOT TESTED |
| operator | GET | /operator/ppdb | operator.ppdb.index | Ya | PASS muat; lihat ledger |
| operator | PATCH | /operator/ppdb/registrations/{registration}/accept | operator.ppdb.accept | - | PASS aksi |
| operator | GET | /operator/ppdb/registrations/{registration}/document/{type} | operator.ppdb.document | - | NOT TESTED |
| operator | PATCH | /operator/ppdb/registrations/{registration}/reject | operator.ppdb.reject | - | NOT TESTED |
| operator | PATCH | /operator/ppdb/registrations/{registration}/waitlist | operator.ppdb.waitlist | - | NOT TESTED |
| operator | POST | /operator/ppdb/settings | operator.ppdb.save-setting | - | PASS aksi |
| operator | GET | /operator/predicate-configs | operator.predicate-configs.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/predicate-configs/{academicYear}/sync | operator.predicate-configs.sync | - | NOT TESTED |
| operator | GET | /operator/school-galleries | operator.school-galleries.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/school-galleries | operator.school-galleries.store | Ya | NOT TESTED |
| operator | DELETE | /operator/school-galleries/{school_gallery} | operator.school-galleries.destroy | - | NOT TESTED |
| operator | GET | /operator/school-posts | operator.school-posts.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/school-posts | operator.school-posts.store | Ya | PASS aksi |
| operator | GET | /operator/school-posts/create | operator.school-posts.create | - | PASS muat; lihat ledger |
| operator | GET | /operator/school-posts/{post} | operator.school-posts.show | - | PASS muat; lihat ledger |
| operator | PUT | /operator/school-posts/{post} | operator.school-posts.update | - | NOT TESTED |
| operator | DELETE | /operator/school-posts/{post} | operator.school-posts.destroy | - | NOT TESTED |
| operator | GET | /operator/school-posts/{post}/edit | operator.school-posts.edit | - | PASS muat; lihat ledger |
| operator | POST | /operator/school-posts/{post}/images | operator.school-posts.images.store | - | NOT TESTED |
| operator | DELETE | /operator/school-posts/{post}/images/{image} | operator.school-posts.images.destroy | - | NOT TESTED |
| operator | PATCH | /operator/school-posts/{post}/toggle-publish | operator.school-posts.toggle-publish | - | NOT TESTED |
| operator | GET | /operator/school-settings | operator.school-settings.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/school-settings | operator.school-settings.save | Ya | NOT TESTED |
| operator | POST | /operator/school-settings/hero-photos | operator.hero-photos.store | - | NOT TESTED |
| operator | DELETE | /operator/school-settings/hero-photos/{heroPhoto} | operator.hero-photos.destroy | - | NOT TESTED |
| operator | GET | /operator/staff | operator.staff.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/staff | operator.staff.store | Ya | NOT TESTED |
| operator | PUT | /operator/staff/{user} | operator.staff.update | - | NOT TESTED |
| operator | DELETE | /operator/staff/{user} | operator.staff.destroy | - | NOT TESTED |
| operator | GET | /operator/students | operator.students.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/students | operator.students.store | Ya | NOT TESTED |
| operator | POST | /operator/students/bulk-generate-accounts | operator.students.bulk-generate-accounts | - | NOT TESTED |
| operator | POST | /operator/students/bulk-reset-accounts | operator.students.bulk-reset-accounts | - | NOT TESTED |
| operator | GET | /operator/students/create | operator.students.create | - | PASS muat; lihat ledger |
| operator | GET | /operator/students/export | operator.students.export.form | - | NOT TESTED |
| operator | POST | /operator/students/export | operator.students.export | - | NOT TESTED |
| operator | GET | /operator/students/import | operator.students.import.form | - | PASS muat; lihat ledger |
| operator | POST | /operator/students/import/confirm | operator.students.import.confirm | - | NOT TESTED |
| operator | POST | /operator/students/import/preview | operator.students.import.preview | - | NOT TESTED |
| operator | GET | /operator/students/import/template | operator.students.import.template | - | NOT TESTED |
| operator | GET | /operator/students/{student} | operator.students.show | - | PASS muat; lihat ledger |
| operator | PUT | /operator/students/{student} | operator.students.update | - | NOT TESTED |
| operator | DELETE | /operator/students/{student} | operator.students.destroy | - | NOT TESTED |
| operator | PATCH | /operator/students/{student}/assign-classroom | operator.students.assign-classroom | - | NOT TESTED |
| operator | POST | /operator/students/{student}/generate-account | operator.students.generate-account | - | NOT TESTED |
| operator | GET | /operator/subjects | operator.subjects.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/subjects | operator.subjects.store | Ya | PASS aksi |
| operator | PUT | /operator/subjects/{subject} | operator.subjects.update | - | NOT TESTED |
| operator | DELETE | /operator/subjects/{subject} | operator.subjects.destroy | - | NOT TESTED |
| operator | GET | /operator/teacher-attendances/recap | operator.teacher-attendances.recap | Ya | PASS muat; lihat ledger |
| operator | GET | /operator/teacher-attendances/recap/export | operator.teacher-attendances.recap.export | - | NOT TESTED |
| operator | GET | /operator/teacher-subjects | operator.teacher-subjects.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/teacher-subjects | operator.teacher-subjects.store | Ya | NOT TESTED |
| operator | POST | /operator/teacher-subjects/bulk | operator.teacher-subjects.bulk | - | NOT TESTED |
| operator | GET | /operator/teacher-subjects/rooms/{classroom} | operator.teacher-subjects.room | - | PASS muat; lihat ledger |
| operator | PATCH | /operator/teacher-subjects/rooms/{classroom} | operator.teacher-subjects.room.update | - | PASS aksi |
| operator | DELETE | /operator/teacher-subjects/{teacher_subject} | operator.teacher-subjects.destroy | - | NOT TESTED |
| operator | GET | /operator/teachers | operator.teachers.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/teachers | operator.teachers.store | Ya | NOT TESTED |
| operator | POST | /operator/teachers/bulk-generate-accounts | operator.teachers.bulk-generate-accounts | - | NOT TESTED |
| operator | GET | /operator/teachers/create | operator.teachers.create | - | PASS muat; lihat ledger |
| operator | GET | /operator/teachers/export | operator.teachers.export.form | - | NOT TESTED |
| operator | POST | /operator/teachers/export | operator.teachers.export | - | NOT TESTED |
| operator | GET | /operator/teachers/import | operator.teachers.import.form | - | PASS muat; lihat ledger |
| operator | POST | /operator/teachers/import/confirm | operator.teachers.import.confirm | - | NOT TESTED |
| operator | POST | /operator/teachers/import/preview | operator.teachers.import.preview | - | NOT TESTED |
| operator | GET | /operator/teachers/import/template | operator.teachers.import.template | - | NOT TESTED |
| operator | GET | /operator/teachers/{teacher} | operator.teachers.show | - | PASS muat; lihat ledger |
| operator | PUT | /operator/teachers/{teacher} | operator.teachers.update | - | NOT TESTED |
| operator | DELETE | /operator/teachers/{teacher} | operator.teachers.destroy | - | NOT TESTED |
| operator | GET | /operator/teaching-hours | operator.teaching-hours.index | Ya | PASS muat; lihat ledger |
| operator | POST | /operator/teaching-hours | operator.teaching-hours.store | Ya | NOT TESTED |
| operator | DELETE | /operator/teaching-hours/{teachingHour} | operator.teaching-hours.destroy | - | NOT TESTED |
| Publik / bersama | PUT | /password | password.update | - | NOT TESTED |
| Publik / bersama | GET | /ppdb | ppdb.index | - | PASS muat; lihat ledger |
| Publik / bersama | GET | /ppdb/cek | ppdb.check | - | PASS muat; lihat ledger |
| Publik / bersama | GET | /ppdb/daftar | ppdb.create | - | PASS muat; lihat ledger |
| Publik / bersama | POST | /ppdb/daftar | ppdb.store | - | PASS aksi |
| Publik / bersama | GET | /profile | profile.edit | Ya | PASS muat; lihat ledger |
| Publik / bersama | PATCH | /profile | profile.update | Ya | PASS aksi |
| Publik / bersama | DELETE | /profile | profile.destroy | Ya | NOT TESTED |
| Publik / bersama | POST | /profile/avatar | profile.avatar | - | NOT TESTED |
| Publik / bersama | PUT | /profile/password | profile.password | - | NOT TESTED |
| Publik / bersama | POST | /profile/signature | profile.signature | - | NOT TESTED |
| Publik / bersama | DELETE | /profile/signature | profile.signature.delete | - | NOT TESTED |
| Publik / bersama | GET | /receipt/{code} | receipt.verify | - | PASS muat; lihat ledger |
| Publik / bersama | POST | /reset-password | password.store | - | NOT TESTED |
| Publik / bersama | GET | /reset-password/{token} | password.reset | - | NOT TESTED |
| siswa | GET | /siswa/dashboard | siswa.dashboard | Ya | PASS muat; lihat ledger |
| siswa | GET | /siswa/invoices | siswa.invoices.index | Ya | PASS muat; lihat ledger |
| siswa | POST | /siswa/invoices/{invoice}/pay | siswa.payments.initiate | - | PASS antarmuka mock; backend penyedia BLOCKED |
| siswa | GET | /siswa/invoices/{invoice}/receipt | siswa.payments.receipt | - | PASS muat; lihat ledger |
| siswa | GET | /siswa/invoices/{invoice}/receipt/pdf | siswa.payments.receipt-pdf | - | PASS aksi |
| siswa | POST | /siswa/invoices/{invoice}/request-cash | siswa.payments.request-cash | - | PASS aksi |
| siswa | POST | /siswa/invoices/{invoice}/verify-payment | siswa.payments.verify | - | NOT TESTED |
| siswa | GET | /siswa/letters | siswa.letters.index | Ya | PASS muat; lihat ledger |
| siswa | POST | /siswa/letters | siswa.letters.store | Ya | NOT TESTED |
| siswa | GET | /siswa/letters/{letter} | siswa.letters.show | - | PASS muat; lihat ledger |
| siswa | GET | /siswa/letters/{letter}/pdf | siswa.letters.pdf | - | NOT TESTED |
| siswa | PATCH | /siswa/letters/{letter}/read | siswa.letters.read | - | NOT TESTED |
| siswa | GET | /siswa/payment/finish | siswa.payments.finish | - | PASS muat; lihat ledger |
| siswa | GET | /siswa/report-cards | siswa.report-cards.index | Ya | PASS muat; lihat ledger |
| siswa | GET | /siswa/report-cards/{reportCard}/pdf | siswa.report-cards.pdf | - | PASS aksi |
| siswa | GET | /siswa/report-cards/{semester} | siswa.report-cards.show | - | PASS muat; lihat ledger |
| Publik / bersama | GET | /slip-honor/{code} | honor.verify | - | PASS muat; lihat ledger |
| Publik / bersama | GET | /temp-slip/{uuid} | honorariums.temp-slip | - | NOT TESTED |
| Publik / bersama | GET | /tentang | tentang | - | PASS muat; lihat ledger |
| Publik / bersama | GET | /verify-email | verification.notice | - | NOT TESTED |
| Publik / bersama | GET | /verify-email/{id}/{hash} | verification.verify | - | NOT TESTED |
| Publik / bersama | GET | /verify-raport/{verifyCode} | report-cards.verify | - | PASS muat; lihat ledger |
| Publik / bersama | GET | /verify/{barcodeCode} | letters.verify | - | PASS muat; lihat ledger |


## Bukti browser per halaman

Setiap baris menunjukkan satu kunjungan Chromium dengan fixture yang sesuai. Keempat lebar 1440, 1280, 768 dan 390 diperiksa dengan mengukur lebar dokumen. Pemeriksaan ini tidak mengukur keterbacaan setiap kontrol atau isi modal. Operasi pada inventaris awal tanpa bukti di bawah tetap NOT TESTED pada browser sesi ini.

| Sesi | Route | HTTP | Tampilan dan overflow |
|---|---|---|---|
| op | operator.academic-years.index | 200 | PASS, 0 viewport overflow |
| op | operator.assessment-components.index | 200 | PASS, 0 viewport overflow |
| op | operator.classrooms.index | 200 | PASS, 0 viewport overflow |
| op | operator.classrooms.show | 200 | PASS, 0 viewport overflow |
| op | operator.curriculum.index | 200 | PASS, 0 viewport overflow |
| op | operator.dashboard | 200 | PASS, 0 viewport overflow |
| op | operator.extracurriculars.index | 200 | PASS, 0 viewport overflow |
| op | operator.extracurriculars.create | 200 | PASS, 0 viewport overflow |
| op | operator.extracurriculars.show | 200 | PASS, 0 viewport overflow |
| op | operator.extracurriculars.edit | 200 | PASS, 0 viewport overflow |
| op | operator.letter-templates.index | 200 | PASS, 0 viewport overflow |
| op | operator.letter-templates.create | 200 | PASS, 0 viewport overflow |
| op | operator.letter-templates.edit | 200 | PASS, 0 viewport overflow |
| op | operator.letter-types.index | 200 | PASS, 0 viewport overflow |
| op | operator.letters.index | 200 | PASS, 0 viewport overflow |
| op | operator.ppdb.index | 200 | PASS, 0 viewport overflow |
| op | operator.predicate-configs.index | 200 | PASS, 0 viewport overflow |
| op | operator.school-galleries.index | 200 | PASS, 0 viewport overflow |
| op | operator.school-posts.index | 200 | PASS, 0 viewport overflow |
| op | operator.school-posts.create | 200 | PASS, 0 viewport overflow |
| op | operator.school-posts.show | 200 | PASS, 0 viewport overflow |
| op | operator.school-posts.edit | 200 | PASS, 0 viewport overflow |
| op | operator.school-settings.index | 200 | PASS, 0 viewport overflow |
| op | operator.staff.index | 200 | PASS, 0 viewport overflow |
| op | operator.students.index | 200 | PASS, 0 viewport overflow |
| op | operator.students.create | 200 | PASS, 0 viewport overflow |
| op | operator.students.import.form | 200 | PASS, 0 viewport overflow |
| op | operator.students.show | 200 | PASS, 0 viewport overflow |
| op | operator.subjects.index | 200 | PASS, 0 viewport overflow |
| op | operator.teacher-attendances.recap | 200 | PASS, 0 viewport overflow |
| op | operator.teacher-subjects.index | 200 | PASS, 0 viewport overflow |
| op | operator.teacher-subjects.room | 200 | PASS, 0 viewport overflow |
| op | operator.teachers.index | 200 | PASS, 0 viewport overflow |
| op | operator.teachers.create | 200 | PASS, 0 viewport overflow |
| op | operator.teachers.import.form | 200 | PASS, 0 viewport overflow |
| op | operator.teachers.show | 200 | PASS, 0 viewport overflow |
| op | operator.teaching-hours.index | 200 | PASS, 0 viewport overflow |
| op | profile.edit | 200 | PASS, 0 viewport overflow |
| lower | guru.assessments.index | 200 | PASS, 0 viewport overflow |
| lower | guru.assessments.show | 200 | PASS, 0 viewport overflow |
| lower | guru.attendance.index | 200 | PASS, 0 viewport overflow |
| lower | guru.attendance.history | 200 | PASS, 0 viewport overflow |
| lower | guru.dashboard | 200 | PASS, 0 viewport overflow |
| lower | guru.report-cards.index | 200 | PASS, 0 viewport overflow |
| lower | profile.edit | 200 | PASS, 0 viewport overflow |
| field | guru.assessments.index | 200 | PASS, 0 viewport overflow |
| field | guru.assessments.show | 200 | PASS, 0 viewport overflow |
| field | guru.attendance.index | 200 | PASS, 0 viewport overflow |
| field | guru.attendance.history | 200 | PASS, 0 viewport overflow |
| field | guru.dashboard | 200 | PASS, 0 viewport overflow |
| field | guru.report-cards.index | 200 | PASS, 0 viewport overflow |
| field | profile.edit | 200 | PASS, 0 viewport overflow |
| head | kamad.academic-years.index | 200 | PASS, 0 viewport overflow |
| head | kamad.dashboard | 200 | PASS, 0 viewport overflow |
| head | kamad.honorariums.index | 200 | PASS, 0 viewport overflow |
| head | kamad.letters.index | 200 | PASS, 0 viewport overflow |
| head | kamad.ppdb.index | 200 | PASS, 0 viewport overflow |
| head | kamad.report-cards.index | 200 | PASS, 0 viewport overflow |
| head | kamad.report-cards.review | 200 | PASS, 0 viewport overflow |
| head | kamad.teacher-attendances.recap | 200 | PASS, 0 viewport overflow |
| head | profile.edit | 200 | PASS, 0 viewport overflow |
| fin | keuangan.dashboard | 200 | PASS, 0 viewport overflow |
| fin | keuangan.honorariums.index | 200 | PASS, 0 viewport overflow |
| fin | keuangan.invoices.index | 200 | PASS, 0 viewport overflow |
| fin | keuangan.payments.receipt | 200 | PASS, 0 viewport overflow |
| fin | keuangan.invoices.show | 200 | PASS, 0 viewport overflow |
| fin | keuangan.payment-types.index | 200 | PASS, 0 viewport overflow |
| fin | keuangan.ppdb-invoices.index | 200 | PASS, 0 viewport overflow |
| fin | profile.edit | 200 | PASS, 0 viewport overflow |
| student | profile.edit | 200 | PASS, 0 viewport overflow |
| student | siswa.dashboard | 200 | PASS, 0 viewport overflow |
| student | siswa.invoices.index | 200 | PASS, 0 viewport overflow |
| student | siswa.payments.receipt | 200 | PASS, 0 viewport overflow |
| student | siswa.letters.index | 200 | PASS, 0 viewport overflow |
| student | siswa.letters.show | 200 | PASS, 0 viewport overflow |
| student | siswa.payments.finish | 200 | PASS (kembali ke tagihan tanpa transaksi), 0 viewport overflow |
| student | siswa.report-cards.index | 200 | PASS, 0 viewport overflow |
| student | siswa.report-cards.show | 200 | PASS, 0 viewport overflow |
| guest | welcome | 200 | PASS, 0 viewport overflow |
| guest | berita.index | 200 | PASS, 0 viewport overflow |
| guest | berita.show | 200 | PASS, 0 viewport overflow |
| guest | ekskul | 200 | PASS, 0 viewport overflow |
| guest | ekskul.show | 200 | PASS, 0 viewport overflow |
| guest | password.request | 200 | PASS, 0 viewport overflow |
| guest | galeri | 200 | PASS, 0 viewport overflow |
| guest | login | 200 | PASS, 0 viewport overflow |
| guest | ppdb.index | 200 | PASS, 0 viewport overflow |
| guest | ppdb.check | 200 | PASS, 0 viewport overflow |
| guest | ppdb.create | 200 | FAIL awal, layanan wilayah tidak tersedia, 0 viewport overflow |
| guest | receipt.verify | 200 | PASS, 0 viewport overflow |
| guest | honor.verify | 200 | PASS, 0 viewport overflow |
| guest | tentang | 200 | PASS, 0 viewport overflow |
| guest | report-cards.verify | 200 | PASS, 0 viewport overflow |
| guest | letters.verify | 200 | PASS, 0 viewport overflow |

## Interaksi dan transaksi

Data persisten dicocokkan dengan SQLite simulasi. Status NOT TESTED di sini mencakup percobaan yang belum menghasilkan bukti memadai. Timeout runner tidak diperlakukan sebagai kegagalan pengguna.

| Skenario | Status | Bukti aktual |
|---|---|---|
| Operator master mapel - tambah dan reload | PASS | Satu entri katalog tersimpan; ID 86 |
| Operator kurikulum tingkat 1 | PASS | Mapel baru ditemukan di konfigurasi tahun aktif |
| Operator membuat rombel 1-QA | PASS | 10 mapel diwarisi |
| Operator tempatkan siswa 1-QA | PASS | Anggota penempatan sebelumnya terlihat sesudah navigasi ulang |
| Operator pengajar 1-QA | PASS | Wali/guru kelas tersimpan; 10 mapel memiliki pengajar |
| Operator kurikulum tingkat 4 | PASS | Mapel baru ditemukan di konfigurasi tahun aktif |
| Operator membuat rombel 4-QA | PASS | 9 mapel diwarisi |
| Operator tempatkan siswa 4-QA | PASS | Penempatan dikonfirmasi dalam pivot tahun aktif |
| Operator pengajar 4-QA | PASS | Wali/guru kelas tersimpan; 2 mapel memiliki pengajar |
| Komponen Evaluasi qa-guru-a | PASS | Komponen tersimpan di kelas 8 |
| Nilai Evaluasi qa-guru-a | PASS | Praktikum Audit = 91 persisten setelah reload |
| Komponen Evaluasi qa-guru-b | PASS | Komponen tersimpan di kelas 9 |
| Nilai Evaluasi qa-guru-b | PASS | Praktikum Audit = 83 persisten setelah reload |
| Komponen Evaluasi qa-guru-c | PASS | Komponen tersimpan di kelas 9 |
| Nilai Evaluasi qa-guru-c | PASS | Matematika = 97 persisten setelah reload |
| Kamad generate 8 | PASS | Draft siswa 31 tersimpan |
| Guru ajukan 8 | PASS | Draft diajukan wali sesudah memeriksa daftar siswa |
| Persetujuan dan rapor siswa 8 | PASS | Rapor siswa memuat nilai 91 dan PDF diterima |
| PPDB gangguan wilayah, retry dan pendaftaran | PASS | Form 5 langkah tersimpan, retry memulihkan empat dropdown, dokumen sintetis |
| PPDB penerimaan operator dan cek publik | PASS | Nomor pendaftaran menampilkan Diterima di sesi publik |
| Absensi hari terakhir dan riwayat | PASS | Hari kerja terakhir dicatat hadir melalui kalender; 21 hari sebelumnya fixture. |
| Kamad generate 9 | PASS | Draft siswa 32 tersimpan |
| Guru ajukan 9 | PASS | Draft diajukan wali sesudah memeriksa daftar siswa |
| Persetujuan dan rapor siswa 9 | PASS | Rapor siswa memuat nilai 83, 97 dan PDF diterima |
| Keuangan cicilan dan pelunasan ke siswa | PASS | Tagihan 121 total Rp450000, cicilan Rp1000 disusul pelunasan, kuitansi PDF siswa valid |
| Honor dari absensi ke Kamad | PASS | 22 hari hadir, transport Rp220000, total Rp720000, PDF dan daftar Kepala Madrasah terverifikasi |
| CMS berita ke publik | PASS | Artikel yang diterbitkan operator ditemukan melalui daftar dan isinya dibuka pengunjung. |
| Jenis tagihan, permintaan tunai dan kuitansi baru | PASS | Tagihan baru Rp37.000 diterbitkan, permintaan tunai dari siswa, pencatatan keuangan dan kuitansi siswa. |
| PPDB bukti visual kegagalan wilayah | PASS | docs/qa/ppdb-retry-390.png |
| Keuangan PPDB ke riwayat dan cek status | PASS | Uang masuk Rp45000 tercatat, halaman riwayat dan status publik Lunas |
| Profil siswa dan logout | PASS | Profil tersimpan, sesi logout hilang, route dashboard kembali ke login dan sandi salah ditolak |
| Tahun baru, promosi dan arsip rapor | PASS | Siswa tingkat 1 dan 4 naik ke 2 dan 5, tahun baru tanpa penempatan, dua histori tersimpan. Rapor 91 tetap dibuka siswa dari arsip. |
| Midtrans simulasi browser | PASS | Antarmuka Snap dan kembalinya simulasi settlement menampilkan verifikasi; tidak ada pencatatan pembayaran oleh simulasi frontend. |
| Rombel tahun baru dan siswa hasil PPDB | PASS | Calon yang diterima pada periode lama telah menjadi siswa dan ikut promosi. Operator menempatkan dua siswa tingkat 2, detail memperlihatkan 1-QA dan 2-QA pada dua tahun. |

## Regresi footer publik global

Audit footer memakai salinan SQLite tersendiri dengan data profil publik sekolah dan logo resmi. Inventaris dan hasil audit sistem sebelumnya tetap menjadi checkpoint terpisah.

| Pemeriksaan | Hasil |
|---|---|
| Cakupan halaman | PASS. Beranda, Tentang, Ekskul index/detail, Galeri, Berita index/detail, PPDB, formulir daftar, dan cek status masing-masing merender satu footer. Login dan dashboard operator tidak menampilkan footer publik. |
| Navigasi | PASS. Kelima tautan Jelajahi Madrasah diklik melalui Inertia. CTA menuju PPDB, Portal Akademik menuju login, dan Buka Dashboard kembali ke dashboard operator. Anchor /#kontak mencapai Hubungi Kami. |
| Kontak dan identitas | PASS. Browser mendekode logo CMS pada sepuluh halaman, memeriksa mailto, tel dan href situs resmi. Hubungi Operator memakai email sekolah dengan telepon sebagai alternatif. Profil aktual tidak menyediakan URL Instagram, TikTok atau YouTube dan tidak memiliki koordinat lokasi. Tautan eksternal tidak dikunjungi. |
| Responsif | PASS. Grid 1 kolom pada 320/375/390 px, 2 pada 768 px, dan 4 pada 1024/1280/1440/1920 px. Lebar dokumen sesuai viewport dan posisi header sticky pada akhir halaman tetap y=0. |
| Keyboard | PASS. Tab dari CTA menuju Beranda, dengan indikator focus-visible. |
| Console dan aset | Nol pageerror dan nol kegagalan aset lokal pada navigasi yang diuji. Font Google dilaporkan diblokir CSP dan permintaan eksternal dibatasi selama simulasi. |
| Perbandingan visual | Screenshot akhir dibandingkan dengan referensi untuk komposisi CTA, warna, identitas, pembagian kolom, dan pemisah. Deskripsi memakai kalimat pembuka profil CMS dan identitas sekolah memakai logo asli. Bukti [desktop](docs/qa/footer-1440.png) dan [ponsel](docs/qa/footer-390.png). |
| Regresi otomatis | Delapan tes Laravel publik lulus dengan 206 assertion, termasuk data tambahan footer, profil kosong dan penyaringan domain internal. Build produksi Vite/PWA berhasil. |

File baru implementasi ada di resources/js/Components/PublicFooter.vue. Integrasi menggunakan resources/js/Layouts/PublicLayout.vue dan data tambahan di HandleInertiaRequests.php. Validasi situs profil yang digunakan AboutPageController dipakai bersama lewat SchoolSetting.php, dengan pemeriksaan di PublicAboutTest.php. Footer dan pemanggilan header lokal dihapus dari Welcome, Tentang, Ekskul, EkskulDetail, Galeri, Berita, BeritaDetail, Ppdb, PpdbDaftar, dan PpdbCheck. Informasi kepala sekolah dan NIP tetap tersedia pada profil Beranda.
