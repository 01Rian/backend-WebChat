<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Entities\Testimonial as TestimonialEntity;
use App\Domain\Repositories\TestimonialRepository;
use App\Models\Testimonial as TestimonialModel;
use Carbon\Carbon;

class EloquentTestimonialRepository implements TestimonialRepository
{
    public function save(TestimonialEntity $testimonial): TestimonialEntity
    {
        $model = $testimonial->id
            ? TestimonialModel::findOrFail($testimonial->id)
            : new TestimonialModel();

        $model->fill([
            'name' => $testimonial->name,
            'role' => $testimonial->role,
            'quote' => $testimonial->quote,
            'rating' => $testimonial->rating,
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function listAll(): array
    {
        return TestimonialModel::query()
            ->orderByDesc('created_at')
            ->get()
            ->map(fn(TestimonialModel $model) => $this->mapToEntity($model))
            ->all();
    }

    private function mapToEntity(TestimonialModel $model): TestimonialEntity
    {
        return new TestimonialEntity(
            id: $model->id,
            name: $model->name,
            role: $model->role,
            quote: $model->quote,
            rating: (int) $model->rating,
            createdAt: $model->created_at ? Carbon::parse($model->created_at) : null,
            updatedAt: $model->updated_at ? Carbon::parse($model->updated_at) : null,
        );
    }
}
