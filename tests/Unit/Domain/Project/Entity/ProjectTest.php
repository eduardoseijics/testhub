<?php

namespace App\Tests\Unit\Domain\Project\Entity;

use App\Domain\Project\Entity\Project;
use App\Domain\Project\ValueObject\ProjectId;
use App\Domain\Project\ValueObject\ProjectRole;
use App\Domain\Project\ValueObject\Slug;
use App\Domain\User\ValueObject\UserId;
use PHPUnit\Framework\TestCase;

final class ProjectTest extends TestCase
{
  public function test_create_adds_the_owner_as_an_admin_member(): void
  {
    $project = $this->makeProject();

    $this->assertCount(1, $project->members());
    $this->assertTrue($project->members()[0]->userId()->equals($project->ownerId()));
    $this->assertTrue($project->members()[0]->role()->isAdmin());
  }

  public function test_add_member_assigns_the_requested_role(): void
  {
    $project = $this->makeProject();
    $userId = UserId::from('00000000-0000-4000-8000-000000000002');

    $project->addMember($userId, ProjectRole::qa());

    $this->assertCount(2, $project->members());
    $this->assertTrue($project->members()[1]->userId()->equals($userId));
    $this->assertSame('qa', $project->members()[1]->role()->value());
  }

  public function test_add_member_rejects_a_duplicate_and_preserves_the_original_role(): void
  {
    $project = $this->makeProject();
    $userId = UserId::from('00000000-0000-4000-8000-000000000002');
    $project->addMember($userId, ProjectRole::qa());
    $members = $project->members();

    $this->expectException(\DomainException::class);
    $this->expectExceptionMessage('User is already a member of this project');

    try {
      $project->addMember($userId, ProjectRole::developer());
    } finally {
      $this->assertSame($members, $project->members());
      $this->assertSame('qa', $project->members()[1]->role()->value());
    }
  }

  public function test_add_member_rejects_an_archived_project_without_changing_its_members(): void
  {
    $project = $this->makeProject();
    $project->archive();
    $members = $project->members();

    $this->expectException(\DomainException::class);
    $this->expectExceptionMessage('Cannot modify an archived project');

    try {
      $project->addMember(UserId::from('00000000-0000-4000-8000-000000000002'), ProjectRole::qa());
    } finally {
      $this->assertSame($members, $project->members());
    }
  }

  private function makeProject(): Project
  {
    return Project::create(
      id: ProjectId::from('00000000-0000-4000-8000-000000000010'),
      name: 'Test project',
      slug: new Slug('test-project'),
      ownerId: UserId::from('00000000-0000-4000-8000-000000000001'),
    );
  }
}
