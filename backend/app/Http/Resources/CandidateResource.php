<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CandidateResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'resume_path' => $this->resume_path,
            'current_company' => $this->current_company,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
