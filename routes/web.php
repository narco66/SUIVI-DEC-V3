<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Public\PortalController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\ReportingController;
use App\Http\Controllers\Admin\SystemSettingController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\CommunitySessionController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\DecisionController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\DeliverableController;
use App\Http\Controllers\Admin\DirectionController;
use App\Http\Controllers\Admin\InstitutionController;
use App\Http\Controllers\Admin\MilestoneController;
use App\Http\Controllers\Admin\NotificationCenterController;
use App\Http\Controllers\Admin\NotificationPreferenceController;
use App\Http\Controllers\Admin\OrganController;
use App\Http\Controllers\Admin\PlanActionController;
use App\Http\Controllers\Admin\ActionPlanController;
use App\Http\Controllers\Admin\StrategicAxisController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\ActorAssignmentController;
use App\Http\Controllers\Admin\OperationalUpdateController;
use App\Http\Controllers\Admin\ValidationRequestController;
use App\Http\Controllers\Admin\PlanningDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'home'])->name('home');
Route::prefix('public')->name('public.')->group(function (): void {
    Route::get('about', [PortalController::class, 'about'])->name('about');
    Route::get('objectives', [PortalController::class, 'objectives'])->name('objectives');
    Route::get('modules', [PortalController::class, 'modules'])->name('modules');
    Route::get('process', [PortalController::class, 'process'])->name('process');
    Route::get('governance', [PortalController::class, 'governance'])->name('governance');
    Route::get('security', [PortalController::class, 'security'])->name('security');
    Route::get('help', [PortalController::class, 'help'])->name('help');
    Route::get('contact', [PortalController::class, 'contact'])->name('contact');
    Route::get('legal', [PortalController::class, 'legal'])->name('legal');
    Route::get('privacy', [PortalController::class, 'privacy'])->name('privacy');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified', 'password.rotation'])
    ->name('dashboard');

Route::middleware(['auth', 'verified', 'password.rotation'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::resource('users', UserController::class)->except(['show']);
    Route::get('roles', [RolePermissionController::class, 'index'])->name('roles.index');
    Route::put('roles/{role}', [RolePermissionController::class, 'update'])->name('roles.update');
    Route::resource('countries', CountryController::class)->except(['show']);
    Route::resource('institutions', InstitutionController::class)->except(['show']);
    Route::resource('departments', DepartmentController::class)->except(['show']);
    Route::resource('directions', DirectionController::class)->except(['show']);
    Route::resource('organs', OrganController::class)->except(['show']);
    Route::resource('sessions', CommunitySessionController::class)->except(['show']);
    Route::resource('decisions', DecisionController::class)->except(['show']);
    // Planning dashboard, gantt et tableau analytique
    Route::get('planning/dashboard', [PlanningDashboardController::class, 'dashboard'])->name('planning.dashboard');
    Route::get('planning/gantt',     [PlanningDashboardController::class, 'gantt'])->name('planning.gantt');
    Route::get('planning/tableau',   [PlanningDashboardController::class, 'tableau'])->name('planning.tableau');

    Route::resource('action-plans', ActionPlanController::class);
    Route::resource('axes', StrategicAxisController::class)->except(['show']);
    Route::resource('plan-actions', PlanActionController::class)->except(['show']);
    Route::resource('activities', ActivityController::class)->except(['show']);
    Route::resource('milestones', MilestoneController::class)->except(['show']);
    Route::resource('deliverables', DeliverableController::class)->except(['show']);
    Route::resource('assignments', ActorAssignmentController::class)->except(['show']);
    Route::resource('operational-updates', OperationalUpdateController::class)->except(['show']);
    Route::resource('documents', DocumentController::class)->except(['show']);
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::get('notifications', [NotificationCenterController::class, 'index'])->name('notifications.index');
    Route::patch('notifications/read-all', [NotificationCenterController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::patch('notifications/{notification}/read', [NotificationCenterController::class, 'markAsRead'])->name('notifications.read');
    Route::get('notification-preferences', [NotificationPreferenceController::class, 'edit'])->name('notifications.preferences.edit');
    Route::put('notification-preferences', [NotificationPreferenceController::class, 'update'])->name('notifications.preferences.update');
    Route::resource('validations', ValidationRequestController::class)->except(['show']);
    Route::post('validations/{validation}/submit', [ValidationRequestController::class, 'submit'])->name('validations.submit');
    Route::post('validations/{validation}/approve', [ValidationRequestController::class, 'approve'])->name('validations.approve');
    Route::post('validations/{validation}/reject', [ValidationRequestController::class, 'reject'])->name('validations.reject');
    Route::get('reports', [ReportingController::class, 'index'])->name('reports.index');
    Route::get('reports/export/{report}/{format}', [ReportingController::class, 'export'])
        ->whereIn('report', ['plan-progress', 'axis', 'responsible', 'delays', 'deliverables', 'decision', 'session', 'pending-validations', 'period-comparison', 'update-compliance', 'audit-modifications', 'executive-performance'])
        ->whereIn('format', ['pdf', 'excel', 'csv'])
        ->name('reports.export');
    Route::get('reports/export/decisions-excel', [ReportingController::class, 'exportDecisionsExcel'])->name('reports.export.decisions-excel');
    Route::get('reports/export/operational-excel', [ReportingController::class, 'exportOperationalExcel'])->name('reports.export.operational-excel');
    Route::get('reports/export/global-pdf', [ReportingController::class, 'exportPdf'])->name('reports.export.global-pdf');
    Route::get('audit', [AuditLogController::class, 'index'])->name('audit.index');
    Route::get('audit/export/csv', [AuditLogController::class, 'exportCsv'])->name('audit.export.csv');
    Route::resource('settings', SystemSettingController::class)->except(['show']);
});

require __DIR__.'/auth.php';
