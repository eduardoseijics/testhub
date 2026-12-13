<?php

namespace App\Infrastructure\Http\Controller\User;

use App\Application\User\GetUsers\GetUsersHandler;
use App\Application\User\GetUsers\GetUsersQuery;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class GetUsersController extends AbstractController
{
  public function __construct(
    private GetUsersHandler $handler,
  ) {}

  #[Route('/users', methods: ['GET'])]
  public function __invoke(): JsonResponse
  {
    return $this->json($this->handler->handle(new GetUsersQuery()));
  }
}
