<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTeacherSubjectRequest;
use App\Models\TeacherSubject;
use App\Models\Classroom;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Services\AcademicYearService;
use App\Services\ClassroomService;
use App\Services\TeacherSubjectService;
use Inertia\Inertia;
use Inertia\Response;

class TeacherSubjectController extends Controller
{
    public function __construct(
        private TeacherSubjectService $service,
        private ClassroomService $classroomService,
        private AcademicYearService $academicYearService,
    ) {}

    public function index(): Response
    {
        $activeYear = $this->academicYearService->getActive();

        return Inertia::render('Operator/TeacherSubject/Index', [
            'teachers' => \App\Models\Teacher::where('type', 'guru_bidang')->with('user:id,name')->get(['id','user_id']),
            'assignments'   => $activeYear
                                ? $this->service->getByAcademicYear($activeYear)
                                : collect(),
            'academicYears' => $this->academicYearService->getAll(),
            'classrooms'    => $activeYear ? $this->classroomService->getByAcademicYear($activeYear) : collect(),
        ]);
    }

    public function editRoom(Classroom $classroom): Response
    {
        $year = $this->academicYearService->getActive();
        abort_unless($year && $classroom->academic_year_id === $year->id, 404);
        $classroom->load('homeroomTeacher.user:id,name', 'academicYear:id,name');
        $eligible = $classroom->grade <= 3
            ? $this->classroomService->getAvailableGuruKelas($year)
            : $this->classroomService->getAvailableWaliKelas($classroom, $year);
        if ($classroom->homeroomTeacher) {
            $eligible->push($classroom->homeroomTeacher);
        }
        $options = fn ($teachers) => $teachers->unique('id')->sortBy('user.name')->values()
            ->map(fn ($teacher) => ['value' => $teacher->id, 'label' => $teacher->user->name]);

        return Inertia::render('Operator/TeacherSubject/Room', [
            'room' => $classroom->only(['id', 'name', 'grade', 'homeroom_teacher_id']),
            'year' => $year->name,
            'leaders' => $options($eligible),
            'teachers' => $options(Teacher::where('type', 'guru_bidang')->with('user:id,name')->get()),
            'subjects' => $classroom->teacherSubjects()->where('academic_year_id', $year->id)
                ->with('subject:id,name')->get()->sortBy('subject.name')->values()
                ->map(fn ($row) => ['id' => $row->subject_id, 'name' => $row->subject->name, 'teacher' => $row->teacher_id]),
        ]);
    }

    public function updateRoom(Request $request, Classroom $classroom)
    {
        $data = $request->validate([
            'leader' => 'sometimes|required|integer|exists:teachers,id',
            'changes' => 'present|array',
            'original_leader' => 'sometimes|nullable|integer',
            'changes.*.original' => 'present|nullable|integer',
            'changes.*.id' => 'required|integer|distinct',
            'changes.*.teacher' => 'present|nullable|integer|exists:teachers,id',
        ]);
        DB::transaction(function () use ($classroom, $data) {
            $year = app(\App\Services\CurriculumService::class)->activeYear($classroom->academic_year_id);
            $room = Classroom::lockForUpdate()->findOrFail($classroom->id);
            abort_unless($year && $room->academic_year_id === $year->id, 403);
            if ($room->grade <= 3 && $data['changes']) {
                throw ValidationException::withMessages(['changes' => 'Guru untuk seluruh mapel mengikuti guru kelas.']);
            }
            if (isset($data['leader'])) {
                if ($room->homeroom_teacher_id != ($data['original_leader'] ?? null)) {
                    throw ValidationException::withMessages(['leader' => 'Pengampu rombel telah berubah. Muat ulang halaman.']);
                }
                $leader = Teacher::lockForUpdate()->findOrFail($data['leader']);
                $eligible = $room->grade <= 3 ? $this->classroomService->getAvailableGuruKelas($year)
                    : $this->classroomService->getAvailableWaliKelas($room, $year);
                if ($room->homeroom_teacher_id != $leader->id && ! $eligible->contains('id', $leader->id)) {
                    throw ValidationException::withMessages(['leader' => 'Guru tersebut tidak tersedia untuk rombel ini.']);
                }
                if ($room->grade <= 3) {
                    $this->classroomService->assignGuruKelas($room, $leader, $year);
                } else {
                    $this->classroomService->assignWaliKelas($room, $leader, $year);
                }
            }
            foreach ($data['changes'] as $change) {
                $assignment = $room->teacherSubjects()->where('academic_year_id', $year->id)->where('subject_id', $change['id'])->lockForUpdate()->first();
                if (! $assignment) {
                    throw ValidationException::withMessages(['changes' => 'Kurikulum berubah. Muat ulang halaman.']);
                }
                if ($assignment->teacher_id != $change['original']) {
                    throw ValidationException::withMessages(['changes' => 'Penugasan mapel telah berubah. Muat ulang halaman.']);
                }
                if ($change['teacher'] === null) {
                    $this->service->unassign($assignment);
                } else {
                    $teacher = Teacher::findOrFail($change['teacher']);
                    if (! $teacher->isGuruBidang()) {
                        throw ValidationException::withMessages(['changes' => 'Pilih guru bidang untuk mata pelajaran.']);
                    }
                    $this->classroomService->assignSubjectTeacher($room, $assignment->subject, $teacher, $year);
                }
            }
        });

        return back()->with('success', 'Penugasan guru tersimpan.');
    }

    public function store(StoreTeacherSubjectRequest $request)
    {
        $this->service->assign($request->validated());

        return back()->with('success', 'Penugasan guru tersimpan.');
    }

    public function destroy(TeacherSubject $teacherSubject)
    {
        $this->service->unassign($teacherSubject);

        return redirect()->back()->with('success', 'Assignment berhasil dihapus.');
    }
}