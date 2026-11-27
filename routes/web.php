<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\LetterPdfController;
use App\Http\Controllers\ReceiptVerifyController;
use App\Http\Controllers\HonorariumVerifyController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\GalleryPageController;
use App\Http\Controllers\ExtracurricularPageController;
use App\Http\Controllers\ExtracurricularDetailController;
use App\Http\Controllers\AboutPageController;
use App\Http\Controllers\PublicPpdbController;
use App\Http\Controllers\PublicSchoolPostController;
use App\Http\Controllers\ManifestController;
use App\Http\Controllers\Operator\PpdbController as OperatorPpdb;
use App\Http\Controllers\Operator\PpdbDocumentController;
use App\Http\Controllers\Operator\SchoolPostController as OperatorSchoolPost;
use App\Http\Controllers\Kamad\PpdbController as KamadPpdb;

// Profile
use App\Http\Controllers\ProfileController;

// Kamad
use App\Http\Controllers\Kamad\DashboardController as KamadDashboard;
use App\Http\Controllers\Kamad\AcademicYearController as KamadAcademicYear;
use App\Http\Controllers\Kamad\ReportCardController as KamadReportCard;
use App\Http\Controllers\Kamad\LetterController as KamadLetter;
use App\Http\Controllers\Kamad\HonorariumController as KamadHonorarium;
use App\Http\Controllers\Kamad\TeacherAttendanceRecapController as KamadTeacherAttendanceRecap;

// Operator
use App\Http\Controllers\Operator\DashboardController as OperatorDashboard;
use App\Http\Controllers\Operator\AcademicYearController as OperatorAcademicYear;
use App\Http\Controllers\Operator\LetterController as OperatorLetter;
use App\Http\Controllers\Operator\ClassroomController;
use App\Http\Controllers\Operator\TeacherController;
use App\Http\Controllers\Operator\TeacherSubjectController;
use App\Http\Controllers\Operator\SubjectController;
use App\Http\Controllers\Operator\StudentController;
use App\Http\Controllers\Operator\PredicateConfigController;
use App\Http\Controllers\Operator\AssessmentComponentController;
use App\Http\Controllers\Operator\SchoolSettingController;
use App\Http\Controllers\Operator\ExtracurricularController;
use App\Http\Controllers\Operator\SchoolGalleryController;
use App\Http\Controllers\Operator\LetterTypeController;
use App\Http\Controllers\Operator\LetterTemplateController;
use App\Http\Controllers\Operator\TeachingHourController;
use App\Http\Controllers\Operator\SchoolHeroPhotoController;
use App\Http\Controllers\Operator\StudentImportExportController;
use App\Http\Controllers\Operator\TeacherImportExportController;
use App\Http\Controllers\Operator\TeacherAttendanceRecapController as OperatorTeacherAttendanceRecap;
use App\Http\Controllers\Operator\StaffController;

// Keuangan
use App\Http\Controllers\Keuangan\DashboardController as KeuanganDashboard;
use App\Http\Controllers\Keuangan\InvoiceController as KeuanganInvoice;
use App\Http\Controllers\Keuangan\PaymentController as KeuanganPayment;
use App\Http\Controllers\Keuangan\PaymentTypeController;
use App\Http\Controllers\Keuangan\ReportController as KeuanganReport;
use App\Http\Controllers\Keuangan\HonorariumController as KeuanganHonorarium;
use App\Http\Controllers\Keuangan\PpdbInvoiceController as KeuanganPpdbInvoice;

// Guru
use App\Http\Controllers\Guru\DashboardController as GuruDashboard;
use App\Http\Controllers\Guru\ReportCardController as GuruReportCard;
use App\Http\Controllers\Guru\AssessmentController;
use App\Http\Controllers\Guru\AttendanceController as GuruAttendance;

// Siswa
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Siswa\ReportCardController as SiswaReportCard;
use App\Http\Controllers\Siswa\InvoiceController as SiswaInvoice;
use App\Http\Controllers\Siswa\PaymentController as SiswaPayment;
use App\Http\Controllers\Siswa\LetterController as SiswaLetter;

