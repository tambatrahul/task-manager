<?php

namespace App\Repositories\Interfaces;

use App\Models\Task;
use Illuminate\Support\Collection;

interface TaskRepositoryInterface
{
    public function getByProjectIdOrderedByPriority(int $projectId): Collection;

    public function getMaxPriorityByProjectId(int $projectId): ?int;

    public function create(array $data): Task;

    public function update(Task $task, array $data): bool;

    public function delete(Task $task): bool;

    public function getProjectTasksForReorder(int $projectId): Collection;

    public function bulkUpdatePriorities(int $projectId, array $orderedTaskIds, int $startingPriority): void;
}