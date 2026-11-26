<?php

namespace App\Services;

use App\Models\Teacher;
use App\Models\TeacherAttendance;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class TeacherAttendanceService
{
    public function getMonthly(Teacher $teacher, int $month, int $year): Collection
    {
        return TeacherAttendance::where('teacher_id', $teacher->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date')
            ->get();
    }

    public function getMonthlySummary(Teacher $teacher, int $month, int $year): array
    {
        $records = $this->getMonthly($teacher, $month, $year);

        return [
            'hadir' => $records->where('status', 'hadir')->count(),
            'izin'  => $records->where('status', 'izin')->count(),
            'sakit' => $records->where('status', 'sakit')->count(),
            'alpha' => $records->where('status', 'alpha')->count(),
            'total' => $records->count(),
        ];
    }

    public function getByDate(Teacher $teacher, string $date): ?TeacherAttendance
    {
        return TeacherAttendance::where('teacher_id', $teacher->id)
            ->where('date', $date)
            ->first();
    }

    public function store(Teacher $teacher, array $data): TeacherAttendance
    {
        return TeacherAttendance::create([
            'teacher_id' => $teacher->id,
            'date'       => $data['date'],
            'status'     => $data['status'],
            'notes'      => $data['notes'] ?? null,
            'latitude'   => $data['latitude'] ?? null,
            'longitude'  => $data['longitude'] ?? null,
        ]);
    }

    public function update(TeacherAttendance $attendance, array $data): TeacherAttendance
    {
        $attendance->update([
            'status' => $data['status'],
            'notes'  => $data['notes'] ?? null,
        ]);

        return $attendance->fresh();
    }

    public function delete(TeacherAttendance $attendance): void
    {
        $attendance->delete();
    }

    public function getAllMonthlyRecap(int $month, int $year): Collection
    {
        $teachers = Teacher::with('user')->orderBy('id')->get();

        return $teachers->map(function (Teacher $teacher) use ($month, $year) {
            $summary = $this->getMonthlySummary($teacher, $month, $year);
            return [
                'id'       => $teacher->id,
                'name'     => $teacher->user?->name ?? '-',
                'nip'      => $teacher->nip,
                'type'     => $teacher->type,
                'position' => $teacher->position,
                'hadir'    => $summary['hadir'],
                'izin'     => $summary['izin'],
                'sakit'    => $summary['sakit'],
                'alpha'    => $summary['alpha'],
                'total'    => $summary['total'],
            ];
        });
    }

    public function countHadirInMonth(Teacher $teacher, int $month, int $year): int
    {
        return TeacherAttendance::where('teacher_id', $teacher->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('status', 'hadir')
            ->count();
    }

    /**
     * Cek apakah semua hari kerja (non-weekend) di bulan tersebut sudah ada record absensi.
     */
    public function isMonthComplete(Teacher $teacher, int $month, int $year): bool
    {
        $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;
        $dates = TeacherAttendance::where('teacher_id', $teacher->id)
            ->whereMonth('date', $month)->whereYear('date', $year)
            ->get(['date'])->mapWithKeys(fn ($row) => [$row->date->toDateString() => true]);
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::createFromDate($year, $month, $day);
            if (!$date->isWeekend() && !$dates->has($date->toDateString())) {
                return false;
            }
        }
        return true;
    }

    public function getCalendar(Teacher $teacher, int $month, int $year): array
    {
        $records = $this->getMonthly($teacher, $month, $year)
            ->keyBy(fn($r) => $r->date->format('Y-m-d'));

        $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;
        $calendar    = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date          = Carbon::createFromDate($year, $month, $day);
            $key           = $date->format('Y-m-d');
            $calendar[$key] = [
                'date'       => $key,
                'day'        => $day,
                'day_name'   => $date->locale('id')->isoFormat('dddd'),
                'is_weekend' => $date->isWeekend(),
                'attendance' => $records->get($key),
            ];
        }

        return $calendar;
    }
}
