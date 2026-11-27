<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Subject;
use App\Models\Teacher;
use App\Services\CurriculumService;
use App\Services\ClassroomService;
use Illuminate\Database\Seeder;

class ClassroomSeeder extends Seeder
{
    public function __construct(private ClassroomService $service, private CurriculumService $curriculum) {}

    public function run(): void
    {
        $year     = AcademicYear::where('status', 'active')->firstOrFail();
        $teachers = Teacher::with('user')->get()->keyBy(fn($t) => $t->user->email);
        $subjects = Subject::all()->keyBy('name');

        // ── Grade 1–3: buat kelas + assignGuruKelas ────────────────────────────
        // Mapel untuk kelas 1–3 (semua diajar guru kelas)
        $mapelBawah = [
            'Pendidikan Agama Islam',
            'Bahasa Indonesia',
            'Matematika',
            'PPKn',
            'PJOK',
            'SBdP',
        ];

        $lowerClasses = [
            ['name' => '1A', 'grade' => 1, 'teacher' => 'ahmad.fauzi@sekolah.test'],
            ['name' => '2A', 'grade' => 2, 'teacher' => 'siti.rahmawati@sekolah.test'],
            ['name' => '3A', 'grade' => 3, 'teacher' => 'budi.santoso@sekolah.test'],
        ];

        foreach ($lowerClasses as $data) {
            $this->curriculum->save($year->id, $data['grade'], $subjects->toBase()->only($mapelBawah)->pluck('id')->all(), []);
            $classroom = $this->service->create([
                'academic_year_id' => $year->id,
                'name'             => $data['name'],
                'grade'            => $data['grade'],
            ]);

            $this->service->assignGuruKelas($classroom, $teachers[$data['teacher']], $year);
        }

        // ── Grade 4–6: buat kelas + assignWaliKelas + assign guru per mapel ────
        //
        // Distribusi mapel (9 mapel per grade 4–6):
        //   Yusuf Hidayat    → PAI, SBdP
        //   Nurul Aini       → Bahasa Indonesia, Bahasa Inggris
        //   Agus Setiawan    → Matematika, IPA
        //   Fitri Handayani  → IPS, PPKn
        //   PJOK             → wali kelas masing-masing
        $upperClasses = [
            ['name' => '4A', 'grade' => 4, 'wali' => 'dewi.kartika@sekolah.test'],
            ['name' => '5A', 'grade' => 5, 'wali' => 'hendra.gunawan@sekolah.test'],
            ['name' => '6A', 'grade' => 6, 'wali' => 'ratna.dewi@sekolah.test'],
        ];

        // Mapel → email guru pengajar (berlaku untuk semua grade 4–6)
        $subjectTeacherMap = [
            'Pendidikan Agama Islam' => 'yusuf.hidayat@sekolah.test',
            'Bahasa Indonesia'       => 'nurul.aini@sekolah.test',
            'Matematika'             => 'agus.setiawan@sekolah.test',
            'IPA'                    => 'agus.setiawan@sekolah.test',
            'IPS'                    => 'fitri.handayani@sekolah.test',
            'PPKn'                   => 'fitri.handayani@sekolah.test',
            'SBdP'                   => 'yusuf.hidayat@sekolah.test',
            'Bahasa Inggris'         => 'nurul.aini@sekolah.test',
        ];

        // PJOK diajar wali kelas masing-masing
        $pjokTeacherByGrade = [
            4 => 'dewi.kartika@sekolah.test',
            5 => 'hendra.gunawan@sekolah.test',
            6 => 'ratna.dewi@sekolah.test',
        ];

        foreach ($upperClasses as $data) {
            $this->curriculum->save($year->id, $data['grade'], $subjects->toBase()->only([...array_keys($subjectTeacherMap), 'PJOK'])->pluck('id')->all(), []);
            $classroom = $this->service->create([
                'academic_year_id' => $year->id,
                'name'             => $data['name'],
                'grade'            => $data['grade'],
            ]);

            // Set wali kelas
            $this->service->assignWaliKelas($classroom, $teachers[$data['wali']], $year);

            // Tambah mapel + assign guru bidang per mapel
            foreach ($subjectTeacherMap as $subjectName => $teacherEmail) {
                $subject = $subjects[$subjectName] ?? null;
                $teacher = $teachers[$teacherEmail] ?? null;
                if (!$subject || !$teacher) continue;

                $this->service->assignSubjectTeacher($classroom, $subject, $teacher, $year);
            }

            // PJOK
            $pjok        = $subjects['PJOK'] ?? null;
            $pjokTeacher = $teachers[$pjokTeacherByGrade[$data['grade']]] ?? null;
            if ($pjok && $pjokTeacher) {
                $this->service->assignSubjectTeacher($classroom, $pjok, $pjokTeacher, $year);
            }
        }
    }
}
