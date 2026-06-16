<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveType;
use App\Models\Position;
use App\Models\SalaryComponent;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Reset cache role & permission Spatie
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Permissions
        $permissions = [
            'manage employees',
            'manage payroll',
            'manage recruitment',
            'view reports',
            'manage attendance',
            'manage leave',
        ];
        foreach ($permissions as $name) {
            Permission::firstOrCreate(['name' => $name]);
        }

        // Roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());

        $employee = Role::firstOrCreate(['name' => 'employee']);
        $employee->syncPermissions(['manage attendance', 'manage leave']);

        // Akun admin bawaan
        $adminUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        $adminUser->assignRole('admin');

        // Lookup tables
        $leaveTypes = [
            ['name' => 'Cuti Tahunan', 'default_quota' => 12, 'is_paid' => true],
            ['name' => 'Cuti Sakit', 'default_quota' => 10, 'is_paid' => true],
            ['name' => 'Cuti Melahirkan', 'default_quota' => 90, 'is_paid' => true],
            ['name' => 'Cuti Izin', 'default_quota' => 5, 'is_paid' => false],
        ];
        foreach ($leaveTypes as $lt) {
            LeaveType::create($lt);
        }

        $salaryComponents = [
            ['name' => 'Tunjangan Transport', 'type' => 'earning', 'is_taxable' => false, 'calculation_type' => 'fixed'],
            ['name' => 'Tunjangan Makan', 'type' => 'earning', 'is_taxable' => false, 'calculation_type' => 'fixed'],
            ['name' => 'BPJS Kesehatan', 'type' => 'deduction', 'is_taxable' => false, 'calculation_type' => 'fixed'],
            ['name' => 'BPJS Ketenagakerjaan', 'type' => 'deduction', 'is_taxable' => false, 'calculation_type' => 'fixed'],
            ['name' => 'PPh 21', 'type' => 'deduction', 'is_taxable' => true, 'calculation_type' => 'percentage'],
        ];
        foreach ($salaryComponents as $sc) {
            SalaryComponent::create($sc);
        }

        $workSchedules = [
            ['name' => 'Shift Pagi', 'start_time' => '07:00', 'end_time' => '15:00', 'late_tolerance_minutes' => 15],
            ['name' => 'Shift Siang', 'start_time' => '15:00', 'end_time' => '23:00', 'late_tolerance_minutes' => 15],
            ['name' => 'Shift Malam', 'start_time' => '23:00', 'end_time' => '07:00', 'late_tolerance_minutes' => 15],
            ['name' => 'Reguler', 'start_time' => '08:00', 'end_time' => '17:00', 'late_tolerance_minutes' => 10],
            ['name' => 'Paruh Waktu Pagi', 'start_time' => '08:00', 'end_time' => '14:00', 'late_tolerance_minutes' => 10],
        ];
        foreach ($workSchedules as $ws) {
            WorkSchedule::create($ws);
        }

        // Core HR seeders
        Department::factory(5)->create();
        Position::factory(10)->create();
        Employee::factory(20)->create();
    }
}
