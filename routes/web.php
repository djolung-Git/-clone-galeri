<?php

use App\Http\Controllers\Account\ActivationController;
use App\Http\Controllers\Account\ProfileController;
use App\Http\Controllers\Admin\AccountAdminController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PublicGalleryController;
use App\Models\Album;
use App\Models\User;
use App\Support\Access\PermissionNames;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicGalleryController::class, 'index'])
    ->name('home');

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();

    $accountStats = null;

    if ($user->can(PermissionNames::USERS_VIEW)) {
        $accountStats = [
            'active' => User::query()->where('account_status', 'active')->count(),
            'pending' => User::query()->where('account_status', 'pending')->count(),
        ];
    }

    $canViewAllEvents = $user->can(PermissionNames::EVENTS_CREATE)
        || $user->can(PermissionNames::MEDIA_REVIEW)
        || $user->can(PermissionNames::MEDIA_APPROVE)
        || $user->can(PermissionNames::MEDIA_REJECT);

    $albumQuery = Album::query();

    if (! $canViewAllEvents) {
        $albumQuery->whereHas('event.memberships', function ($builder) use ($user): void {
            $builder->where('user_id', $user->getKey())
                ->where('status', 'active');
        });
    }

    return view('dashboard', [
        'user' => $user,
        'accountStats' => $accountStats,
        'albumCount' => config('events.enabled') ? $albumQuery->count() : null,
        'canViewAllEvents' => $canViewAllEvents,
    ]);
})
    ->middleware(['auth', 'account.active'])
    ->name('dashboard');

Route::get('/activate', [ActivationController::class, 'create'])
    ->name('activation.create');

Route::post('/activate', [ActivationController::class, 'store'])
    ->middleware('throttle:activation')
    ->name('activation.store');

Route::middleware(['auth', 'account.active'])
    ->prefix('admin/accounts')
    ->name('admin.accounts.')
    ->group(function () {
        Route::get('/', [AccountAdminController::class, 'index'])
            ->name('index');

        Route::post('/', [AccountAdminController::class, 'store'])
            ->name('store');

        Route::get('/import', [AccountAdminController::class, 'import'])
            ->name('import');

        Route::get('/import/template', [AccountAdminController::class, 'downloadImportTemplate'])
            ->name('import.template');

        Route::post('/import', [AccountAdminController::class, 'importCsv'])
            ->middleware('throttle:5,1')
            ->name('import.store');

        Route::get('/{user}', [AccountAdminController::class, 'show'])
            ->where('user', '[0-9A-HJKMNP-TV-Z]{26}')
            ->name('show');

        Route::post('/{user}/activation-token', [
            AccountAdminController::class,
            'issueActivationToken',
        ])->where('user', '[0-9A-HJKMNP-TV-Z]{26}')->name('activation-token');

        Route::post('/{user}/identity-submissions', [
            AccountAdminController::class,
            'submitIdentity',
        ])->where('user', '[0-9A-HJKMNP-TV-Z]{26}')->name('identity.submit');

        Route::post('/{user}/identity-decisions', [
            AccountAdminController::class,
            'reviewIdentity',
        ])->where('user', '[0-9A-HJKMNP-TV-Z]{26}')->name('identity.review');
    });

