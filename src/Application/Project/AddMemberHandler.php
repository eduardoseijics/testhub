<?php

namespace App\Application\Project;

use App\Application\Project\AddMemberCommand;
use App\Domain\Project\ValueObject\ProjectId;
use App\Domain\User\ValueObject\UserId;
use App\Domain\Project\Repository\ProjectRepositoryInterface;
use App\Domain\Project\ValueObject\ProjectRole;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

final class AddMemberHandler
{
  public function __construct(
    private ProjectRepositoryInterface $projects,
    private EventDispatcherInterface   $dispatcher,
  ) {}

  public function __invoke(AddMemberCommand $command): void
  {
    $project = $this->projects->findById(ProjectId::from($command->projectId));

    if ($project === null) {
      throw new \DomainException("Project not found");
    }

    $project->addMember(
      userId: UserId::from($command->userId),
      role: ProjectRole::from($command->role),
    );

    $this->projects->save($project);

    foreach ($project->pullEvents() as $event) {
      $this->dispatcher->dispatch($event, $event->eventName());
    }
  }
}
