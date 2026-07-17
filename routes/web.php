<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DatabaseController;
use App\Http\Controllers\Admin\GuideController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\ServerController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WebsiteController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\Client\AssetController as ClientAssetController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Client\ReportController as ClientReportController;
use App\Http\Controllers\PublicDisplay\DisplayController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->hasAnyRole(['super admin', 'admin'])
        ? redirect()->route('admin.dashboard')
        : redirect()->route('client.dashboard');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])
    ->middleware(['auth', 'permission:notification.update'])
    ->name('notifications.read');

Route::get('/client/dashboard', ClientDashboardController::class)
    ->middleware(['auth', 'role:client'])
    ->name('client.dashboard');

Route::middleware(['auth', 'role:client'])
    ->prefix('client')
    ->name('client.')
    ->group(function () {
        Route::get('/websites', [ClientAssetController::class, 'websites'])
            ->middleware('permission:website.view')
            ->name('websites.index');
        Route::get('/servers', [ClientAssetController::class, 'servers'])
            ->middleware('permission:server.view')
            ->name('servers.index');
        Route::get('/databases', [ClientAssetController::class, 'databases'])
            ->middleware('permission:database.view')
            ->name('databases.index');
        Route::get('/guides', [ClientAssetController::class, 'guides'])
            ->middleware('permission:guide.view')
            ->name('guides.index');

        Route::get('/reports', [ClientReportController::class, 'index'])
            ->middleware('permission:my-report.view')
            ->name('reports.index');
        Route::get('/reports/create', [ClientReportController::class, 'create'])
            ->middleware('permission:my-report.create')
            ->name('reports.create');
        Route::post('/reports', [ClientReportController::class, 'store'])
            ->middleware('permission:my-report.create')
            ->name('reports.store');
        Route::get('/reports/{report}', [ClientReportController::class, 'show'])
            ->middleware('permission:my-report.view')
            ->name('reports.show');
        Route::post('/reports/{report}/reply', [ClientReportController::class, 'reply'])
            ->middleware('permission:my-report.view')
            ->name('reports.reply');
    });

Route::get('/admin/dashboard', AdminDashboardController::class)
    ->middleware(['auth', 'role:super admin,admin'])
    ->name('admin.dashboard');

