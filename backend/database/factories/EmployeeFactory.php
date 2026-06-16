<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\WorkSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        $gender = fake()->randomElement(['male', 'female']);
        $firstName = fake()->firstName($gender);
        $lastName = fake()->lastName();
        $employeeNumber = 'EMP-' . fake()->unique()->numberBetween(1000, 9999);
        $employmentStatus = fake()->randomElement(['permanent', 'contract', 'intern', 'probation']);
        $status = fake()->randomElement(['active', 'active', 'active', 'inactive', 'resigned']);

        $department = Department::inRandomOrder()->first();
        $position = Position::inRandomOrder()->first();
        $workSchedule = WorkSchedule::inRandomOrder()->first();

        $manager = null;
        if (Employee::count() > 3 && fake()->boolean(70)) {
            $manager = Employee::inRandomOrder()->first()->id;
        }

        $joinDate = fake()->dateTimeBetween('-5 years', '-1 month');
        $birthDate = fake()->dateTimeBetween('-45 years', '-20 years');

        $resignDate = null;
        if ($status === 'resigned') {
            $resignDate = fake()->dateTimeBetween($joinDate, 'now');
        }

        return [
            'user_id' => null,
            'employee_number' => $employeeNumber,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => Str::lower(Str::slug($firstName . '.' . $lastName, '.')) . '@' . fake()->safeEmailDomain(),
            'phone' => fake()->phoneNumber(),
            'gender' => $gender,
            'birth_date' => $birthDate,
            'address' => fake()->address(),
            'national_id' => fake()->numerify('3#################'),
            'department_id' => $department?->id ?? null,
            'position_id' => $position?->id ?? null,
            'manager_id' => $manager,
            'work_schedule_id' => $workSchedule?->id ?? null,
            'employment_status' => $employmentStatus,
            'join_date' => $joinDate,
            'resign_date' => $resignDate,
            'status' => $status,
            'basic_salary' => fake()->numberBetween(3000000, 25000000),
            'photo_path' => null,
        ];
    }
}
