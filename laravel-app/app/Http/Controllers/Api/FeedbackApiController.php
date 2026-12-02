<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FeedbackResource;
use App\Models\Feedback;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FeedbackApiController extends Controller
{
    /**
     * Display a listing of feedbacks with optional Query Scopes filtering.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Feedback::with(['category', 'tags'])->latest();

        if ($request->boolean('urgent')) {
            $query->urgent();
        }

        if ($request->filled('status')) {
            $query->byStatus($request->input('status'));
        }

        return FeedbackResource::collection($query->get());
    }

    /**
     * Store a newly created feedback in database and return 201 JSON Resource.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);

        $feedback = Feedback::create([
            'category_id' => $validated['category_id'],
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'message'     => $validated['message'],
            'status'      => 'new',
            'is_urgent'   => $request->boolean('is_urgent'),
            'meta'        => [
                'ip'         => $request->ip(),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        $feedback->tags()->sync($request->input('tags', []));

        return (new FeedbackResource($feedback->load(['category', 'tags'])))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display a single feedback with its category, tags, and polymorphic notes.
     */
    public function show(Feedback $feedback): FeedbackResource
    {
        return new FeedbackResource($feedback->load(['category.notes', 'tags', 'notes']));
    }

    /**
     * Update an existing feedback and return updated JSON Resource.
     */
    public function update(Request $request, Feedback $feedback): FeedbackResource
    {
        $validated = $this->validatePayload($request, true);

        $feedback->update([
            'category_id' => $validated['category_id'],
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'message'     => $validated['message'],
            'status'      => $validated['status'],
            'is_urgent'   => $request->boolean('is_urgent'),
        ]);

        $feedback->tags()->sync($request->input('tags', []));

        return new FeedbackResource($feedback->load(['category', 'tags', 'notes']));
    }

    /**
     * Soft-delete the specified feedback.
     */
    public function destroy(Feedback $feedback): JsonResponse
    {
        $feedback->delete();

        return response()->json([
            'message' => 'Заявка перемещена в корзину',
        ]);
    }

    /**
     * Validate incoming API feedback payload.
     */
    private function validatePayload(Request $request, bool $includeStatus = false): array
    {
        $rules = [
            'name'        => ['required', 'string', 'min:2', 'max:49'],
            'email'       => ['required', 'email'],
            'message'     => ['required', 'string', 'min:5', 'max:1000'],
            'category_id' => ['required', 'exists:categories,id'],
            'is_urgent'   => ['nullable', 'boolean'],
            'tags'        => ['nullable', 'array'],
            'tags.*'      => ['exists:tags,id'],
        ];

        if ($includeStatus) {
            $rules['status'] = ['required', 'in:new,in_progress,resolved'];
        }

        return $request->validate($rules);
    }
}
