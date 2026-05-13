<?php

namespace App\Controller;

use App\DTO\Task\CreateTaskDTO;
use App\DTO\Task\UpdateTaskDTO;
use App\Entity\Task;
use App\Response\ApiResponse;
use App\Service\TaskService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/tasks')]
class TaskController
{
    public function __construct(
        private TaskService $taskService,
        private ValidatorInterface $validator
    ) {}

    #[Route('', methods: ['GET'])]
    public function index()
    {
        $tasks = $this->taskService->listOrderedByPriority();

        return ApiResponse::success($tasks);
    }

    #[Route('', methods: ['POST'])]
    public function store(Request $request)
    {
        $data = json_decode($request->getContent(), true);

        $dto = new CreateTaskDTO(
            name: $data['name'] ?? '',
            projectId: $data['projectId'] ?? null,
            priority: $data['priority'] ?? 1
        );

        $errors = $this->validator->validate($dto);

        if (count($errors) > 0) {
            return ApiResponse::error('Validation failed', (string) $errors, 422);
        }

        $task = $this->taskService->create($dto);

        return ApiResponse::success($task, 'Task created');
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(Task $task)
    {
        return ApiResponse::success($task);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(Request $request, Task $task)
    {
        $data = json_decode($request->getContent(), true);

        $dto = new UpdateTaskDTO(
            name: $data['name'] ?? null,
            projectId: $data['projectId'] ?? null,
            priority: $data['priority'] ?? null
        );

        $task = $this->taskService->update($task, $dto);

        return ApiResponse::success($task, 'Task updated');
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(Task $task)
    {
        $this->taskService->delete($task);

        return ApiResponse::success(null, 'Task deleted');
    }
}
