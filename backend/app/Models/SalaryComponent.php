<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalaryComponent extends Model
{
    /** @use HasFactory<\Database\Factories\SalaryComponentFactory> */
    use HasFactory;

    protected $fillable = ['name', 'type', 'is_taxable', 'calculation_type'];

    protected function casts(): array
    {
        return [
            'is_taxable' => 'boolean',
        ];
    }

    public function payrollDetails(): HasMany
    {
        return $this->hasMany(PayrollDetail::class);
    }
}
