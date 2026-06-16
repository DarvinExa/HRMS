<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkSchedule extends Model
{
    /** @use HasFactory<\Database\Factories\WorkScheduleFactory> */
    use HasFactory;

    protected $fillable = ['name', 'start_time', 'end_time', 'late_tolerance_minutes'];

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}
