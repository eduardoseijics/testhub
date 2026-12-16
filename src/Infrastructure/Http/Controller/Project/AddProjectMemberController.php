<?php

namespace App\Infrastructure\Http\Controller\Project;

use App\Application\Project\AddMemberCommand;
use App\Application\Project\AddMemberHandler;
use App\Domain\Project\Exception\ProjectMembershipAccessDenied;
use App\Infrastructure\Security\AuthenticatedUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Exception\JsonException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

final class AddProjectMemberController extends AbstractController
{
    public function __construct(private AddMemberHandler $addMember)
    {
    }

    #[Route('/api/v1/projects/{projectId}/members', name: 'app_application_project_infrastructure_http_project_addmember', methods: ['POST'])]
    public function __invoke(string $projectId, Request $request, #[CurrentUser] AuthenticatedUser $user): Response
    {
        try {
            $body = $request->toArray();

            if (!is_string($body['user_id'] ?? null) || !is_string($body['role'] ?? null)) {
                return $this->json(['error' => 'user_id and role must be strings'], Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            ($this->addMember)(new AddMemberCommand(
                executorId: $user->id()->value(),
                projectId: $projectId,
                targetUserId: $body['user_id'],
                role: $body['role'],
            ));
        } catch (JsonException) {
            return $this->json(['error' => 'Invalid JSON payload'], Response::HTTP_BAD_REQUEST);
        } catch (\OutOfBoundsException $exception) {
            return $this->json(['error' => $exception->getMessage()], Response::HTTP_NOT_FOUND);
        } catch (\InvalidArgumentException $exception) {
            return $this->json(['error' => $exception->getMessage()], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (ProjectMembershipAccessDenied $exception) {
            return $this->json(['error' => $exception->getMessage()], Response::HTTP_FORBIDDEN);
        } catch (\DomainException $exception) {
            return $this->json(['error' => $exception->getMessage()], Response::HTTP_CONFLICT);
        }

        return new Response(status: Response::HTTP_NO_CONTENT);
    }
}
