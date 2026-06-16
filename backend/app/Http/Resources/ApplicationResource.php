<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'job_posting' => new JobPostingResource($this->whenLoaded('jobPosting')),
            'candidate' => new CandidateResource($this->whenLoaded('candidate')),
            'stage' => $this->stage,
            'applied_at' => $this->applied_at,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
