<?php

namespace App\DTO\Project;

use Symfony\Component\Validator\Constraints as Assert;

class CreateProjectDTO
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public readonly string $name
    ) {}
}
