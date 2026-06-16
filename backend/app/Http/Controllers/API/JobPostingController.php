<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJobPostingRequest;
use App\Http\Requests\UpdateJobPostingRequest;
use App\Http\Resources\JobPostingResource;
use App\Models\JobPosting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class JobPostingController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $jobPostings = JobPosting::with(['department', 'position'])
            ->when($request->filled('department_id'), fn ($q) => $q->where('department_id', $request->input('department_id')))
            ->when($request->filled('position_id'), fn ($q) => $q->where('position_id', $request->input('position_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('employment_type'), fn ($q) => $q->where('employment_type', $request->input('employment_type')))
            ->when($request->filled('search'), fn ($q) => $q->where('title', 'like', '%' . $request->input('search') . '%'))
            ->latest()
            ->paginate($request->input('per_page', 15));

        return JobPostingResource::collection($jobPostings);
    }

    public function store(StoreJobPostingRequest $request): JsonResponse
    {
        $jobPosting = JobPosting::create($request->validated());

        return response()->json([
            'message' => 'Job posting created successfully.',
            'data' => new JobPostingResource($jobPosting->load(['department', 'position'])),
        ], 201);
    }

    public function show(JobPosting $jobPosting): JsonResponse
    {
        return response()->json([
            'data' => new JobPostingResource($jobPosting->load(['department', 'position', 'applications'])),
        ]);
    }

    public function update(UpdateJobPostingRequest $request, JobPosting $jobPosting): JsonResponse
    {
        $jobPosting->update($request->validated());

        return response()->json([
            'message' => 'Job posting updated successfully.',
            'data' => new JobPostingResource($jobPosting->load(['department', 'position'])),
        ]);
    }

    public function destroy(JobPosting $jobPosting): JsonResponse
    {
        $jobPosting->delete();

        return response()->json([
            'message' => 'Job posting deleted successfully.',
        ]);
    }
}
