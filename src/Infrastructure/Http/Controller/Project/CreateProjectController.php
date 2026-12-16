<?php

namespace App\Infrastructure\Http\Controller\Project;

use App\Application\Project\CreateProjectCommand;
use App\Application\Project\CreateProjectHandler;
use App\Infrastructure\Security\AuthenticatedUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

final class CreateProjectController extends AbstractController
{
    public function __construct(private CreateProjectHandler $createProject)
    {
    }

    #[Route('/api/v1/projects', name: 'app_application_project_infrastructure_http_project_create', methods: ['POST'])]
    public function __invoke(Request $request, #[CurrentUser] AuthenticatedUser $user): JsonResponse
    {
        $body = $request->toArray();

        $projectId = ($this->createProject)(new CreateProjectCommand(
            name: $body['name'],
            ownerUserId: $user->id()->value(),
            description: $body['description'] ?? null,
        ));

        return $this->json(['id' => $projectId], 201);
    }
}
