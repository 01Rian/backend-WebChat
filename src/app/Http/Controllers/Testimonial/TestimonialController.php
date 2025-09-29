<?php

namespace App\Http\Controllers\Testimonial;

use App\Application\UseCases\Testimonial\CreateTestimonial;
use App\Application\UseCases\Testimonial\ListTestimonials;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function __construct(
        private ListTestimonials $listTestimonials,
        private CreateTestimonial $createTestimonial
    ) {}

    public function index(): JsonResponse
    {
        $testimonials = $this->listTestimonials->execute();

        $response = array_map(function ($testimonial) {
            return [
                'id' => $testimonial->id,
                'name' => $testimonial->name,
                'role' => $testimonial->role,
                'quote' => $testimonial->quote,
                'rating' => $testimonial->rating,
                'created_at' => $testimonial->createdAt?->toISOString(),
                'updated_at' => $testimonial->updatedAt?->toISOString(),
            ];
        }, $testimonials);

        return response()->json($response);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'quote' => ['required', 'string', 'max:1000'],
            'rating' => ['required', 'integer', 'between:1,5'],
        ]);

        $testimonial = $this->createTestimonial->execute(
            $validated['name'],
            $validated['role'],
            $validated['quote'],
            $validated['rating']
        );

        return response()->json([
            'id' => $testimonial->id,
            'name' => $testimonial->name,
            'role' => $testimonial->role,
            'quote' => $testimonial->quote,
            'rating' => $testimonial->rating,
            'created_at' => $testimonial->createdAt?->toISOString(),
            'updated_at' => $testimonial->updatedAt?->toISOString(),
        ], 201);
    }
}