if (config('events.enabled')) {
    Route::get('/galeri', [PublicGalleryController::class, 'index'])
        ->name('public.gallery.index');

    Route::get('/galeri/{event}', [PublicGalleryController::class, 'event'])
        ->where('event', '[0-9A-HJKMNP-TV-Z]{26}')
        ->name('public.gallery.event');

    Route::get('/galeri/{event}/album/{album}', [PublicGalleryController::class, 'album'])
        ->where('event', '[0-9A-HJKMNP-TV-Z]{26}')
        ->where('album', '[0-9A-HJKMNP-TV-Z]{26}')
        ->name('public.gallery.album');

    Route::get('/galeri/{event}/album/{album}/media/{media}/{variant}', [PublicGalleryController::class, 'file'])
        ->where('event', '[0-9A-HJKMNP-TV-Z]{26}')
        ->where('album', '[0-9A-HJKMNP-TV-Z]{26}')
        ->where('media', '[0-9A-HJKMNP-TV-Z]{26}')
        ->where('variant', 'web|thumbnail|poster')
        ->name('public.gallery.media.file');

    Route::middleware(['auth', 'account.active'])
        ->prefix('events')
        ->name('events.')
        ->group(function () {
            Route::get('/', [EventController::class, 'index'])
                ->name('index');

            Route::get('/create', [EventController::class, 'create'])
                ->name('create');

            Route::post('/', [EventController::class, 'store'])
                ->name('store');

            Route::get('/{event}', [EventController::class, 'show'])
                ->where('event', '[0-9A-HJKMNP-TV-Z]{26}')
                ->name('show');

            Route::patch('/{event}', [EventController::class, 'update'])
                ->where('event', '[0-9A-HJKMNP-TV-Z]{26}')
                ->name('update');

            Route::post('/{event}/members', [EventController::class, 'assignMember'])
                ->where('event', '[0-9A-HJKMNP-TV-Z]{26}')
                ->name('members.assign');

            Route::delete('/{event}/members/{user}', [EventController::class, 'revokeMember'])
                ->where('event', '[0-9A-HJKMNP-TV-Z]{26}')
                ->where('user', '[0-9A-HJKMNP-TV-Z]{26}')
                ->name('members.revoke');

            Route::get('/{event}/albums/{album}', [AlbumController::class, 'show'])
                ->where('event', '[0-9A-HJKMNP-TV-Z]{26}')
                ->where('album', '[0-9A-HJKMNP-TV-Z]{26}')
                ->name('albums.show');

            Route::post('/{event}/albums/{album}/media', [MediaController::class, 'store'])
                ->middleware('throttle:8,1')
                ->where('event', '[0-9A-HJKMNP-TV-Z]{26}')
                ->where('album', '[0-9A-HJKMNP-TV-Z]{26}')
                ->name('albums.media.store');

            Route::get('/{event}/albums/{album}/media/{media}/file/{variant}', [MediaController::class, 'file'])
                ->where('event', '[0-9A-HJKMNP-TV-Z]{26}')
                ->where('album', '[0-9A-HJKMNP-TV-Z]{26}')
                ->where('media', '[0-9A-HJKMNP-TV-Z]{26}')
                ->where('variant', 'web|thumbnail|poster')
                ->name('albums.media.file');

            Route::post('/{event}/albums/{album}/media/{media}/review', [MediaController::class, 'review'])
                ->middleware('throttle:20,1')
                ->where('event', '[0-9A-HJKMNP-TV-Z]{26}')
                ->where('album', '[0-9A-HJKMNP-TV-Z]{26}')
                ->where('media', '[0-9A-HJKMNP-TV-Z]{26}')
                ->name('albums.media.review');

            Route::delete('/{event}/albums/{album}/media/{media}', [MediaController::class, 'destroy'])
                ->middleware('throttle:20,1')
                ->where('event', '[0-9A-HJKMNP-TV-Z]{26}')
                ->where('album', '[0-9A-HJKMNP-TV-Z]{26}')
                ->where('media', '[0-9A-HJKMNP-TV-Z]{26}')
                ->name('albums.media.destroy');

            Route::post('/{event}/albums', [AlbumController::class, 'store'])
                ->where('event', '[0-9A-HJKMNP-TV-Z]{26}')
                ->name('albums.store');

            Route::patch('/{event}/albums/{album}', [AlbumController::class, 'update'])
                ->where('event', '[0-9A-HJKMNP-TV-Z]{26}')
                ->where('album', '[0-9A-HJKMNP-TV-Z]{26}')
                ->name('albums.update');
        });
}

Route::middleware(['auth', 'account.active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->middleware('throttle:6,1')
        ->name('profile.password.update');
});
