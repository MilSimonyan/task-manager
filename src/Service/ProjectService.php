<?php

namespace App\Service;

use App\DTO\Project\CreateProjectDTO;
use App\Entity\Project;
use App\Repository\ProjectRepository;

class ProjectService
{
    public function __construct(
        private ProjectRepository $projectRepository
    ) {}

    public function create(CreateProjectDTO $dto): Project
    {
        $project = new Project();
        $project->setName($dto->name);

        $this->projectRepository->save($project);

        return $project;
    }

    public function list(): array
    {
        return $this->projectRepository->findAll();
    }

    public function delete(Project $project): void
    {
        $this->projectRepository->remove($project);
    }
}
