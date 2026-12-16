<?php

namespace App\Tests\Unit\Application\Project;

use App\Application\Project\AddMemberCommand;
use App\Application\Project\AddMemberHandler;
use App\Domain\Project\Entity\Project;
use App\Domain\Project\Exception\ProjectMembershipAccessDenied;
use App\Domain\Project\Repository\ProjectRepositoryInterface;
use App\Domain\Project\ValueObject\ProjectId;
use App\Domain\Project\ValueObject\ProjectRole;
use App\Domain\Project\ValueObject\Slug;
use App\Domain\User\Entity\User;
use App\Domain\User\Repository\UserRepositoryInterface;
use App\Domain\User\ValueObject\Email;
use App\Domain\User\ValueObject\UserId;
use App\Domain\User\ValueObject\UserName;
use App\Domain\User\ValueObject\UserProfile;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

final class AddMemberHandlerTest extends TestCase
{
  private const OWNER_ID = '00000000-0000-4000-8000-000000000001';
  private const EXECUTOR_ID = '00000000-0000-4000-8000-000000000002';
  private const TARGET_ID = '00000000-0000-4000-8000-000000000003';

  private Project $project;
  private ProjectRepositoryInterface&MockObject $projects;
  private UserRepositoryInterface&MockObject $users;
  private AddMemberHandler $handler;

  protected function setUp(): void
  {
    $this->project = Project::create(
      id: ProjectId::from('00000000-0000-4000-8000-000000000010'),
      name: 'Target project',
      slug: new Slug('target-project'),
      ownerId: UserId::from(self::OWNER_ID),
    );
    $this->project->pullEvents();

    $this->projects = $this->createMock(ProjectRepositoryInterface::class);
    $this->users = $this->createMock(UserRepositoryInterface::class);
    $this->handler = new AddMemberHandler(
      $this->projects,
      $this->users,
      $this->createStub(EventDispatcherInterface::class),
    );

    $this->projects->expects($this->once())
      ->method('update')
      ->with($this->project->id())
      ->willReturnCallback(function (ProjectId $id, callable $change): Project {
        // The repository saves only if the change completes successfully.
        $change($this->project);
        $this->projects->save($this->project);

        return $this->project;
      });
  }

  public function test_the_owner_can_add_a_member(): void
  {
    $this->expectSuccessfulAddition();

    ($this->handler)($this->makeCommand(self::OWNER_ID));

    $this->assertTrue($this->project->isMember(UserId::from(self::TARGET_ID)));
  }

  public function test_another_admin_of_the_target_project_can_add_a_member(): void
  {
    $this->project->addMember(UserId::from(self::EXECUTOR_ID), ProjectRole::admin());
    $this->expectSuccessfulAddition();

    ($this->handler)($this->makeCommand(self::EXECUTOR_ID));

    $this->assertTrue($this->project->isMember(UserId::from(self::TARGET_ID)));
  }

  public function test_a_non_admin_cannot_add_a_member(): void
  {
    $this->project->addMember(UserId::from(self::EXECUTOR_ID), ProjectRole::developer());
    $members = $this->project->members();
    $this->users->expects($this->never())->method('findById');
    $this->projects->expects($this->never())->method('save');

    $this->expectException(ProjectMembershipAccessDenied::class);

    try {
      ($this->handler)($this->makeCommand(self::EXECUTOR_ID));
    } finally {
      $this->assertSame($members, $this->project->members());
    }
  }

  public function test_an_admin_cannot_add_a_user_that_does_not_exist(): void
  {
    $members = $this->project->members();
    $this->users->expects($this->once())
      ->method('findById')
      ->with(UserId::from(self::TARGET_ID))
      ->willReturn(null);
    $this->projects->expects($this->never())->method('save');

    $this->expectException(\OutOfBoundsException::class);
    $this->expectExceptionMessage('User not found');

    try {
      ($this->handler)($this->makeCommand(self::OWNER_ID));
    } finally {
      $this->assertSame($members, $this->project->members());
    }
  }

  private function expectSuccessfulAddition(): void
  {
    $targetId = UserId::from(self::TARGET_ID);
    $this->users->expects($this->once())
      ->method('findById')
      ->with($targetId)
      ->willReturn(User::register(
        id: $targetId,
        name: new UserName('Target User'),
        email: new Email('target@example.test'),
        hashedPassword: 'hashed',
        profile: new UserProfile('qa'),
      ));
    $this->projects->expects($this->once())->method('save')->with($this->identicalTo($this->project));
  }

  private function makeCommand(string $executorId): AddMemberCommand
  {
    return new AddMemberCommand(
      executorId: $executorId,
      targetUserId: self::TARGET_ID,
      projectId: $this->project->id()->value(),
      role: 'qa',
    );
  }
}
