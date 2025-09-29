<?php

namespace App\Domain\Entities;

use Carbon\Carbon;

class Testimonial
{
    public function __construct(
        public readonly string $name,
        public readonly string $role,
        public readonly string $quote,
        public readonly int $rating,
        public ?int $id = null,
        public readonly ?Carbon $createdAt = null,
        public readonly ?Carbon $updatedAt = null,
    ) {}
}
