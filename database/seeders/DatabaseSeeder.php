<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Payroll;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Section;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $permissions = collect([
            ['name' => 'users.manage', 'display_name' => 'إدارة المستخدمين', 'group' => 'النظام'],
            ['name' => 'roles.manage', 'display_name' => 'إدارة الأدوار والصلاحيات', 'group' => 'النظام'],
            ['name' => 'settings.manage', 'display_name' => 'إدارة الفروع والأقسام', 'group' => 'الإعدادات'],
            ['name' => 'patients.manage', 'display_name' => 'إدارة المرضى', 'group' => 'العيادات'],
            ['name' => 'doctors.manage', 'display_name' => 'إدارة الأطباء', 'group' => 'العيادات'],
            ['name' => 'appointments.manage', 'display_name' => 'إدارة المواعيد', 'group' => 'التشغيل'],
            ['name' => 'visits.manage', 'display_name' => 'إدارة الزيارات الطبية', 'group' => 'التشغيل'],
            ['name' => 'vitals.manage', 'display_name' => 'إدارة العلامات الحيوية', 'group' => 'التشغيل'],
            ['name' => 'prescriptions.manage', 'display_name' => 'إدارة الوصفات الطبية', 'group' => 'التشغيل الطبي'],
            ['name' => 'medical_orders.manage', 'display_name' => 'إدارة المختبر والأشعة', 'group' => 'التشغيل الطبي'],
            ['name' => 'pharmacy.manage', 'display_name' => 'إدارة الصيدلية والمخزون', 'group' => 'الصيدلية'],
            ['name' => 'insurance.manage', 'display_name' => 'إدارة التأمين الطبي', 'group' => 'المالية'],
            ['name' => 'invoices.manage', 'display_name' => 'إدارة الفواتير', 'group' => 'المالية'],
            ['name' => 'payrolls.manage', 'display_name' => 'إدارة رواتب الموظفين', 'group' => 'المالية'],
            ['name' => 'reports.view', 'display_name' => 'عرض التقارير', 'group' => 'التقارير'],
            ['name' => 'audit_logs.view', 'display_name' => 'عرض سجل العمليات', 'group' => 'النظام'],
        ])->map(fn (array $permission) => Permission::updateOrCreate(
            ['name' => $permission['name']],
            $permission
        ));

        $superAdminRole = Role::updateOrCreate(
            ['name' => 'super-admin'],
            [
                'display_name' => 'مدير النظام',
                'description' => 'يمتلك كل صلاحيات النظام.',
                'is_system' => true,
            ]
        );
        $superAdminRole->permissions()->sync($permissions->pluck('id'));

        Role::updateOrCreate(
            ['name' => 'branch-manager'],
            [
                'display_name' => 'مدير فرع',
                'description' => 'إدارة العمليات اليومية للفرع والتقارير.',
                'is_system' => true,
            ]
        )->permissions()->sync(
            Permission::whereIn('name', [
                'patients.manage',
                'doctors.manage',
                'appointments.manage',
                'visits.manage',
                'prescriptions.manage',
                'medical_orders.manage',
                'invoices.manage',
                'reports.view',
            ])->pluck('id')
        );

        Role::updateOrCreate(
            ['name' => 'reception'],
            [
                'display_name' => 'الاستقبال',
                'description' => 'إدارة المرضى والمواعيد.',
                'is_system' => true,
            ]
        )->permissions()->sync(
            Permission::whereIn('name', ['patients.manage', 'appointments.manage'])->pluck('id')
        );

        Role::updateOrCreate(
            ['name' => 'doctor'],
            [
                'display_name' => 'طبيب',
                'description' => 'إدارة الزيارات الطبية ومراجعة المرضى.',
                'is_system' => true,
            ]
        )->permissions()->sync(
            Permission::whereIn('name', ['patients.manage', 'visits.manage', 'prescriptions.manage', 'medical_orders.manage'])->pluck('id')
        );

        Role::updateOrCreate(
            ['name' => 'nurse'],
            [
                'display_name' => 'تمريض',
                'description' => 'تسجيل العلامات الحيوية ومساندة الزيارات الطبية.',
                'is_system' => true,
            ]
        )->permissions()->sync(
            Permission::whereIn('name', ['patients.manage', 'appointments.manage', 'vitals.manage', 'visits.manage'])->pluck('id')
        );

        Role::updateOrCreate(
            ['name' => 'pharmacist'],
            [
                'display_name' => 'صيدلي',
                'description' => 'إدارة الأدوية والمخزون وصرف الوصفات.',
                'is_system' => true,
            ]
        )->permissions()->sync(
            Permission::whereIn('name', ['pharmacy.manage', 'prescriptions.manage'])->pluck('id')
        );

        Role::updateOrCreate(
            ['name' => 'accountant'],
            [
                'display_name' => 'محاسب',
                'description' => 'إدارة الفواتير ودفع رواتب الموظفين.',
                'is_system' => true,
            ]
        )->permissions()->sync(
            Permission::whereIn('name', ['invoices.manage', 'payrolls.manage', 'insurance.manage', 'reports.view'])->pluck('id')
        );

        $superUser = User::updateOrCreate([
            'email' => 'zidan@gmail.com',
        ], [
            'name' => 'Super Admin',
            'password' => bcrypt('zidan227'),
            'is_super_admin' => true,
        ]);
        $superUser->roles()->sync([$superAdminRole->id]);

        $accountant = User::updateOrCreate([
            'email' => 'accountant@hospital.test',
        ], [
            'name' => 'Accountant',
            'password' => bcrypt('password'),
            'is_super_admin' => false,
        ]);
        $accountant->roles()->sync(Role::where('name', 'accountant')->pluck('id'));

        $branch = Branch::updateOrCreate(['code' => 'MAIN'], [
            'name' => 'الفرع الرئيسي',
            'phone' => '0910000000',
            'city' => 'طرابلس',
            'status' => 'active',
        ]);

        $accountant->update(['branch_id' => $branch->id]);

        $section = Section::updateOrCreate([
            'branch_id' => $branch->id,
            'code' => 'GEN',
        ], [
            'branch_id' => $branch->id,
            'name' => 'العيادات العامة',
            'status' => 'active',
        ]);

        $patients = Patient::factory(10)->create(['branch_id' => $branch->id]);

        $doctor = Doctor::updateOrCreate(['code' => 'DR-001'], [
            'branch_id' => $branch->id,
            'section_id' => $section->id,
            'name' => 'د. ليلى منصور',
            'specialty' => 'طب عام',
            'consultation_fee' => 75,
            'status' => 'active',
        ]);

        $patients->take(5)->each(function (Patient $patient) use ($branch, $doctor): void {
            Appointment::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'branch_id' => $branch->id,
                'starts_at' => now()->addDays(rand(0, 5))->setTime(rand(9, 16), 0),
                'duration_minutes' => 30,
                'booking_fee' => 75,
                'paid_amount' => 75,
                'payment_status' => 'paid',
                'payment_method' => 'cash',
                'type' => 'consultation',
                'status' => 'scheduled',
            ]);

            Invoice::factory()->create([
                'patient_id' => $patient->id,
                'branch_id' => $branch->id,
            ]);
        });

        Payroll::updateOrCreate([
            'employee_id' => $accountant->id,
            'period_month' => now()->startOfMonth()->toDateString(),
        ], [
            'branch_id' => $branch->id,
            'basic_salary' => 1800,
            'allowances' => 200,
            'deductions' => 0,
            'paid_amount' => 2000,
            'payment_method' => 'bank_transfer',
            'status' => 'paid',
            'paid_at' => now(),
            'paid_by' => $superUser->id,
            'notes' => 'راتب تجريبي للمحاسب.',
        ]);
    }
}
