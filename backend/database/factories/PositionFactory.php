<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Position>
 */
class PositionFactory extends Factory
{
    protected $model = Position::class;

    public function definition(): array
    {
        $positions = [
            'Staff Administrasi',
            'Analis Keuangan',
            'Manajer Pemasaran',
            'Programmer',
            'Supervisor Operasional',
            'Teknisi Produksi',
            'Sales Executive',
            'Manajer Logistik',
            'Peneliti',
            'Konsultan Hukum',
            'Customer Service Representative',
            'Quality Assurance Specialist',
            'Manajer Sumber Daya Manusia',
            'Akuntan',
            'Spesialis IT',
            'Koordinator Gudang',
            'Desainer Grafis',
            'Copywriter',
            'Business Analyst',
            'Project Manager',
        ];

        $levels = ['Staff', 'Supervisor', 'Manager', 'Senior Manager', 'Direktur'];

        return [
            'department_id' => Department::inRandomOrder()->first()->id ?? Department::factory(),
            'name' => fake()->unique()->randomElement($positions),
            'level' => fake()->randomElement($levels),
        ];
    }
}
