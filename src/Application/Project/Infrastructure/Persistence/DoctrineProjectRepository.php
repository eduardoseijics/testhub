<?php

namespace App\Application\Project\Infrastructure\Persistence;

use App\Domain\Project\Entity\Project;
use App\Domain\Project\Entity\ProjectMember;
use App\Domain\Project\Repository\ProjectRepositoryInterface;
use App\Domain\Project\ValueObject\ProjectId;
use App\Domain\Project\ValueObject\ProjectRole;
use App\Domain\Project\ValueObject\ProjectStatus;
use App\Domain\Project\ValueObject\Slug;
use App\Domain\User\ValueObject\UserId;
use Doctrine\DBAL\Connection;

final class DoctrineProjectRepository implements ProjectRepositoryInterface
{
    public function __construct(private readonly Connection $connection)
    {
    }

    public function save(Project $project): void
    {
        $members = array_map(static fn (ProjectMember $member): array => [
            'user_id' => $member->userId()->value(),
            'role' => $member->role()->value(),
            'joined_at' => $member->joinedAt()->format(DATE_ATOM),
        ], $project->members());

        $this->connection->executeStatement(
            'INSERT INTO projects (id, name, slug, description, owner_id, status, members, created_at)
             VALUES (:id, :name, :slug, :description, :owner, :status, :members, :created)
             ON CONFLICT (id) DO UPDATE SET
                 name = EXCLUDED.name, slug = EXCLUDED.slug, description = EXCLUDED.description,
                 owner_id = EXCLUDED.owner_id, status = EXCLUDED.status, members = EXCLUDED.members',
            [
                'id' => $project->id()->value(),
                'name' => $project->name(),
                'slug' => $project->slug()->value(),
                'description' => $project->description(),
                'owner' => $project->ownerId()->value(),
                'status' => $project->status()->value(),
                'members' => json_encode($members, JSON_THROW_ON_ERROR),
                'created' => $project->createdAt()->format(DATE_ATOM),
            ],
        );
    }

    public function findById(ProjectId $id): ?Project
    {
        $row = $this->connection->fetchAssociative('SELECT * FROM projects WHERE id = ?', [$id->value()]);

        return $row === false ? null : $this->restore($row);
    }

    public function findBySlug(Slug $slug): ?Project
    {
        $row = $this->connection->fetchAssociative('SELECT * FROM projects WHERE slug = ?', [$slug->value()]);

        return $row === false ? null : $this->restore($row);
    }

    public function existsBySlug(Slug $slug): bool
    {
        return $this->connection->fetchOne('SELECT 1 FROM projects WHERE slug = ?', [$slug->value()]) !== false;
    }

    public function update(ProjectId $id, callable $change): Project
    {
        return $this->connection->transactional(function () use ($id, $change): Project {
            $row = $this->connection->fetchAssociative(
                'SELECT * FROM projects WHERE id = ? FOR UPDATE',
                [$id->value()],
            );

            if ($row === false) {
                throw new \OutOfBoundsException('Project not found');
            }

            $project = $this->restore($row);
            $change($project);
            $this->save($project);

            return $project;
        });
    }

    private function restore(array $row): Project
    {
        $members = array_map(static fn (array $member): ProjectMember => new ProjectMember(
            UserId::from($member['user_id']),
            ProjectRole::from($member['role']),
            new \DateTimeImmutable($member['joined_at']),
        ), json_decode($row['members'], true, flags: JSON_THROW_ON_ERROR));

        return Project::restore(
            ProjectId::from($row['id']),
            $row['name'],
            new Slug($row['slug']),
            $row['description'],
            UserId::from($row['owner_id']),
            ProjectStatus::from($row['status']),
            new \DateTimeImmutable($row['created_at']),
            $members,
        );
    }
}
