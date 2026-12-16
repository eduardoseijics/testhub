<?php

namespace App\Application\Project;

class AddMemberCommand
{
  public function __construct(
    public readonly string $executorId,
    public readonly string $targetUserId,
    public readonly string $projectId,
    public readonly string $role,
  ) {}
}
