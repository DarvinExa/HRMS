<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInterviewRequest;
use App\Http\Requests\UpdateInterviewRequest;
use App\Http\Resources\InterviewResource;
use App\Models\Interview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InterviewController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $interviews = Interview::with(['application', 'interviewer'])
            ->when($request->filled('application_id'), fn ($q) => $q->where('application_id', $request->input('application_id')))
            ->when($request->filled('interviewer_id'), fn ($q) => $q->where('interviewer_id', $request->input('interviewer_id')))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->input('type')))
            ->when($request->filled('result'), fn ($q) => $q->where('result', $request->input('result')))
            ->latest()
            ->paginate($request->input('per_page', 15));

        return InterviewResource::collection($interviews);
    }

    public function store(StoreInterviewRequest $request): JsonResponse
    {
        $interview = Interview::create($request->validated());

        return response()->json([
            'message' => 'Interview scheduled successfully.',
            'data' => new InterviewResource($interview->load(['application', 'interviewer'])),
        ], 201);
    }

    public function show(Interview $interview): JsonResponse
    {
        return response()->json([
            'data' => new InterviewResource($interview->load(['application', 'interviewer'])),
        ]);
    }

    public function update(UpdateInterviewRequest $request, Interview $interview): JsonResponse
    {
        $interview->update($request->validated());

        return response()->json([
            'message' => 'Interview updated successfully.',
            'data' => new InterviewResource($interview->load(['application', 'interviewer'])),
        ]);
    }

    public function destroy(Interview $interview): JsonResponse
    {
        $interview->delete();

        return response()->json([
            'message' => 'Interview deleted successfully.',
        ]);
    }
}
