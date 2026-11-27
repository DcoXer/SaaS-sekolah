<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use App\Models\PpdbSetting;
use App\Models\SchoolHeroPhoto;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

class AboutPageController extends Controller
{
    public function __invoke(Request $request)
    {
        $user    = $request->user();
        $role    = $user?->getRoleNames()->first();
        $setting = SchoolSetting::current();

        $heads = User::role('kamad')->get(['id', 'name', 'avatar']);
        $principal = $heads->firstWhere('name', $setting?->principal_name);
        if (! $principal && $heads->count() === 1 && (! $setting?->principal_name || $heads->first()->name === 'Kepala Madrasah')) {
            $principal = $heads->first();
        }

        $school = $setting ? [
            'name'           => $setting->name,
            'tagline'        => $setting->tagline,
            'npsn'           => $setting->npsn,
            'principal_name' => $setting->principal_name ?: $principal?->name,
            'principal_photo' => $principal?->avatar_url,
            'address'        => $setting->address,
            'phone'          => $setting->phone,
            'email'          => $setting->email,
            'website'        => $setting->publicWebsite(),
            'description'    => $setting->description,
            'vision'         => $setting->vision,
            'mission'        => $setting->mission,
            'history'        => $setting->history,
            'logo'           => $setting->logo  ? Storage::disk('public')->url($setting->logo)  : null,
        ] : null;

        $mapTeacher = fn (Teacher $t) => [
            'name'  => $t->user->name,
            'position' => $t->position,
            'photo' => $t->user->avatar_url ?? ($t->photo ? Storage::disk('public')->url($t->photo) : null),
        ];

        $mapUser = fn (User $u) => [
            'name'  => $u->name,
            'photo' => $u->avatar ? Storage::disk('public')->url($u->avatar) : null,
        ];

        $allTeachers = Teacher::with('user')->get();

        $wakamad    = $allTeachers->whereIn('position', ['wakamad_kesiswaan', 'wakamad_kurikulum'])
                                  ->sortBy('position')->values()->map($mapTeacher);
        $guruKelas  = $allTeachers->where('type', 'guru_kelas')->values()->map($mapTeacher);
        $guruBidang = $allTeachers->where('type', 'guru_bidang')->values()->map($mapTeacher);
        $tuKeuangan = User::role('tu_keuangan')->get()->map($mapUser);
        $operators  = User::role('operator')->get()->map($mapUser);

        $ppdb = PpdbSetting::latest()->first();

        return inertia('Tentang', [
            'school'         => $school,
            'canLogin'       => Route::has('login'),
            'isLoggedIn'     => $user !== null,
            'dashboardRoute' => $role ? $this->resolveDashboardRoute($role) : null,
            'ppdbActive'     => $ppdb?->isRegistrationOpen() ?? false,
            'heroPhotos'     => SchoolHeroPhoto::forPage('tentang')->map(fn ($photo) => Storage::disk('public')->url($photo->file_path))->values()->all(),
            'stats'  => [
                'students'         => Student::where('status', 'active')->count(),
                'teachers'         => Teacher::count(),
                'extracurriculars' => Extracurricular::where('is_active', true)->count(),
                'since'            => $setting?->founded_year,
            ],
            'structure' => [
                'wakamad'     => $wakamad,
                'guru_kelas'  => $guruKelas,
                'guru_bidang' => $guruBidang,
                'tu_keuangan' => $tuKeuangan,
                'operators'   => $operators,
            ],
        ]);
    }

    private function resolveDashboardRoute(string $role): string
    {
        return match ($role) {
            'tu_keuangan' => route('keuangan.dashboard'),
            default       => route($role . '.dashboard'),
        };
    }
}
