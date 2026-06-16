<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreApplicationRequest;
use App\Http\Requests\UpdateApplicationRequest;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ApplicationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $applications = Application::with(['jobPosting', 'candidate'])
            ->when($request->filled('job_posting_id'), fn ($q) => $q->where('job_posting_id', $request->input('job_posting_id')))
            ->when($request->filled('candidate_id'), fn ($q) => $q->where('candidate_id', $request->input('candidate_id')))
            ->when($request->filled('stage'), fn ($q) => $q->where('stage', $request->input('stage')))
            ->latest()
            ->paginate($request->input('per_page', 15));

        return ApplicationResource::collection($applications);
    }

    public function store(StoreApplicationRequest $request): JsonResponse
    {
        $application = Application::create($request->validated());

        return response()->json([
            'message' => 'Application created successfully.',
            'data' => new ApplicationResource($application->load(['jobPosting', 'candidate'])),
        ], 201);
    }

    public function show(Application $application): JsonResponse
    {
        return response()->json([
            'data' => new ApplicationResource($application->load(['jobPosting', 'candidate', 'interviews'])),
        ]);
    }

    public function update(UpdateApplicationRequest $request, Application $application): JsonResponse
    {
        $application->update($request->validated());

        return response()->json([
            'message' => 'Application updated successfully.',
            'data' => new ApplicationResource($application->load(['jobPosting', 'candidate'])),
        ]);
    }

    public function destroy(Application $application): JsonResponse
    {
        $application->delete();

        return response()->json([
            'message' => 'Application deleted successfully.',
        ]);
    }
}
