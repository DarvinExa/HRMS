<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends Model
{
    /** @use HasFactory<\Database\Factories\CandidateFactory> */
    use HasFactory;

    protected $fillable = ['full_name', 'email', 'phone', 'resume_path', 'current_company'];

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
