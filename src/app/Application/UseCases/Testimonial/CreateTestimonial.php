<?php

namespace App\Application\UseCases\Testimonial;

use App\Domain\Entities\Testimonial;
use App\Domain\Repositories\TestimonialRepository;

class CreateTestimonial
{
    public function __construct(
        private TestimonialRepository $testimonialRepository
    ) {}

    public function execute(
        string $name,
        string $role,
        string $quote,
        int $rating
    ): Testimonial {
        $testimonial = new Testimonial(
            name: $name,
            role: $role,
            quote: $quote,
            rating: $rating,
        );

        return $this->testimonialRepository->save($testimonial);
    }
}
