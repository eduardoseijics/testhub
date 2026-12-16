<?php

namespace App\Domain\Project\Repository;

use App\Domain\Project\ValueObject\ProjectId;
use App\Domain\Project\Entity\Project;
use App\Domain\Project\ValueObject\Slug;


interface ProjectRepositoryInterface
{
    /** @param callable(Project): void $change */
    public function update(ProjectId $id, callable $change): Project;

    public function save(Project $project): void;
    public function findById(ProjectId $id): ?Project;
    public function findBySlug(Slug $slug): ?Project;
    public function existsBySlug(Slug $slug): bool;
}
