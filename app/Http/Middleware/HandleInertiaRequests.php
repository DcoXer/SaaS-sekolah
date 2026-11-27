<?php

namespace App\Http\Middleware;

use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        // The root Blade template embeds a different Ziggy route list for each role.
        $role = $request->user()?->getRoleNames()->first() ?? 'guest';

        return parent::version($request).':'.$role;
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'csrfToken' => fn () => $request->session()->token(),
            'auth' => [
                'user' => $user ? [
                    'id'            => $user->id,
                    'name'          => $user->name,
                    'email'         => $user->email,
                    'avatar_url'    => $user->avatar_url,
                    'signature_url' => $user->signature_url,
                ] : null,
                'role' => $user?->getRoleNames()->first(),
            ],
            'flash' => [
                'success'           => $request->session()->get('success'),
                'error'             => $request->session()->get('error'),
                'registered_number' => $request->session()->get('registered_number'),
            ],
            'notifications' => fn () => $user
                ? app(NotificationService::class)->getForUser($user, 30)->map(fn ($n) => [
                    'id'         => $n->id,
                    'type'       => $n->type,
                    'title'      => $n->title,
                    'message'    => $n->message,
                    'data'       => $n->data,
                    'read_at'    => $n->read_at?->toISOString(),
                    'created_at' => $n->created_at->diffForHumans(),
                ])
                : [],
            'unreadCount' => fn () => $user
                ? app(NotificationService::class)->getUnreadCount($user)
                : 0,
            'seo' => function () {
                $school = \App\Models\SchoolSetting::current();
                return [
                    'name' => $school?->name ?? config('app.name'),
                    'logo_url' => $school?->logo ? Storage::disk('public')->url($school->logo) : null,
                ];
            },
            ...($request->routeIs('welcome', 'tentang', 'galeri', 'berita.*', 'ekskul', 'ekskul.show', 'ppdb.*') ? [
                'footerDetails' => function () {
                    $school = \App\Models\SchoolSetting::current();
                    return $school ? $school->only(['address', 'description', 'latitude', 'longitude'])
                        + ['website' => $school->publicWebsite()] : null;
                },
            ] : []),
            'primaryColor' => function () {
                return \App\Models\SchoolSetting::current()?->primary_color ?? '#10b981';
            },
        ];
    }
}
