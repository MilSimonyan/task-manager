<?php

namespace App\DTO\Task;

use Symfony\Component\Validator\Constraints as Assert;

class CreateTaskDTO
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public readonly string $name,

        #[Assert\Type('integer')]
        public readonly ?int $projectId = null,

        #[Assert\Type('integer')]
        #[Assert\GreaterThanOrEqual(1)]
        public readonly int $priority = 1
    ) {}
}