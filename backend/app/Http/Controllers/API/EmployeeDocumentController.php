<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeDocumentRequest;
use App\Http\Requests\UpdateEmployeeDocumentRequest;
use App\Http\Resources\EmployeeDocumentResource;
use App\Models\EmployeeDocument;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EmployeeDocumentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $documents = EmployeeDocument::with(['employee'])
            ->when($request->filled('employee_id'), fn ($q) => $q->where('employee_id', $request->input('employee_id')))
            ->when($request->filled('document_type'), fn ($q) => $q->where('document_type', $request->input('document_type')))
            ->latest()
            ->paginate($request->input('per_page', 15));

        return EmployeeDocumentResource::collection($documents);
    }

    public function store(StoreEmployeeDocumentRequest $request): JsonResponse
    {
        $document = EmployeeDocument::create($request->validated());

        return response()->json([
            'message' => 'Employee document created successfully.',
            'data' => new EmployeeDocumentResource($document->load(['employee'])),
        ], 201);
    }

    public function show(EmployeeDocument $employeeDocument): JsonResponse
    {
        return response()->json([
            'data' => new EmployeeDocumentResource($employeeDocument->load(['employee'])),
        ]);
    }

    public function update(UpdateEmployeeDocumentRequest $request, EmployeeDocument $employeeDocument): JsonResponse
    {
        $employeeDocument->update($request->validated());

        return response()->json([
            'message' => 'Employee document updated successfully.',
            'data' => new EmployeeDocumentResource($employeeDocument->load(['employee'])),
        ]);
    }

    public function destroy(EmployeeDocument $employeeDocument): JsonResponse
    {
        $employeeDocument->delete();

        return response()->json([
            'message' => 'Employee document deleted successfully.',
        ]);
    }
}
