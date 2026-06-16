<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InterviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'application' => new ApplicationResource($this->whenLoaded('application')),
            'interviewer' => new EmployeeResource($this->whenLoaded('interviewer')),
            'scheduled_at' => $this->scheduled_at,
            'type' => $this->type,
            'result' => $this->result,
            'feedback' => $this->feedback,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
