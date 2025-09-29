<?php

namespace App\Application\UseCases\Testimonial;

use App\Domain\Repositories\TestimonialRepository;

class ListTestimonials
{
    public function __construct(
        private TestimonialRepository $testimonialRepository
    ) {}

    public function execute(): array
    {
        return $this->testimonialRepository->listAll();
    }
}
