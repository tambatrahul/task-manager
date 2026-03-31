<?php

namespace App\Services;

use App\Models\Project;
use App\Repositories\Interfaces\ProjectRepositoryInterface;
use Illuminate\Support\Collection;

class ProjectService
{
    public function __construct(
        private readonly ProjectRepositoryInterface $projectRepository
    ) {}

    /**
     * Get all projects ordered by name.
     *
     * @return Collection<int, Project>
     */
    public function getAllOrderedByName(): Collection
    {
        return $this->projectRepository->getAllOrderedByName();
    }

    /**
     * Create a new project.
     *
     * @param array{name: string} $data
     * @return Project
     */
    public function createProject(array $data): Project
    {
        return $this->projectRepository->create($data);
    }
}