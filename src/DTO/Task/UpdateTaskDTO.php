<?php

namespace App\DTO\Task;

use Symfony\Component\Validator\Constraints as Assert;

class UpdateTaskDTO
{
    public function __construct(
        #[Assert\Length(max: 255)]
        public readonly ?string $name = null,

        #[Assert\Type('integer')]
        public readonly ?int $projectId = null,

        #[Assert\Type('integer')]
        #[Assert\GreaterThanOrEqual(1)]
        public readonly ?int $priority = null
    ) {}
}