// PWA Manifest
Route::get('/manifest.json', ManifestController::class)->name('pwa.manifest');

// Landing page
Route::get('/', WelcomeController::class)->name('welcome');
Route::get('/tentang', AboutPageController::class)->name('tentang');
Route::get('/galeri', GalleryPageController::class)->name('galeri');
Route::get('/ekskul', ExtracurricularPageController::class)->name('ekskul');
Route::get('/ekskul/{extracurricular}', ExtracurricularDetailController::class)->name('ekskul.show');

// Berita & Pengumuman public
Route::get('/berita', [PublicSchoolPostController::class, 'index'])->name('berita.index');
Route::get('/berita/{post:slug}', [PublicSchoolPostController::class, 'show'])->name('berita.show');

// PPDB public — rate limit: 10 submit/menit per IP
Route::get('/ppdb', [PublicPpdbController::class, 'index'])->name('ppdb.index');
Route::get('/ppdb/daftar', [PublicPpdbController::class, 'create'])->name('ppdb.create');
Route::post('/ppdb/daftar', [PublicPpdbController::class, 'store'])->middleware('throttle:10,1')->name('ppdb.store');
Route::get('/ppdb/cek', [PublicPpdbController::class, 'check'])->middleware('throttle:30,1')->name('ppdb.check');

// Verify barcode letters — rate limit: 30 req/menit per IP
Route::get('verify/{barcodeCode}', [KamadLetter::class, 'verify'])
    ->middleware('throttle:30,1')
    ->name('letters.verify');

// Verify receipt kwitansi pembayaran — rate limit: 30 req/menit per IP
Route::get('receipt/{code}', [ReceiptVerifyController::class, 'show'])
    ->middleware('throttle:30,1')
    ->name('receipt.verify');

// Verify slip honor — rate limit: 30 req/menit per IP
Route::get('slip-honor/{code}', [HonorariumVerifyController::class, 'show'])
    ->middleware('throttle:30,1')
    ->name('honor.verify');

// Temp slip PDF — diakses Fonnte saat kirim WA, wajib signed URL (expire 10 menit)
Route::get('temp-slip/{uuid}', [KeuanganHonorarium::class, 'serveTempSlip'])
    ->middleware(['signed', 'throttle:10,1'])
    ->name('honorariums.temp-slip');

// Verify raport — rate limit: 30 req/menit per IP
Route::get('verify-raport/{verifyCode}', [KamadReportCard::class, 'verify'])
    ->middleware('throttle:30,1')
    ->name('report-cards.verify');

// Midtrans callback — rate limit: 60 req/menit (Midtrans bisa retry)
Route::post('midtrans/callback', [SiswaPayment::class, 'callback'])
    ->middleware('throttle:60,1')
    ->name('midtrans.callback');

