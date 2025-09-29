<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\Testimonial;

interface TestimonialRepository
{
    public function save(Testimonial $testimonial): Testimonial;

    public function listAll(): array;
}
