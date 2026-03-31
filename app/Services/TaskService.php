<?php

namespace App\Services;

use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TaskService
{
    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository
    ) {}

    /**
     * Get all tasks for a project ordered by priority.
     *
     * @param int $projectId
     * @return Collection<int, Task>
     */
    public function getTasksByProjectId(int $projectId): Collection
    {
        return $this->taskRepository->getByProjectIdOrderedByPriority($projectId);
    }

    /**
     * Create a new task with next priority.
     *
     * @param array{
     *     project_id: int,
     *     name: string
     * } $data
     * @return Task
     */
    public function createTask(array $data): Task
    {
        $projectId = (int) $data['project_id'];

        return $this->taskRepository->create([
            'project_id' => $projectId,
            'name' => $data['name'],
            'priority' => $this->getNextPriority($projectId),
        ]);
    }

    /**
     * Update a task. Handles project change and priority adjustment.
     *
     * @param Task $task
     * @param array{
     *     project_id: int,
     *     name: string
     * } $data
     * @return void
     */
    public function updateTask(Task $task, array $data): void
    {
        $newProjectId = (int) $data['project_id'];
        $oldProjectId = (int) $task->project_id;

        DB::transaction(function () use ($task, $data, $newProjectId, $oldProjectId): void {
            if ($oldProjectId !== $newProjectId) {
                $this->taskRepository->update($task, [
                    'project_id' => $newProjectId,
                    'name' => $data['name'],
                    'priority' => $this->getNextPriority($newProjectId),
                ]);

                $this->compactProjectPriorities($oldProjectId);

                return;
            }

            $this->taskRepository->update($task, [
                'name' => $data['name'],
            ]);
        });
    }

    /**
     * Delete a task and re-order remaining priorities.
     *
     * @param Task $task
     * @return void
     */
    public function deleteTask(Task $task): void
    {
        $projectId = (int) $task->project_id;

        DB::transaction(function () use ($task, $projectId): void {
            $this->taskRepository->delete($task);
            $this->compactProjectPriorities($projectId);
        });
    }

    /**
     * Reorder tasks within a project.
     *
     * @param int $projectId
     * @param array<int> $orderedTaskIds
     * @return void
     *
     * @throws InvalidArgumentException
     */
    public function reorder(int $projectId, array $orderedTaskIds): void
    {
        DB::transaction(function () use ($projectId, $orderedTaskIds): void {
            $tasks = $this->taskRepository->getProjectTasksForReorder($projectId);

            $this->validateReorderPayload($tasks, $orderedTaskIds);

            $temporaryOffset = ((int) $tasks->max('priority')) + count($orderedTaskIds) + 100;

            $this->taskRepository->bulkUpdatePriorities($projectId, $orderedTaskIds, $temporaryOffset);
            $this->taskRepository->bulkUpdatePriorities($projectId, $orderedTaskIds, 1);
        });
    }

     /**
     * Get next priority for a project.
     *
     * @param int $projectId
     * @return int
     */
    private function getNextPriority(int $projectId): int
    {
        return ((int) $this->taskRepository->getMaxPriorityByProjectId($projectId)) + 1;
    }

    /**
     * Reassign priorities sequentially starting from 1.
     *
     * @param int $projectId
     * @return void
     */
    private function compactProjectPriorities(int $projectId): void
    {
        $tasks = $this->taskRepository->getByProjectIdOrderedByPriority($projectId);

        foreach ($tasks as $index => $task) {
            $newPriority = $index + 1;

            if ($task->priority !== $newPriority) {
                $this->taskRepository->update($task, [
                    'priority' => $newPriority,
                ]);
            }
        }
    }

    /**
     * Validate reorder payload matches existing tasks.
     *
     * @param Collection<int, Task> $tasks
     * @param array<int> $orderedTaskIds
     * @return void
     *
     * @throws InvalidArgumentException
     */
    private function validateReorderPayload(Collection $tasks, array $orderedTaskIds): void
    {
        if ($tasks->isEmpty()) {
            throw new InvalidArgumentException('No tasks found for the selected project.');
        }

        $existingIds = $tasks->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->sort()
            ->values()
            ->all();

        $incomingIds = collect($orderedTaskIds)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->sort()
            ->values()
            ->all();

        if ($existingIds !== $incomingIds) {
            throw new InvalidArgumentException('Invalid reorder payload.');
        }
    }
}