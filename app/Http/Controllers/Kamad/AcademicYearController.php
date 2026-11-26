<?php

namespace App\Http\Controllers\Kamad;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Services\AcademicYearService;
use Inertia\Inertia;
use Inertia\Response;

class AcademicYearController extends Controller
{
    public function __construct(private AcademicYearService $service) {}

    public function index(): Response
    {
        $years = $this->service->getAll();
        return Inertia::render('Kamad/AcademicYear/Index', [
            'today' => now('Asia/Jakarta')->toDateString(),
            'academicYears' => $years,
            'previews' => (object) $years->filter(fn ($year) => $year->isPending() && $year->approved_at)
                ->mapWithKeys(fn ($year) => [$year->id => $this->service->activationPreview($year)])->all(),
        ]);
    }

    public function requestRevision(\Illuminate\Http\Request $request, AcademicYear $academicYear)
    {
        $data = $request->validate(['note' => ['required', 'string', 'max:500']]);
        $this->service->requestRevision($academicYear, $data['note']);
        return back()->with('success', 'Pengajuan dikembalikan kepada operator.');
    }

    public function approve(AcademicYear $academicYear)
    {
        if (!$academicYear->isPending()) {
            return redirect()->back()->with('error', 'Tahun ajaran ini tidak bisa disetujui.');
        }

        $this->service->approve($academicYear);

        return back()->with('success', 'Pengajuan disetujui. Aktivasi dilakukan terpisah saat periode berjalan.');
    }

    public function activate(AcademicYear $academicYear)
    {
        $this->service->activate($academicYear);

        return back()->with('success', 'Tahun ajaran berhasil diaktifkan.');
    }
}