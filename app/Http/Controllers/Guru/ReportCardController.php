<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateReportCardNotesRequest;
use App\Models\ReportCard;
use App\Services\AcademicYearService;
use App\Services\ClassroomService;
use App\Services\ReportCardService;
use Inertia\Inertia;
use Inertia\Response;

class ReportCardController extends Controller
{
    public function __construct(
        private ReportCardService $service,
        private AcademicYearService $academicYearService,
        private ClassroomService $classroomService,
    ) {}

    public function index(): Response
    {
        $user       = request()->user();
        $teacher    = $user->teacher;
        $activeYear = $this->academicYearService->getActive();

        $classroom = $teacher?->homeroomClassrooms()
                              ->where('academic_year_id', $activeYear?->id)
                              ->first();

        $semester = (int) request('semester', 1);

        return Inertia::render('Guru/ReportCard/Index', [
            'reportCards' => $classroom && $activeYear
                              ? $this->service->getByClassroom($classroom, $semester)
                              : collect(),
            'classroom'   => $classroom,
            'activeYear'  => $activeYear,
            'semester'    => $semester,
        ]);
    }

    public function submit(ReportCard $reportCard)
    {
        $user    = request()->user();
        $teacher = $user->teacher;

        abort_if(!$teacher, 403);
        abort_if(
            $reportCard->classroom->homeroom_teacher_id !== $teacher->id,
            403,
            'Hanya wali kelas yang dapat mengajukan persetujuan raport.'
        );
        abort_if(
            !$reportCard->isDraft(),
            422,
            'Hanya raport berstatus draft yang dapat diajukan.'
        );

        $reportCard->load('classroom.academicYear');
        abort_if(
            $reportCard->classroom->academicYear?->status !== 'active',
            422,
            'Raport hanya dapat diajukan pada tahun ajaran yang sedang aktif.'
        );

        $this->service->submitForApproval($reportCard);

        return redirect()->back()->with('success', 'Raport berhasil diajukan untuk persetujuan Kamad.');
    }

    public function export(ReportCard $reportCard)
    {
        $user    = request()->user();
        $teacher = $user->teacher;

        abort_if(!$teacher, 403);
        abort_if(
            $reportCard->classroom->homeroom_teacher_id !== $teacher->id,
            403,
            'Hanya wali kelas yang dapat mengekspor raport.'
        );
        abort_if(
            !$reportCard->isApproved(),
            403,
            'Raport hanya dapat diekspor setelah disetujui Kamad.'
        );

        return $this->service->download($reportCard);
    }

    public function updateNotes(UpdateReportCardNotesRequest $request, ReportCard $reportCard)
    {
        $user      = request()->user();
        $teacher   = $user->teacher;
        abort_unless($reportCard->isDraft(), 422, 'Catatan hanya dapat diubah pada draf.');
        $classroom = $reportCard->classroom;

        abort_if(!$teacher, 403, 'Profil guru tidak ditemukan.');
        abort_if(
            $classroom->homeroom_teacher_id !== $teacher->id,
            403,
            'Hanya wali kelas yang dapat mengisi catatan raport.'
        );

        $this->service->updateNotes($reportCard, $request->validated());

        return redirect()->back()->with('success', 'Catatan raport berhasil disimpan.');
    }
}
