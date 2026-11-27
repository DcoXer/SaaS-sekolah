<?php

namespace App\Http\Controllers\Kamad;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\ReportCard;
use App\Services\AcademicYearService;
use App\Services\NotificationService;
use App\Services\ReportCardService;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ReportCardController extends Controller
{
    public function __construct(
        private ReportCardService $service,
        private AcademicYearService $academicYearService,
        private NotificationService $notif,
    ) {}

    public function index(): Response
    {
        $activeYear = $this->academicYearService->getActive();

        // Hitung jumlah raport per kelas, per semester, per status
        // Struktur: { classroomId: { semester: { status: count } } }
        $statsRaw = $activeYear
            ? ReportCard::where('academic_year_id', $activeYear->id)
                ->select('classroom_id', 'semester', 'status', DB::raw('count(*) as count'))
                ->groupBy('classroom_id', 'semester', 'status')
                ->get()
            : collect();

        $stats = [];
        foreach ($statsRaw as $row) {
            $stats[$row->classroom_id][$row->semester][$row->status] = $row->count;
        }

        return Inertia::render('Kamad/ReportCard/Index', [
            'classrooms' => $activeYear ? Classroom::where('academic_year_id', $activeYear->id)
                ->withCount(['students' => fn ($q) => $q->where('student_classrooms.academic_year_id', $activeYear->id)])
                ->orderBy('grade')->orderBy('name')->get() : collect(),
            'activeYear'      => $activeYear,
            'reportCardStats' => $stats,
            'cards' => ReportCard::with('student:id,name')->where('academic_year_id', $activeYear?->id)
                ->get(['id', 'student_id', 'classroom_id', 'semester', 'status']),
        ]);
    }

    public function review(ReportCard $reportCard): Response
    {
        return Inertia::render('Siswa/ReportCard/Show', [
            'review' => true,
            'reportCard' => $reportCard->load('student', 'classroom', 'notes'),
            'activeYear' => $reportCard->academicYear,
            'reportData' => $this->service->reportData($reportCard),
        ]);
    }

    public function generate(Classroom $classroom)
    {
        $activeYear = $this->academicYearService->getActive();

        if (!$activeYear) {
            return redirect()->back()->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        try {
            $this->service->generateForClass($classroom, $activeYear, request('semester', 1));
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Raport berhasil digenerate.');
    }

    public function generateSelected(\Illuminate\Http\Request $request)
    {
        $data = $request->validate(['year' => 'required|integer', 'semester' => 'required|integer|in:1,2',
            'rooms' => 'required|array|min:1', 'rooms.*' => 'integer|distinct']);
        DB::transaction(function () use ($data) {
            $year = \App\Models\AcademicYear::where('status', 'active')->lockForUpdate()->find($data['year']);
            $rooms = Classroom::where('academic_year_id', $year?->id)->whereIn('id', $data['rooms'])
                ->whereHas('students', fn ($q) => $q->where('student_classrooms.academic_year_id', $year?->id))->get();
            if (!$year || $rooms->count() !== count($data['rooms'])) {
                throw \Illuminate\Validation\ValidationException::withMessages(['rooms' => 'Pilih rombel tahun aktif yang sudah memiliki siswa.']);
            }
            foreach ($rooms as $room) {
                $this->service->generateForClass($room, $year, $data['semester']);
            }
        });
        return back()->with('success', 'Rapor untuk rombel pilihan sudah disiapkan.');
    }

    public function approve(ReportCard $reportCard)
    {
        if ($reportCard->isApproved()) {
            return redirect()->back()->with('error', 'Raport sudah disetujui.');
        }

        if (!$reportCard->isWaitingApproval()) {
            return redirect()->back()->with('error', 'Raport belum diajukan untuk persetujuan.');
        }

        $this->service->approve($reportCard, request()->user());

        // Notifikasi ke siswa bahwa raportnya sudah disetujui
        $reportCard->load('student.user', 'classroom');
        if ($reportCard->student?->user) {
            $semester = 'Semester ' . $reportCard->semester;
            $kelas    = $reportCard->classroom?->name ?? '';
            $this->notif->send(
                $reportCard->student->user,
                'report_card_approved',
                'Raport Disetujui',
                "Raport {$semester} kelas {$kelas} sudah disetujui. Silakan download raport Anda.",
                ['report_card_id' => $reportCard->id]
            );
        }

        return redirect()->back()->with('success', 'Raport berhasil disetujui.');
    }

    public function approveAll(Classroom $classroom)
    {
        $activeYear = $this->academicYearService->getActive();

        if (!$activeYear) {
            return redirect()->back()->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $semester = request('semester', 1);

        // Ambil raport yang akan di-approve untuk notifikasi
        $pending = ReportCard::where('classroom_id', $classroom->id)
            ->where('academic_year_id', $activeYear->id)
            ->where('semester', $semester)
            ->where('status', 'waiting_approval')
            ->with('student.user')
            ->get();

        $this->service->approveAll($classroom, $activeYear, $semester, request()->user());

        // Notifikasi ke setiap siswa
        $kelas = $classroom->name;
        foreach ($pending as $rc) {
            if ($rc->student?->user) {
                $this->notif->send(
                    $rc->student->user,
                    'report_card_approved',
                    'Raport Disetujui',
                    "Raport Semester {$semester} kelas {$kelas} sudah disetujui. Silakan download raport Anda.",
                    ['report_card_id' => $rc->id]
                );
            }
        }

        return redirect()->back()->with('success', 'Semua raport berhasil disetujui.');
    }

    public function verify(string $verifyCode): Response
    {
        $reportCard = $this->service->verifyCode($verifyCode);

        return Inertia::render('Public/ReportCardVerify', [
            'reportCard' => $reportCard ? [
                'student_name'   => $reportCard->student->name,
                'student_nis'    => $reportCard->student->nis,
                'classroom_name' => $reportCard->classroom->name,
                'academic_year'  => $reportCard->classroom->academicYear->name,
                'semester'       => $reportCard->semester,
                'approved_at'    => $reportCard->approved_at?->translatedFormat('d F Y'),
            ] : null,
        ]);
    }
}
