<?php

namespace App\Repositories\Eloquent;

use App\Models\Project;
use App\Repositories\Interfaces\ProjectRepositoryInterface;
use Illuminate\Support\Collection;

class ProjectRepository implements ProjectRepositoryInterface
{
    public function create(array $data): Project
    {
        return Project::query()->create($data);
    }

    public function getAllOrderedByName(): Collection
    {
        return Project::query()
            ->orderBy('name')
            ->get();
    }
}