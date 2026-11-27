<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\ReportCard;
use App\Models\ReportCardNote;
use App\Models\Student;
use App\Models\User;
use App\Models\SchoolSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReportCardService
{
    public function __construct(
        private StudentAssessmentService $assessmentService,
        private PredicateConfigService $predicateService,
    ) {}

    public function getByClassroom(Classroom $classroom, int $semester): Collection
    {
        return ReportCard::with(['student', 'notes'])
                         ->where('classroom_id', $classroom->id)
                         ->where('semester', $semester)
                         ->get();
    }

    public function getByStudent(
        Student $student,
        AcademicYear $academicYear,
        int $semester
    ): ?ReportCard {
        return ReportCard::with(['notes', 'classroom', 'academicYear'])
                         ->where('student_id', $student->id)
                         ->where('academic_year_id', $academicYear->id)
                         ->where('semester', $semester)
                         ->first();
    }

    public function generateForClass(
        Classroom $classroom,
        AcademicYear $academicYear,
        int $semester
    ): void {
        abort_unless($classroom->academic_year_id == $academicYear->id, 422, 'Rombel harus sesuai tahun ajaran rapor.');
        $students = $classroom->students()->wherePivot('academic_year_id', $academicYear->id)->get();

        abort_if($students->isEmpty(), 422, 'Kelas ini belum memiliki siswa. Tambahkan siswa ke kelas terlebih dahulu.');

        DB::transaction(function () use ($students, $classroom, $academicYear, $semester) {
            foreach ($students as $student) {
                ReportCard::firstOrCreate(
                    [
                        'student_id'       => $student->id,
                        'academic_year_id' => $academicYear->id,
                        'semester'         => $semester,
                    ],
                    [
                        'classroom_id' => $classroom->id,
                        'status'       => 'draft',
                    ]
                );
            }
        });
    }

    public function updateNotes(ReportCard $reportCard, array $data): void
    {
        $update = ['homeroom_notes' => $data['homeroom_notes'] ?? null];

        // principal_notes hanya boleh diisi oleh Kamad — jika data ini datang dari guru, diabaikan
        if (array_key_exists('principal_notes', $data)) {
            $update['principal_notes'] = $data['principal_notes'];
        }

        ReportCardNote::updateOrCreate(
            ['report_card_id' => $reportCard->id],
            $update
        );
    }

    public function submitForApproval(ReportCard $reportCard): void
    {
        $reportCard->update(['status' => 'waiting_approval']);
    }

    public function approve(ReportCard $reportCard, User $approvedBy): void
    {
        $reportCard->update([
            'grade_snapshot' => $this->reportData($reportCard),
            'status'      => 'approved',
            'verify_code' => Str::uuid()->toString(),
            'approved_at' => now(),
            'approved_by' => $approvedBy->id,
        ]);
    }

    public function approveAll(
        Classroom $classroom,
        AcademicYear $academicYear,
        int $semester,
        User $approvedBy
    ): void {
        DB::transaction(function () use ($classroom, $academicYear, $semester, $approvedBy) {
            ReportCard::where('classroom_id', $classroom->id)
                      ->where('academic_year_id', $academicYear->id)
                      ->where('semester', $semester)
                      ->where('status', 'waiting_approval')
                      ->get()
                      ->each(fn($rc) => $this->approve($rc, $approvedBy));
        });
    }

    public function buildReportData(
        Student $student,
        Classroom $classroom,
        AcademicYear $academicYear,
        int $semester
    ): array {
        // Ambil mapel yang ada di kelas ini (via teacher_subjects)
        $subjects = \App\Models\Subject::whereHas('teacherSubjects', function ($q) use ($classroom, $academicYear) {
            $q->where('classroom_id', $classroom->id)
              ->where('academic_year_id', $academicYear->id);
        })->get();

        // Pre-load all components for this classroom+semester (1 query instead of N per subject)
        $allComponents = \App\Models\AssessmentComponent::where('classroom_id', $classroom->id)
            ->where('semester', $semester)
            ->where('academic_year_id', $academicYear->id)
            ->get()
            ->groupBy('subject_id');

        // Pre-load all student assessments for this student+classroom+semester (1 query instead of N×M)
        $allAssessments = \App\Models\StudentAssessment::where('student_id', $student->id)
            ->where('classroom_id', $classroom->id)
            ->where('semester', $semester)
            ->get()
            ->keyBy('assessment_component_id');

        $reportData = [];

        foreach ($subjects as $subject) {
            $subjectComponents = $allComponents->get($subject->id, collect());

            $numericKi3 = $subjectComponents->filter(fn($c) => $c->type === 'numeric' && $c->ki === 'ki3');
            $numericKi4 = $subjectComponents->filter(fn($c) => $c->type === 'numeric' && $c->ki === 'ki4');
            $hasKiComponents = $numericKi3->isNotEmpty() || $numericKi4->isNotEmpty();

            $ki3 = $this->calculateFromPreloaded($numericKi3, $allAssessments, $academicYear);
            $ki4 = $this->calculateFromPreloaded($numericKi4, $allAssessments, $academicYear);

            if (!$hasKiComponents) {
                $numericAll = $subjectComponents->filter(fn($c) => $c->type === 'numeric');
                $ki3 = $this->calculateFromPreloaded($numericAll, $allAssessments, $academicYear);
                $ki4 = ['score' => null, 'predicate' => null];
            }

            $narrativeIds = $subjectComponents->filter(fn($c) => $c->type === 'narrative')->pluck('id');
            $narratives   = $allAssessments->filter(fn($a) => $narrativeIds->contains($a->assessment_component_id))->values();

            $reportData[] = [
                'subject'       => $subject,
                'ki3_score'     => $ki3['score'],
                'ki3_predicate' => $ki3['predicate'],
                'ki4_score'     => $ki4['score'],
                'ki4_predicate' => $ki4['predicate'],
                'narratives'    => $narratives,
            ];
        }

        return $reportData;
    }

    private function calculateFromPreloaded(
        \Illuminate\Support\Collection $components,
        \Illuminate\Support\Collection $assessments,
        AcademicYear $academicYear
    ): array {
        if ($components->isEmpty()) {
            return ['score' => null, 'predicate' => null];
        }

        $weightedScore = 0;
        $totalWeight   = 0;

        foreach ($components as $component) {
            $assessment = $assessments->get($component->id);
            if ($assessment?->score !== null) {
                $weightedScore += ($assessment->score * $component->weight);
                $totalWeight   += $component->weight;
            }
        }

        if ($totalWeight === 0) {
            return ['score' => null, 'predicate' => null];
        }

        $finalScore = round($weightedScore / $totalWeight, 2);
        $predicate  = $this->predicateService->getPredicateByScore($academicYear, (int) $finalScore);

        return [
            'score'     => $finalScore,
            'predicate' => $predicate,
        ];
    }

    public function reportData(ReportCard $card): array
    {
        return $card->grade_snapshot ?? $this->buildReportData($card->student, $card->classroom, $card->academicYear, $card->semester);
    }

    public function download(ReportCard $reportCard)
    {
        $reportCard->load(['student', 'classroom.academicYear', 'notes']);

        $reportData    = $this->reportData($reportCard);
        $schoolSetting    = SchoolSetting::current();
        $verifyUrl        = route('report-cards.verify', $reportCard->verify_code);
        $qrSvg            = (string) QrCode::size(96)->margin(1)->generate($verifyUrl);
        $qrCode           = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);
        $predicateConfigs = \App\Models\PredicateConfig::where('academic_year_id', $reportCard->academic_year_id)
                                                        ->orderBy('min_score')
                                                        ->get();

        $pdf = Pdf::loadView('pdf.report_card', [
            'reportCard'       => $reportCard,
            'student'          => $reportCard->student,
            'classroom'        => $reportCard->classroom,
            'academicYear'     => $reportCard->classroom->academicYear,
            'reportData'       => $reportData,
            'schoolSetting'    => $schoolSetting,
            'teacher'          => $reportCard->classroom->homeroomTeacher,
            'verifyUrl'        => $verifyUrl,
            'qrCode'           => $qrCode,
            'predicateConfigs' => $predicateConfigs,
        ])->setPaper('a4', 'portrait');

        $filename = 'raport-' . str($reportCard->student->name)->slug() . '-sem' . $reportCard->semester . '.pdf';

        return $pdf->download($filename);
    }

    public function verifyCode(string $verifyCode): ?ReportCard
    {
        return ReportCard::with(['student', 'classroom.academicYear'])
                         ->where('verify_code', $verifyCode)
                         ->where('status', 'approved')
                         ->first();
    }
}
