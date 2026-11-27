<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\Teacher;
use App\Services\ClassroomService;
use App\Services\CurriculumService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class CurriculumController extends Controller
{
    public function index(Request $request)
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        $year = $request->filled('year') ? $years->firstWhere('id', $request->integer('year')) : $years->firstWhere('status', 'active');

        return Inertia::render('Operator/Curriculum/Index', [
            'years' => $years, 'year' => $year, 'subjects' => Subject::orderBy('name')->get(['id', 'name']),
            'entries' => DB::table('grade_subjects')->where('academic_year_id', $year?->id)->get(['grade', 'subject_id']),
        ]);
    }

    public function update(Request $request, AcademicYear $academicYear, int $grade, CurriculumService $service)
    {
        abort_unless($grade >= 1 && $grade <= 6, 404);
        $data = $request->validate(['subjects' => 'present|array', 'subjects.*' => 'integer|distinct|exists:subjects,id',
            'original' => 'present|array', 'original.*' => 'integer|distinct']);
        $service->save($academicYear->id, $grade, $data['subjects'], $data['original']);

        return back()->with('success', 'Kurikulum tingkat '.$grade.' tersimpan untuk seluruh rombel.');
    }

    public function copy(AcademicYear $academicYear, CurriculumService $service)
    {
        $service->copyPrevious($academicYear->id);

        return back()->with('success', 'Mapel dari tahun sebelumnya sudah ditambahkan untuk semua tingkat.');
    }

    public function assign(Request $request, CurriculumService $curriculum, ClassroomService $service)
    {
        $data = $request->validate(['year' => 'required|integer', 'rooms' => 'required|array|min:1', 'rooms.*' => 'integer|distinct',
            'subject' => 'required|exists:subjects,id', 'teacher' => 'required|exists:teachers,id']);
        DB::transaction(function () use ($data, $curriculum, $service) {
            $year = $curriculum->activeYear($data['year']);
            $teacher = Teacher::findOrFail($data['teacher']);
            $subject = Subject::findOrFail($data['subject']);
            $rooms = Classroom::where('academic_year_id', $year->id)->whereBetween('grade', [4, 6])
                ->whereIn('id', $data['rooms'])->whereHas('teacherSubjects', fn ($q) => $q->where('subject_id', $subject->id)->where('academic_year_id', $year->id))->get();
            if (! $teacher->isGuruBidang() || $rooms->count() !== count($data['rooms'])) {
                throw ValidationException::withMessages(['rooms' => 'Periksa guru bidang dan kurikulum seluruh rombel pilihan.']);
            }
            foreach ($rooms as $room) {
                $service->assignSubjectTeacher($room, $subject, $teacher, $year);
            }
        });

        return back()->with('success', 'Guru bidang tersimpan untuk seluruh rombel pilihan.');
    }
}
