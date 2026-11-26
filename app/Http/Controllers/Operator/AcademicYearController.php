<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAcademicYearRequest;
use App\Models\AcademicYear;
use App\Services\AcademicYearService;
use Inertia\Inertia;
use Inertia\Response;

class AcademicYearController extends Controller
{
    public function __construct(private AcademicYearService $service) {}

    public function index(): Response
    {
        return Inertia::render('Operator/AcademicYear/Index', [
            'today' => now('Asia/Jakarta')->toDateString(),
            'academicYears' => $this->service->getAll(),
        ]);
    }

    public function update(StoreAcademicYearRequest $request, AcademicYear $academicYear)
    {
        $this->service->revise($academicYear, $request->validated());
        return back()->with('success', 'Perubahan diajukan untuk persetujuan Kepala Madrasah.');
    }

    public function destroy(AcademicYear $academicYear)
    {
        $this->service->cancel($academicYear);
        return back()->with('success', 'Pengajuan dibatalkan.');
    }

    public function store(StoreAcademicYearRequest $request)
    {
        $this->service->create($request->validated());

        return redirect()->back()->with('success', 'Tahun ajaran berhasil diajukan, menunggu persetujuan Kamad.');
    }
}