Route::middleware(['auth', 'role:super admin,admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/websites', [WebsiteController::class, 'index'])
            ->middleware('permission:website.view')
            ->name('websites.index');
        Route::get('/websites/create', [WebsiteController::class, 'create'])
            ->middleware('permission:website.create')
            ->name('websites.create');
        Route::post('/websites', [WebsiteController::class, 'store'])
            ->middleware('permission:website.create')
            ->name('websites.store');
        Route::get('/websites/{website}', [WebsiteController::class, 'show'])
            ->middleware('permission:website.view')
            ->name('websites.show');
        Route::get('/websites/{website}/edit', [WebsiteController::class, 'edit'])
            ->middleware('permission:website.update')
            ->name('websites.edit');
        Route::put('/websites/{website}', [WebsiteController::class, 'update'])
            ->middleware('permission:website.update')
            ->name('websites.update');
        Route::delete('/websites/{website}', [WebsiteController::class, 'destroy'])
            ->middleware('permission:website.delete')
            ->name('websites.destroy');

        Route::get('/servers', [ServerController::class, 'index'])
            ->middleware('permission:server.view')
            ->name('servers.index');
        Route::get('/servers/create', [ServerController::class, 'create'])
            ->middleware('permission:server.create')
            ->name('servers.create');
        Route::post('/servers', [ServerController::class, 'store'])
            ->middleware('permission:server.create')
            ->name('servers.store');
        Route::get('/servers/{server}', [ServerController::class, 'show'])
            ->middleware('permission:server.view')
            ->name('servers.show');
        Route::get('/servers/{server}/edit', [ServerController::class, 'edit'])
            ->middleware('permission:server.update')
            ->name('servers.edit');
        Route::put('/servers/{server}', [ServerController::class, 'update'])
            ->middleware('permission:server.update')
            ->name('servers.update');
        Route::delete('/servers/{server}', [ServerController::class, 'destroy'])
            ->middleware('permission:server.delete')
            ->name('servers.destroy');

        Route::get('/databases', [DatabaseController::class, 'index'])
            ->middleware('permission:database.view')
            ->name('databases.index');
        Route::get('/databases/create', [DatabaseController::class, 'create'])
            ->middleware('permission:database.create')
            ->name('databases.create');
        Route::post('/databases', [DatabaseController::class, 'store'])
            ->middleware('permission:database.create')
            ->name('databases.store');
        Route::get('/databases/{database}', [DatabaseController::class, 'show'])
            ->middleware('permission:database.view')
            ->name('databases.show');
        Route::get('/databases/{database}/edit', [DatabaseController::class, 'edit'])
            ->middleware('permission:database.update')
            ->name('databases.edit');
        Route::put('/databases/{database}', [DatabaseController::class, 'update'])
            ->middleware('permission:database.update')
            ->name('databases.update');
        Route::delete('/databases/{database}', [DatabaseController::class, 'destroy'])
            ->middleware('permission:database.delete')
            ->name('databases.destroy');

        Route::get('/guides', [GuideController::class, 'index'])
            ->middleware('permission:guide.view')
            ->name('guides.index');
        Route::get('/guides/create', [GuideController::class, 'create'])
            ->middleware('permission:guide.create')
            ->name('guides.create');
        Route::post('/guides', [GuideController::class, 'store'])
            ->middleware('permission:guide.create')
            ->name('guides.store');
        Route::get('/guides/{guide}', [GuideController::class, 'show'])
            ->middleware('permission:guide.view')
            ->name('guides.show');
        Route::get('/guides/{guide}/edit', [GuideController::class, 'edit'])
            ->middleware('permission:guide.update')
            ->name('guides.edit');
        Route::put('/guides/{guide}', [GuideController::class, 'update'])
            ->middleware('permission:guide.update')
            ->name('guides.update');
        Route::delete('/guides/{guide}', [GuideController::class, 'destroy'])
            ->middleware('permission:guide.delete')
            ->name('guides.destroy');

        Route::get('/reports', [AdminReportController::class, 'index'])
            ->middleware('permission:report.view')
            ->name('reports.index');
        Route::get('/reports/{report}', [AdminReportController::class, 'show'])
            ->middleware('permission:report.view')
            ->name('reports.show');
        Route::post('/reports/{report}/approve', [AdminReportController::class, 'approve'])
            ->middleware('permission:report.approve')
            ->name('reports.approve');
        Route::post('/reports/{report}/reject', [AdminReportController::class, 'reject'])
            ->middleware('permission:report.reject')
            ->name('reports.reject');
        Route::put('/reports/{report}/status', [AdminReportController::class, 'updateStatus'])
            ->middleware('permission:report.update')
            ->name('reports.status');
        Route::post('/reports/{report}/resolve', [AdminReportController::class, 'resolve'])
            ->middleware('permission:report.resolve')
            ->name('reports.resolve');
        Route::post('/reports/{report}/reply', [AdminReportController::class, 'reply'])
            ->middleware('permission:report.reply')
            ->name('reports.reply');

        Route::middleware('role:super admin')->group(function () {
            Route::get('/users', [UserController::class, 'index'])
                ->middleware('permission:user.view')
                ->name('users.index');
            Route::get('/users/create', [UserController::class, 'create'])
                ->middleware('permission:user.create')
                ->name('users.create');
            Route::post('/users', [UserController::class, 'store'])
                ->middleware('permission:user.create')
                ->name('users.store');
            Route::get('/users/{user}', [UserController::class, 'show'])
                ->middleware('permission:user.view')
                ->name('users.show');
            Route::get('/users/{user}/edit', [UserController::class, 'edit'])
                ->middleware('permission:user.update')
                ->name('users.edit');
            Route::put('/users/{user}', [UserController::class, 'update'])
                ->middleware('permission:user.update')
                ->name('users.update');
            Route::put('/users/{user}/reset-password', [UserController::class, 'resetPassword'])
                ->middleware('permission:user.reset-password')
                ->name('users.reset-password');
            Route::delete('/users/{user}', [UserController::class, 'destroy'])
                ->middleware('permission:user.delete')
                ->name('users.destroy');

            Route::get('/roles', [RoleController::class, 'index'])
                ->middleware('permission:role.view')
                ->name('roles.index');
            Route::get('/roles/create', [RoleController::class, 'create'])
                ->middleware('permission:role.create')
                ->name('roles.create');
            Route::post('/roles', [RoleController::class, 'store'])
                ->middleware('permission:role.create')
                ->name('roles.store');
            Route::get('/roles/{role}', [RoleController::class, 'show'])
                ->middleware('permission:role.view')
                ->name('roles.show');
            Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])
                ->middleware('permission:role.update')
                ->name('roles.edit');
            Route::put('/roles/{role}', [RoleController::class, 'update'])
                ->middleware('permission:role.update')
                ->name('roles.update');
            Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
                ->middleware('permission:role.delete')
                ->name('roles.destroy');
        });
    });

Route::get('/display', DisplayController::class)->name('display.index');
