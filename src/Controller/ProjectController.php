<?php

namespace App\Controller;

use App\DTO\Project\CreateProjectDTO;
use App\Entity\Project;
use App\Response\ApiResponse;
use App\Service\ProjectService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/projects')]
class ProjectController
{
    public function __construct(
        private ProjectService $projectService,
        private ValidatorInterface $validator
    ) {}

    #[Route('', methods: ['GET'])]
    public function index()
    {
        return ApiResponse::success($this->projectService->list());
    }

    #[Route('', methods: ['POST'])]
    public function store(Request $request)
    {
        $data = json_decode($request->getContent(), true);

        $dto = new CreateProjectDTO(
            name: $data['name'] ?? ''
        );

        $errors = $this->validator->validate($dto);

        if (count($errors) > 0) {
            return ApiResponse::error('Validation failed', (string) $errors, 422);
        }

        $project = $this->projectService->create($dto);

        return ApiResponse::success($project, 'Project created');
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(Project $project)
    {
        return ApiResponse::success($project);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(Project $project)
    {
        $this->projectService->delete($project);

        return ApiResponse::success(null, 'Project deleted');
    }
}
