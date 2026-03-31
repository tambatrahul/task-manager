<?php

namespace App\Repositories\Interfaces;

use App\Models\Project;
use Illuminate\Support\Collection;

interface ProjectRepositoryInterface
{
    public function create(array $data): Project;

    public function getAllOrderedByName(): Collection;
}