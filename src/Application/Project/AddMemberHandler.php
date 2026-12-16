<?php

namespace App\Application\Project;

use App\Domain\Project\Entity\Project;
use App\Domain\Project\Exception\ProjectMembershipAccessDenied;
use App\Domain\Project\ValueObject\ProjectId;
use App\Domain\User\Repository\UserRepositoryInterface;
use App\Domain\User\ValueObject\UserId;
use App\Domain\Project\Repository\ProjectRepositoryInterface;
use App\Domain\Project\ValueObject\ProjectRole;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

final class AddMemberHandler
{
  public function __construct(
    private ProjectRepositoryInterface $projects,
    private UserRepositoryInterface $users,
    private EventDispatcherInterface   $dispatcher,
  ) {}

  public function __invoke(AddMemberCommand $command): void
  {
    $executorId = UserId::from($command->executorId);
    $project = $this->projects->update(
      ProjectId::from($command->projectId),
      function (Project $project) use ($command, $executorId): void {
        if (!$project->isAdmin($executorId)) {
          throw new ProjectMembershipAccessDenied('Only project admins can add members');
        }

        $targetId = UserId::from($command->targetUserId);
        $target = $this->users->findById($targetId);

        if ($target === null) {
          throw new \OutOfBoundsException('User not found');
        }

        $project->addMember($target->id(), ProjectRole::from($command->role));
      },
    );

    foreach ($project->pullEvents() as $event) {
      $this->dispatcher->dispatch($event, $event->eventName());
    }
  }
}