// Middleware auth + verified untuk semua route 
Route::middleware(['auth', 'verified'])->group(function () {

    // Kamad Routes
    Route::middleware('role:kamad')->prefix('kamad')->name('kamad.')->group(function () {
        Route::get('/dashboard', KamadDashboard::class)->name('dashboard');
        // Approve Tahun Ajaran
        Route::get('/academic-years', [KamadAcademicYear::class, 'index'])->name('academic-years.index');
        Route::patch('/academic-years/{academicYear}/return', [KamadAcademicYear::class, 'requestRevision'])->name('academic-years.return');
        Route::patch('/academic-years/{academicYear}/approve', [KamadAcademicYear::class, 'approve'])->name('academic-years.approve');
        Route::patch('/academic-years/{academicYear}/activate', [KamadAcademicYear::class, 'activate'])->name('academic-years.activate');

        // Report Card
        Route::get('/report-cards', [KamadReportCard::class, 'index'])->name('report-cards.index');
        Route::get('/report-cards/{reportCard}/review', [KamadReportCard::class, 'review'])->name('report-cards.review');
        Route::post('/report-cards/generate-selected', [KamadReportCard::class, 'generateSelected'])->name('report-cards.generate-selected');
        Route::post('/report-cards/{classroom}/generate', [KamadReportCard::class, 'generate'])->name('report-cards.generate');
        Route::patch('/report-cards/{reportCard}/approve', [KamadReportCard::class, 'approve'])->name('report-cards.approve');
        Route::patch('/report-cards/{classroom}/approve-all', [KamadReportCard::class, 'approveAll'])->name('report-cards.approve-all');

        // Letter Approvals
        Route::get('letters', [KamadLetter::class, 'index'])->name('letters.index');
        Route::patch('letters/{letter}/approve', [KamadLetter::class, 'approve'])->name('letters.approve');
        Route::patch('letters/{letter}/reject', [KamadLetter::class, 'reject'])->name('letters.reject');
        Route::get('letters/{letter}/pdf', [LetterPdfController::class, 'download'])->name('letters.pdf');

        // Honor Guru (view only)
        Route::get('honorariums', [KamadHonorarium::class, 'index'])->name('honorariums.index');

        // PPDB (view only)
        Route::get('ppdb', [KamadPpdb::class, 'index'])->name('ppdb.index');

        // Rekap Absensi Guru (view only)
        Route::get('teacher-attendances/recap', KamadTeacherAttendanceRecap::class)->name('teacher-attendances.recap');
    });

    // Operator Routes
    Route::middleware('role:operator')->prefix('operator')->name('operator.')->group(function () {
        Route::get('/dashboard', OperatorDashboard::class)->name('dashboard');

        // Create Tahun Ajaran
        Route::get('/academic-years', [OperatorAcademicYear::class, 'index'])->name('academic-years.index');
        Route::patch('/academic-years/{academicYear}', [OperatorAcademicYear::class, 'update'])->name('academic-years.update');
        Route::delete('/academic-years/{academicYear}', [OperatorAcademicYear::class, 'destroy'])->name('academic-years.destroy');
        Route::post('/academic-years', [OperatorAcademicYear::class, 'store'])->name('academic-years.store');

        // Teacher import/export (BEFORE resource route)
        Route::get('teachers/export', [TeacherImportExportController::class, 'exportForm'])->name('teachers.export.form');
        Route::post('teachers/export', [TeacherImportExportController::class, 'doExport'])->name('teachers.export');
        Route::get('teachers/import', [TeacherImportExportController::class, 'importForm'])->name('teachers.import.form');
        Route::get('teachers/import/template', [TeacherImportExportController::class, 'downloadTemplate'])->name('teachers.import.template');
        Route::post('teachers/import/preview', [TeacherImportExportController::class, 'preview'])->name('teachers.import.preview');
        Route::post('teachers/import/confirm', [TeacherImportExportController::class, 'confirm'])->name('teachers.import.confirm');

        // Create Guru
        Route::post('teachers/bulk-generate-accounts', [TeacherController::class, 'bulkGenerateAccounts'])
            ->name('teachers.bulk-generate-accounts');
        Route::resource('teachers', TeacherController::class)->except(['edit']);

        // Create Kelas
        Route::resource('classrooms', ClassroomController::class)->except(['create', 'edit']);
        Route::get('classrooms/{classroom}/available-students', [ClassroomController::class, 'availableStudents'])
             ->name('classrooms.available-students');
        Route::post('classrooms/{classroom}/assign-students', [ClassroomController::class, 'assignStudents'])
             ->name('classrooms.assign-students');
        Route::patch('classrooms/{classroom}/move-students', [ClassroomController::class, 'moveStudents'])
             ->name('classrooms.move-students');
        Route::delete('classrooms/{classroom}/remove-students', [ClassroomController::class, 'removeStudents'])
             ->name('classrooms.remove-students');
        Route::post('classrooms/{classroom}/assign-guru-kelas', [ClassroomController::class, 'assignGuruKelas'])
             ->name('classrooms.assign-guru-kelas');
        Route::post('classrooms/{classroom}/assign-wali-kelas', [ClassroomController::class, 'assignWaliKelas'])
             ->name('classrooms.assign-wali-kelas');
        Route::get('classrooms/{classroom}/available-teachers', [ClassroomController::class, 'availableTeachers'])
             ->name('classrooms.available-teachers');

        // Subject management per classroom
        Route::controller(\App\Http\Controllers\Operator\CurriculumController::class)->group(function () {
            Route::get('curriculum', 'index')->name('curriculum.index');
            Route::put('curriculum/{academicYear}/{grade}', 'update')->whereNumber('grade')->name('curriculum.update');
            Route::post('curriculum/{academicYear}/copy', 'copy')->name('curriculum.copy');
            Route::post('teacher-subjects/bulk', 'assign')->name('teacher-subjects.bulk');
        });
        Route::patch('classrooms/{classroom}/subjects/{subject}/teacher', [ClassroomController::class, 'assignSubjectTeacher'])
             ->name('classrooms.subjects.assign-teacher');

        // Create Mata Pelajaran
        Route::resource('subjects', SubjectController::class)->except(['create', 'edit', 'show']);

        // Student import/export (BEFORE resource route)
        Route::get('students/export', [StudentImportExportController::class, 'exportForm'])->name('students.export.form');
        Route::post('students/export', [StudentImportExportController::class, 'doExport'])->name('students.export');
        Route::get('students/import', [StudentImportExportController::class, 'importForm'])->name('students.import.form');
        Route::get('students/import/template', [StudentImportExportController::class, 'downloadTemplate'])->name('students.import.template');
        Route::post('students/import/preview', [StudentImportExportController::class, 'preview'])->name('students.import.preview');
        Route::post('students/import/confirm', [StudentImportExportController::class, 'confirm'])->name('students.import.confirm');

        // Create Siswa
        Route::post('students/bulk-generate-accounts', [StudentController::class, 'bulkGenerateAccounts'])
            ->name('students.bulk-generate-accounts');
        Route::post('students/bulk-reset-accounts', [StudentController::class, 'bulkResetAccounts'])
            ->name('students.bulk-reset-accounts');
        Route::resource('students', StudentController::class)->except(['edit']);
        Route::patch('students/{student}/assign-classroom', [StudentController::class, 'assignClassroom'])
            ->name('students.assign-classroom');
        Route::post('students/{student}/generate-account', [StudentController::class, 'generateAccount'])
            ->name('students.generate-account');

        // Teacher-Subject Assignment
        Route::get('teacher-subjects/rooms/{classroom}', [TeacherSubjectController::class, 'editRoom'])->name('teacher-subjects.room');
        Route::patch('teacher-subjects/rooms/{classroom}', [TeacherSubjectController::class, 'updateRoom'])->name('teacher-subjects.room.update');
        Route::resource('teacher-subjects', TeacherSubjectController::class)
            ->only(['index', 'store', 'destroy']);

        // Create Assessment Component & Predicate Config
        Route::get('/predicate-configs', [PredicateConfigController::class, 'index'])->name('predicate-configs.index');
        Route::post('/predicate-configs/{academicYear}/sync', [PredicateConfigController::class, 'sync'])->name('predicate-configs.sync');
        Route::resource('assessment-components', AssessmentComponentController::class)->except(['create', 'edit', 'show']);

        // Letter Types & Templates Settings
        Route::get('school-settings', [SchoolSettingController::class, 'index'])->name('school-settings.index');
        Route::post('school-settings', [SchoolSettingController::class, 'save'])->name('school-settings.save');
        Route::post('school-settings/hero-photos', [SchoolHeroPhotoController::class, 'store'])->name('hero-photos.store');
        Route::delete('school-settings/hero-photos/{heroPhoto}', [SchoolHeroPhotoController::class, 'destroy'])->name('hero-photos.destroy');
        Route::resource('extracurriculars', ExtracurricularController::class);
        Route::post('extracurriculars/{extracurricular}/photos', [ExtracurricularController::class, 'storePhoto'])->name('extracurriculars.photos.store');
        Route::delete('extracurriculars/{extracurricular}/photos/{photo}', [ExtracurricularController::class, 'destroyPhoto'])->name('extracurriculars.photos.destroy');
        Route::post('extracurriculars/{extracurricular}/achievements', [ExtracurricularController::class, 'storeAchievement'])->name('extracurriculars.achievements.store');
        Route::patch('extracurriculars/{extracurricular}/achievements/{achievement}', [ExtracurricularController::class, 'updateAchievement'])->name('extracurriculars.achievements.update');
        Route::delete('extracurriculars/{extracurricular}/achievements/{achievement}', [ExtracurricularController::class, 'destroyAchievement'])->name('extracurriculars.achievements.destroy');
        Route::resource('school-galleries', SchoolGalleryController::class)->only(['index', 'store', 'destroy']);
        Route::resource('letter-types', LetterTypeController::class)->except(['create', 'edit', 'show']);
        Route::resource('letter-templates', LetterTemplateController::class)->except(['show']);
        Route::get('letters', [OperatorLetter::class, 'index'])->name('letters.index');
        Route::post('letters/notification', [OperatorLetter::class, 'storeNotification'])->name('letters.store-notification');
        Route::patch('letters/{letter}/submit', [OperatorLetter::class, 'submitForApproval'])->name('letters.submit');
        Route::get('letters/{letter}/pdf', [LetterPdfController::class, 'download'])->name('letters.pdf');

        // Jam Pelajaran Guru
        Route::get('teaching-hours', [TeachingHourController::class, 'index'])->name('teaching-hours.index');
        Route::post('teaching-hours', [TeachingHourController::class, 'store'])->name('teaching-hours.store');
        Route::delete('teaching-hours/{teachingHour}', [TeachingHourController::class, 'destroy'])->name('teaching-hours.destroy');

        // Berita & Pengumuman
        Route::get('school-posts', [OperatorSchoolPost::class, 'index'])->name('school-posts.index');
        Route::get('school-posts/create', [OperatorSchoolPost::class, 'create'])->name('school-posts.create');
        Route::post('school-posts', [OperatorSchoolPost::class, 'store'])->name('school-posts.store');
        Route::get('school-posts/{post}/edit', [OperatorSchoolPost::class, 'edit'])->name('school-posts.edit');
        Route::get('school-posts/{post}', [OperatorSchoolPost::class, 'show'])->name('school-posts.show');
        Route::put('school-posts/{post}', [OperatorSchoolPost::class, 'update'])->name('school-posts.update');
        Route::delete('school-posts/{post}', [OperatorSchoolPost::class, 'destroy'])->name('school-posts.destroy');
        Route::patch('school-posts/{post}/toggle-publish', [OperatorSchoolPost::class, 'togglePublish'])->name('school-posts.toggle-publish');
        Route::post('school-posts/{post}/images', [OperatorSchoolPost::class, 'storeImage'])->name('school-posts.images.store');
        Route::delete('school-posts/{post}/images/{image}', [OperatorSchoolPost::class, 'destroyImage'])->name('school-posts.images.destroy');

        // Rekap Absensi Guru
        Route::get('teacher-attendances/recap', [OperatorTeacherAttendanceRecap::class, 'index'])->name('teacher-attendances.recap');
        Route::get('teacher-attendances/recap/export', [OperatorTeacherAttendanceRecap::class, 'export'])->name('teacher-attendances.recap.export');

        // PPDB
        Route::get('ppdb', [OperatorPpdb::class, 'index'])->name('ppdb.index');
        Route::post('ppdb/settings', [OperatorPpdb::class, 'saveSetting'])->name('ppdb.save-setting');
        Route::patch('ppdb/registrations/{registration}/accept', [OperatorPpdb::class, 'accept'])->name('ppdb.accept');
        Route::patch('ppdb/registrations/{registration}/reject', [OperatorPpdb::class, 'reject'])->name('ppdb.reject');
        Route::patch('ppdb/registrations/{registration}/waitlist', [OperatorPpdb::class, 'waitlist'])->name('ppdb.waitlist');
        Route::get('ppdb/registrations/{registration}/document/{type}', [PpdbDocumentController::class, 'show'])->name('ppdb.document');

        // Staff management (kamad & keuangan accounts)
        Route::get('staff', [StaffController::class, 'index'])->name('staff.index');
        Route::post('staff', [StaffController::class, 'store'])->name('staff.store');
        Route::put('staff/{user}', [StaffController::class, 'update'])->name('staff.update');
        Route::delete('staff/{user}', [StaffController::class, 'destroy'])->name('staff.destroy');
    });

    // TU Keuangan Routes
    Route::middleware('role:tu_keuangan')->prefix('keuangan')->name('keuangan.')->group(function () {

        // Dashboard
        Route::get('/dashboard', KeuanganDashboard::class)->name('dashboard');

        // Payment Types & Invoices
        Route::resource('payment-types', PaymentTypeController::class)->except(['create', 'edit', 'show']);
        Route::post('payment-types/generate-spp', [PaymentTypeController::class, 'generateSpp'])->name('payment-types.generate-spp');
        Route::get('invoices', [KeuanganInvoice::class, 'index'])->name('invoices.index');
        Route::get('invoices/{student}', [KeuanganInvoice::class, 'show'])->name('invoices.show');
        Route::post('invoices/{invoice}/payments', [KeuanganPayment::class, 'store'])->middleware('throttle:20,1')->name('payments.store');
        Route::delete('payments/{payment}', [KeuanganPayment::class, 'destroy'])->name('payments.destroy');
        Route::get('invoices/{invoice}/receipt', [KeuanganPayment::class, 'receipt'])->name('payments.receipt');
        Route::get('invoices/{invoice}/receipt/pdf', [KeuanganPayment::class, 'receiptPdf'])->name('payments.receipt-pdf');
        Route::get('reports/export', [KeuanganReport::class, 'export'])->name('reports.export');

        // SPP Reminder WA
        Route::post('invoices/send-spp-reminders', [KeuanganInvoice::class, 'sendSppReminders'])->name('invoices.send-spp-reminders');

        // Honor Guru
        // PPDB Invoices
        Route::get('ppdb-invoices', [KeuanganPpdbInvoice::class, 'index'])->name('ppdb-invoices.index');
        Route::get('ppdb-invoices/{invoice}/history', [KeuanganPpdbInvoice::class, 'history'])->name('ppdb-invoices.history');

        Route::get('honorariums', [KeuanganHonorarium::class, 'index'])->name('honorariums.index');
        Route::post('honorariums/generate', [KeuanganHonorarium::class, 'generate'])->name('honorariums.generate');
        Route::post('honorariums/generate-all', [KeuanganHonorarium::class, 'generateAll'])->name('honorariums.generate-all');
        Route::post('honorariums/mark-all-paid', [KeuanganHonorarium::class, 'markAllPaid'])->name('honorariums.mark-all-paid');
        Route::post('honorariums/send-all-slips', [KeuanganHonorarium::class, 'sendAllSlips'])->name('honorariums.send-all-slips');
        Route::patch('honorariums/{honorarium}/mark-paid', [KeuanganHonorarium::class, 'markPaid'])->name('honorariums.mark-paid');
        Route::delete('honorariums/{honorarium}', [KeuanganHonorarium::class, 'destroy'])->name('honorariums.destroy');
        Route::get('honorariums/{honorarium}/slip', [KeuanganHonorarium::class, 'downloadSlip'])->name('honorariums.slip');
        Route::post('honorariums/{honorarium}/send-slip', [KeuanganHonorarium::class, 'sendSlip'])->name('honorariums.send-slip');
    });

    // Guru Routes
    Route::middleware('role:guru')->prefix('guru')->name('guru.')->group(function () {

        // Dashboard
        Route::get('/dashboard', GuruDashboard::class)->name('dashboard');

        // Raport
        Route::get('/assessments', [AssessmentController::class, 'index'])->name('assessments.index');
        Route::get('/assessments/{classroom}/{assessmentComponent}', [AssessmentController::class, 'show'])->name('assessments.show');
        Route::post('/assessments/{assessmentComponent}/bulk', [AssessmentController::class, 'bulkStore'])->middleware('throttle:30,1')->name('assessments.bulk-store');
        Route::get('/report-cards', [GuruReportCard::class, 'index'])->name('report-cards.index');
        Route::patch('/report-cards/{reportCard}/notes', [GuruReportCard::class, 'updateNotes'])->name('report-cards.update-notes');
        Route::patch('/report-cards/{reportCard}/submit', [GuruReportCard::class, 'submit'])->name('report-cards.submit');
        Route::get('/report-cards/{reportCard}/export', [GuruReportCard::class, 'export'])->name('report-cards.export');

        // Absensi Guru
        Route::get('/attendance', [GuruAttendance::class, 'index'])->name('attendance.index');
        Route::get('/attendance/history', [GuruAttendance::class, 'history'])->name('attendance.history');
        Route::post('/attendance', [GuruAttendance::class, 'store'])->name('attendance.store');
        Route::patch('/attendance/{attendance}', [GuruAttendance::class, 'update'])->name('attendance.update');
        Route::delete('/attendance/{attendance}', [GuruAttendance::class, 'destroy'])->name('attendance.destroy');
    });

    // Siswa Routes
    Route::middleware('role:siswa')->prefix('siswa')->name('siswa.')->group(function () {

        // Dashboard
        Route::get('/dashboard', SiswaDashboard::class)->name('dashboard');

        // Raport
        Route::get('/report-cards', [SiswaReportCard::class, 'index'])->name('report-cards.index');
        Route::get('/report-cards/{reportCard}/pdf', [SiswaReportCard::class, 'download'])->name('report-cards.pdf');
        Route::get('/report-cards/{semester}', [SiswaReportCard::class, 'show'])->name('report-cards.show');

        // Pembayaran
        Route::get('invoices', [SiswaInvoice::class, 'index'])->name('invoices.index');
        Route::post('invoices/{invoice}/request-cash', [SiswaPayment::class, 'requestCash'])->name('payments.request-cash');
        Route::post('invoices/{invoice}/pay', [SiswaPayment::class, 'initiate'])->middleware('throttle:10,1')->name('payments.initiate');
        Route::post('invoices/{invoice}/verify-payment', [SiswaPayment::class, 'verify'])->name('payments.verify');
        Route::get('payment/finish', [SiswaPayment::class, 'finish'])->name('payments.finish');
        Route::get('invoices/{invoice}/receipt', [SiswaPayment::class, 'receipt'])->name('payments.receipt');
        Route::get('invoices/{invoice}/receipt/pdf', [SiswaPayment::class, 'receiptPdf'])->name('payments.receipt-pdf');

        // Request Letters
        Route::get('letters', [SiswaLetter::class, 'index'])->name('letters.index');
        Route::post('letters', [SiswaLetter::class, 'store'])->name('letters.store');
        Route::get('letters/{letter}', [SiswaLetter::class, 'show'])->name('letters.show');
        Route::patch('letters/{letter}/read', [SiswaLetter::class, 'markAsRead'])->name('letters.read');
        Route::get('letters/{letter}/pdf', [LetterPdfController::class, 'download'])->name('letters.pdf');
    });

    // Notifications (semua role)
    Route::get('notifications/poll', [NotificationController::class, 'poll'])->middleware('throttle:60,1')->name('notifications.poll');
    Route::patch('notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::patch('notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Profile (semua role bisa akses)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::post('/profile/signature', [ProfileController::class, 'updateSignature'])->name('profile.signature');
    Route::delete('/profile/signature', [ProfileController::class, 'deleteSignature'])->name('profile.signature.delete');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
