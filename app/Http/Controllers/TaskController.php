<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReorderTaskRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Repositories\Interfaces\ProjectRepositoryInterface;
use App\Services\ProjectService;
use App\Services\TaskService;
use App\Support\JsonResponseHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;

class TaskController extends BaseController
{
    public function __construct(
        private readonly TaskService $taskService,
        private readonly ProjectService $projectService
    ) {}

    public function index(Request $request): View
    {
        $projects = $this->projectService->getAllOrderedByName();

        $selectedProjectId = $request->integer('project_id')
            ?: $projects->first()?->id;

        $tasks = $selectedProjectId
            ? $this->taskService->getTasksByProjectId($selectedProjectId)
            : collect();

        return view('tasks.index', [
            'projects' => $projects,
            'selectedProjectId' => $selectedProjectId,
            'tasks' => $tasks,
        ]);
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $task = $this->taskService->createTask($request->validated());

        return $this->redirectSuccess(
            route: 'tasks.index',
            parameters: ['project_id' => $task->project_id],
            message: 'Task created successfully.'
        );
    }

    public function edit(Task $task): View
    {
        return view('tasks.edit', [
            'task' => $task,
            'projects' => $this->projectService->getAllOrderedByName(),
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $validated = $request->validated();

        $this->taskService->updateTask($task, $validated);

        return $this->redirectSuccess(
            route: 'tasks.index',
            parameters: ['project_id' => (int) $validated['project_id']],
            message: 'Task updated successfully.'
        );
    }

    public function destroy(Task $task): RedirectResponse
    {
        $projectId = (int) $task->project_id;

        $this->taskService->deleteTask($task);

        return $this->redirectSuccess(
            route: 'tasks.index',
            parameters: ['project_id' => $projectId],
            message: 'Task deleted successfully.'
        );
    }

    public function reorder(ReorderTaskRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {
            $this->taskService->reorder(
                projectId: (int) $validated['project_id'],
                orderedTaskIds: $validated['tasks']
            );

            return JsonResponseHelper::success(
                message: 'Tasks reordered successfully.'
            );
        } catch (InvalidArgumentException $exception) {
            return JsonResponseHelper::error(
                message: $exception->getMessage(),
                status: Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }
    }
}