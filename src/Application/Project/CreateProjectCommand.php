<?php

namespace App\Application\Project;

final readonly class CreateProjectCommand
{
  public function __construct(
    public string  $name,
    public string  $ownerUserId,
    public ?string $description = null,
  ) {}
}
