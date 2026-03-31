<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Repositories\Interfaces\ProjectRepositoryInterface;
use App\Services\ProjectService;
use Illuminate\Http\RedirectResponse;

class ProjectController extends BaseController
{
    public function __construct(
        private readonly ProjectService $projectService,
        private readonly ProjectRepositoryInterface $projectRepository
    ) {}

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $project = $this->projectService->createProject($request->validated());

        return $this->redirectSuccess(
            route: 'tasks.index',
            parameters: ['project_id' => $project->id],
            message: 'Project created successfully.'
        );
    }
}