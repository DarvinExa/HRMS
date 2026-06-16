<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Department>
 */
class DepartmentFactory extends Factory
{
    protected $model = Department::class;

    public function definition(): array
    {
        $departments = [
            'Sumber Daya Manusia',
            'Keuangan',
            'Pemasaran',
            'Teknologi Informasi',
            'Operasional',
            'Produksi',
            'Penjualan',
            'Logistik',
            'Riset dan Pengembangan',
            'Hukum',
            'Customer Service',
            'Quality Assurance',
        ];

        $name = fake()->unique()->randomElement($departments);
        $code = strtoupper(substr(preg_replace('/\s+/', '', $name), 0, 4));

        return [
            'name' => $name,
            'code' => $code . '-' . fake()->unique()->numberBetween(10, 99),
            'parent_id' => null,
            'description' => fake()->sentence(10),
        ];
    }
}
