<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ReportingModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_report_permission_cannot_access_reporting(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('admin.reports.index'));
        $response->assertForbidden();
    }

    public function test_user_with_report_permission_can_access_reporting(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('administrateur-metier');

        $response = $this->actingAs($user)->get(route('admin.reports.index'));
        $response->assertOk()->assertSeeText('Rapports institutionnels');
    }

    public function test_user_with_report_permission_can_export_reports(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('administrateur-metier');

        $from = now()->subMonth()->format('Y-m-d');
        $to = now()->format('Y-m-d');

        $excelDecisions = $this->actingAs($user)->get(route('admin.reports.export', ['report' => 'plan-progress', 'format' => 'excel', 'from' => $from, 'to' => $to]));
        $excelDecisions->assertOk();

        $excelOperational = $this->actingAs($user)->get(route('admin.reports.export', ['report' => 'responsible', 'format' => 'excel', 'from' => $from, 'to' => $to]));
        $excelOperational->assertOk();

        $csv = $this->actingAs($user)->get(route('admin.reports.export', ['report' => 'delays', 'format' => 'csv', 'from' => $from, 'to' => $to]));
        $csv->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $pdf = $this->actingAs($user)->get(route('admin.reports.export', ['report' => 'deliverables', 'format' => 'pdf', 'from' => $from, 'to' => $to]));
        $pdf->assertOk();
        $pdf->assertHeader('content-type', 'application/pdf');

        $comparison = $this->actingAs($user)->get(route('admin.reports.export', ['report' => 'period-comparison', 'format' => 'excel', 'from' => $from, 'to' => $to]));
        $comparison->assertOk();

        $compliance = $this->actingAs($user)->get(route('admin.reports.export', ['report' => 'update-compliance', 'format' => 'csv', 'from' => $from, 'to' => $to]));
        $compliance->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $audit = $this->actingAs($user)->get(route('admin.reports.export', ['report' => 'audit-modifications', 'format' => 'excel', 'from' => $from, 'to' => $to]));
        $audit->assertOk();

        $executive = $this->actingAs($user)->get(route('admin.reports.export', ['report' => 'executive-performance', 'format' => 'pdf', 'from' => $from, 'to' => $to]));
        $executive->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_user_without_report_export_permission_cannot_export(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->givePermissionTo(Permission::findByName('report.generate'));

        $from = now()->subMonth()->format('Y-m-d');
        $to = now()->format('Y-m-d');

        $response = $this->actingAs($user)->get(route('admin.reports.export', [
            'report' => 'plan-progress',
            'format' => 'excel',
            'from' => $from,
            'to' => $to,
        ]));

        $response->assertForbidden();
    }
}
