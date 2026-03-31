<?php

namespace App\Repositories\Eloquent;

use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TaskRepository implements TaskRepositoryInterface
{
    public function getByProjectIdOrderedByPriority(int $projectId): Collection
    {
        return Task::query()
            ->where('project_id', $projectId)
            ->orderBy('priority')
            ->get();
    }

    public function getMaxPriorityByProjectId(int $projectId): ?int
    {
        return Task::query()
            ->where('project_id', $projectId)
            ->max('priority');
    }

    public function create(array $data): Task
    {
        return Task::query()->create($data);
    }

    public function update(Task $task, array $data): bool
    {
        return $task->update($data);
    }

    public function delete(Task $task): bool
    {
        return (bool) $task->delete();
    }

    public function getProjectTasksForReorder(int $projectId): Collection
    {
        return Task::query()
            ->where('project_id', $projectId)
            ->lockForUpdate()
            ->orderBy('priority')
            ->get(['id', 'project_id', 'priority']);
    }

    public function bulkUpdatePriorities(int $projectId, array $orderedTaskIds, int $startingPriority): void
    {
        $caseSqlParts = [];
        $bindings = [];

        foreach ($orderedTaskIds as $index => $taskId) {
            $caseSqlParts[] = 'WHEN id = ? THEN ?';
            $bindings[] = (int) $taskId;
            $bindings[] = $startingPriority + $index;
        }

        $idPlaceholders = implode(',', array_fill(0, count($orderedTaskIds), '?'));

        $bindings[] = $projectId;

        foreach ($orderedTaskIds as $taskId) {
            $bindings[] = (int) $taskId;
        }

        $sql = sprintf(
            'UPDATE tasks
             SET priority = CASE %s END
             WHERE project_id = ? AND id IN (%s)',
            implode(' ', $caseSqlParts),
            $idPlaceholders
        );

        DB::update($sql, $bindings);
    }
}