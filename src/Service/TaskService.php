<?php

namespace App\Service;

use App\DTO\Task\CreateTaskDTO;
use App\DTO\Task\UpdateTaskDTO;
use App\Entity\Task;
use App\Repository\TaskRepository;
use App\Repository\ProjectRepository;

class TaskService
{
    public function __construct(
        private TaskRepository $taskRepository,
        private ProjectRepository $projectRepository
    ) {}

    public function create(CreateTaskDTO $dto): Task
    {
        $task = new Task();
        $task->setName($dto->name);
        $task->setPriority($dto->priority);

        if ($dto->projectId) {
            $project = $this->projectRepository->find($dto->projectId);
            $task->setProject($project);
        }

        $this->taskRepository->save($task);

        return $task;
    }

    public function update(Task $task, UpdateTaskDTO $dto): Task
    {
        if ($dto->name !== null) {
            $task->setName($dto->name);
        }

        if ($dto->priority !== null) {
            $task->setPriority($dto->priority);
        }

        if ($dto->projectId !== null) {
            $project = $this->projectRepository->find($dto->projectId);
            $task->setProject($project);
        }

        $this->taskRepository->save($task);

        return $task;
    }

    public function listOrderedByPriority(): array
    {
        return $this->taskRepository->findAllOrderedByPriority();
    }

    public function delete(Task $task): void
    {
        $this->taskRepository->remove($task);
    }
}
