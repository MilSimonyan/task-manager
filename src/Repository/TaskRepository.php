<?php

namespace App\Repository;

use App\Entity\Task;
use Doctrine\Persistence\ManagerRegistry;

class TaskRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Task::class);
    }

    /**
     * Example: get tasks ordered by priority
     */
    public function findAllOrderedByPriority(): array
    {
        return $this->createQueryBuilder('t')
            ->orderBy('t.priority', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Example: tasks by project
     */
    public function findByProject(int $projectId): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.project = :projectId')
            ->setParameter('projectId', $projectId)
            ->orderBy('t.priority', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
