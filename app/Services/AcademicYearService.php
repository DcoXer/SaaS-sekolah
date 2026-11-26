<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\Invoice;
use App\Models\PpdbRegistration;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AcademicYearService
{
    public function __construct(private StudentService $studentService) {}
    public function getAll(): Collection
    {
        return AcademicYear::latest()->get();
    }

    public function getActive(): ?AcademicYear
    {
        return AcademicYear::where('status', 'active')->first();
    }

    public function create(array $data): AcademicYear
    {
        return AcademicYear::create([
            'name'       => $data['name'],
            'start_date' => $data['start_date'],
            'end_date'   => $data['end_date'],
            'status'     => 'pending',
        ]);
    }

    private function editableYear(AcademicYear $year): AcademicYear
    {
        $locked = AcademicYear::lockForUpdate()->findOrFail($year->id);
        if (!$locked->isPending() || $locked->approved_at) {
            throw ValidationException::withMessages(['action' => 'Pengajuan sudah diproses. Muat ulang halaman untuk melihat status terbaru.']);
        }
        return $locked;
    }

    public function revise(AcademicYear $year, array $data): void
    {
        DB::transaction(function () use ($year, $data) {
            $locked = $this->editableYear($year);
            $locked->fill($data);
            $locked->revision_note = null;
            $locked->save();
        });
    }

    public function requestRevision(AcademicYear $year, string $note): void
    {
        DB::transaction(function () use ($year, $note) {
            $locked = $this->editableYear($year);
            $locked->revision_note = $note;
            $locked->save();
        });
    }

    public function cancel(AcademicYear $year): void
    {
        DB::transaction(function () use ($year) {
            $locked = $this->editableYear($year);
            foreach (['ppdb_settings', 'classrooms', 'student_classrooms', 'assessment_components', 'report_cards',
                'predicate_configs', 'payment_types', 'teacher_subjects', 'student_assessments', 'invoices',
                'teacher_teaching_hours', 'teacher_honorariums'] as $table) {
                if (DB::table($table)->where('academic_year_id', $year->id)->exists()) {
                    throw ValidationException::withMessages(['action' => 'Pengajuan sudah digunakan oleh data sekolah. Gunakan Ubah pengajuan untuk memperbaikinya.']);
                }
            }
            $locked->delete();
        });
    }

    public function activationPreview(AcademicYear $target): array
    {
        $previous = $this->getActive();
        $active = Student::where('status', 'active');
        $enrolled = $previous ? $this->enrolledStudents($previous->id) : null;
        $promoted = $enrolled ? (clone $enrolled)->whereBetween('grade', [1, 5])->count() : 0;
        $graduated = $enrolled ? (clone $enrolled)->where('grade', 6)->count() : 0;
        $incoming = $this->acceptedApplicants($target->id)->count();
        $unplaced = $active->whereDoesntHave('classrooms', fn ($q) => $q->where('classrooms.academic_year_id', $target->id));
        if ($enrolled) {
            $unplaced->whereNotIn('students.id', (clone $enrolled)->whereBetween('grade', [1, 6])->select('students.id'));
        }

        return [
            'previous' => $previous?->name, 'promoted' => $promoted, 'graduated' => $graduated,
            'incoming' => $incoming, 'unplaced' => $unplaced->count() + $promoted + $incoming,
        ];
    }

    private function enrolledStudents(int $yearId): \Illuminate\Database\Eloquent\Builder
    {
        return Student::where('status', 'active')->whereHas('classrooms',
            fn ($query) => $query->where('classrooms.academic_year_id', $yearId));
    }

    private function acceptedApplicants(int $yearId): \Illuminate\Database\Eloquent\Builder
    {
        return PpdbRegistration::where('status', 'accepted')->whereNull('student_id')
            ->whereHas('ppdbSetting', fn ($query) => $query->where('academic_year_id', $yearId));
    }

    public function approve(AcademicYear $academicYear): void
    {
        $updated = AcademicYear::whereKey($academicYear->id)->where('status', 'pending')
            ->whereNull('approved_at')->whereNull('revision_note')->update(['approved_at' => now()]);

        if (!$updated) {
            throw ValidationException::withMessages(['action' => 'Pengajuan ini sudah diproses.']);
        }
    }

    public function activate(AcademicYear $academicYear): void
    {
        DB::transaction(function () use ($academicYear) {
            $years = AcademicYear::orderBy('id')->lockForUpdate()->get();
            $target = $years->findOrFail($academicYear->id);
            $today = now('Asia/Jakarta')->toDateString();

            if (!$target->isPending() || !$target->approved_at) {
                throw ValidationException::withMessages(['action' => 'Hanya pengajuan yang sudah disetujui yang dapat diaktifkan.']);
            }
            if ($today < $target->start_date->toDateString() || $today > $target->end_date->toDateString()) {
                throw ValidationException::withMessages(['action' => 'Aktivasi hanya tersedia selama periode tahun ajaran.']);
            }

            $previousActiveYear = $years->firstWhere('status', 'active');
            if ($previousActiveYear && $previousActiveYear->end_date->toDateString() >= $today) {
                throw ValidationException::withMessages(['action' => 'Tahun ajaran aktif belum berakhir.']);
            }
            $previousActiveYear?->update(['status' => 'closed']);
            $target->update(['status' => 'active']);

            // Auto promosi siswa yang terdaftar di tahun ajaran yang baru saja ditutup
            if ($previousActiveYear) {
                $this->promoteStudents($previousActiveYear->id, $target->id);
            }

            // Convert pendaftar PPDB yang diterima → jadi siswa baru grade 1
            $this->convertAcceptedPpdbToStudents($target->id);
        });
    }

    public function convertAcceptedPpdbToStudents(int $academicYearId): void
    {
        // Ambil semua pendaftar PPDB yang diterima dan belum diconvert jadi siswa
        $registrations = $this->acceptedApplicants($academicYearId)->lockForUpdate()->get();

        foreach ($registrations as $reg) {
            // Kalau email sudah dipakai akun lain, buat siswa tanpa akun user
            $email = $reg->parent_email;
            if ($email && User::where('email', $email)->exists()) {
                $email = null;
            }

            $student = $this->studentService->create([
                'name'          => $reg->full_name,
                'nik'           => $reg->nik_siswa,
                'gender'        => $reg->gender === 'male' ? 'L' : 'P',
                'birth_place'   => $reg->birth_place,
                'birth_date'    => $reg->birth_date?->toDateString(),
                'address'       => $reg->address,
                'father_name'   => $reg->father_name,
                'mother_name'   => $reg->mother_name,
                'guardian_name' => $reg->parent_name,
                'parent_phone'  => $reg->parent_phone,
                'grade'         => 1, // PPDB selalu masuk kelas 1
                'email'         => $email,
                'parent_name'   => $reg->parent_name,
                'password'      => null,
            ]);

            $reg->update(['student_id' => $student->id]);

            // Transfer invoice uang masuk dari ppdb_registration ke student
            // ppdb_registration_id tetap dipertahankan sebagai marker invoice PPDB
            Invoice::where('ppdb_registration_id', $reg->id)
                ->whereNull('student_id')
                ->update(['student_id' => $student->id]);
        }
    }

    private function promoteStudents(int $previousYearId, int $newYearId): void
    {
        $graduating = $this->enrolledStudents($previousYearId)->where('grade', 6)->with('user')->get();
        foreach ($graduating as $student) {
            $student->update(['status' => 'alumni']);
            if ($student->user) {
                $student->user->alumni_expires_at = now()->addYears(5);
                $student->user->save();
            }
        }

        $this->enrolledStudents($previousYearId)->whereBetween('grade', [1, 5])
            ->select('students.id')->lockForUpdate()->chunkById(500, function ($students) use ($newYearId) {
                $ids = $students->modelKeys();
                DB::table('student_classrooms')->where('academic_year_id', $newYearId)
                    ->whereIn('student_id', $ids)->delete();
                Student::whereKey($ids)->increment('grade');
            });
    }

    public function close(AcademicYear $academicYear): void
    {
        $academicYear->update(['status' => 'closed']);
    }
}