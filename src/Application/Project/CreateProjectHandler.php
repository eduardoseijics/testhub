<?php

namespace App\Application\Project;

use App\Domain\Project\Entity\Project;
use App\Domain\Project\Repository\ProjectRepositoryInterface;
use App\Domain\Project\ValueObject\ProjectId;
use App\Domain\Project\ValueObject\Slug;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use App\Domain\User\ValueObject\UserId;
use App\Shared\Domain\UuidGeneratorInterface;

final class CreateProjectHandler
{
  public function __construct(
    private ProjectRepositoryInterface $projects,
    private EventDispatcherInterface   $dispatcher,
    private UuidGeneratorInterface $uuidGenerator,
  ) {}

  public function __invoke(CreateProjectCommand $command): string
  {
    $slug = Slug::fromName($command->name);

    if ($this->projects->existsBySlug($slug)) {
      throw new \DomainException("A project with this name already exists");
    }

    $project = Project::create(
      id: ProjectId::from($this->uuidGenerator->generate()),
      name: $command->name,
      slug: $slug,
      ownerId: UserId::from($command->ownerUserId),
      description: $command->description,
    );

    $this->projects->save($project);

    foreach ($project->pullEvents() as $event) {
      $this->dispatcher->dispatch($event, $event->eventName());
    }

    return $project->id()->value();
  }
}
