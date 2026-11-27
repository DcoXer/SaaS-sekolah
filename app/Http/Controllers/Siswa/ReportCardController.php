<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\ReportCard;
use App\Services\AcademicYearService;
use App\Services\ReportCardService;
use Inertia\Inertia;
use Inertia\Response;

class ReportCardController extends Controller
{
    public function __construct(
        private ReportCardService $service,
        private AcademicYearService $academicYearService,
    ) {}

    public function index(): Response
    {
        $user       = request()->user();
        $student    = $user->student;
        $activeYear = $this->academicYearService->getActive();

        $reportCards = [];

        if ($student && $activeYear) {
            foreach ([1, 2] as $semester) {
                $reportCard = $this->service->getByStudent($student, $activeYear, $semester);

                if ($reportCard?->isApproved()) {
                    $reportCards[$semester] = $reportCard;
                }
            }
        }

        return Inertia::render('Siswa/ReportCard/Index', [
            'reportCards' => (object) $reportCards,
            'archive' => $student ? ReportCard::where('student_id', $student->id)
                ->where('status', 'approved')
                ->when($activeYear, fn ($query) => $query->where('academic_year_id', '!=', $activeYear->id))
                ->with('academicYear:id,name')->orderByDesc('academic_year_id')->orderByDesc('semester')
                ->get(['id', 'academic_year_id', 'semester']) : [],
            'activeYear'  => $activeYear,
        ]);
    }

    public function download(\App\Models\ReportCard $reportCard)
    {
        abort_unless($reportCard->isApproved() && $reportCard->student_id === request()->user()->student?->id, 404);
        return $this->service->download($reportCard);
    }

    public function show(int $semester): Response
    {
        $user       = request()->user();
        $student    = $user->student;
        $activeYear = $this->academicYearService->getActive();

        abort_if(!$student, 404);

        $yearId = request()->integer('year', $activeYear?->id ?? 0);
        $reportCard = ReportCard::where('student_id', $student->id)
            ->where('academic_year_id', $yearId)->where('semester', $semester)
            ->where('status', 'approved')->firstOrFail();

        $reportData = $this->service->reportData($reportCard);

        return Inertia::render('Siswa/ReportCard/Show', [
            'reportCard' => $reportCard,
            'reportData' => $reportData,
            'activeYear' => $reportCard->academicYear,
        ]);
    }
}