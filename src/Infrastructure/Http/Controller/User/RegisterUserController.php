<?php

namespace App\Infrastructure\Http\Controller\User;

use App\Application\User\RegisterUser\RegisterUserCommand;
use App\Application\User\RegisterUser\RegisterUserHandler;
use App\Domain\User\Exception\InvalidUserProfileException;
use DomainException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RegisterUserController extends AbstractController
{
  public function __construct(
    private RegisterUserHandler $handler,
  ) {}

  #[Route('/users', methods: ['POST'])]
  public function __invoke(Request $request): JsonResponse
  { 
    try {
      $body = $request->toArray() + [
        'name' => '',
        'email' => '',
        'password' => '',
        'profile' => '',
      ];

      foreach (['name', 'email', 'password', 'profile'] as $field) {
        if (!is_string($body[$field])) {
          throw new \InvalidArgumentException(ucfirst($field).' must be a string');
        }
      }

      $userId = $this->handler->handle(new RegisterUserCommand(
        name: $body['name'],
        email: $body['email'],
        password: $body['password'],
        profile: $body['profile'],
      ));

      return $this->json(['id' => $userId], Response::HTTP_CREATED);
    } catch (\Symfony\Component\HttpFoundation\Exception\JsonException $e) {
      return $this->json(['error' => 'Invalid JSON payload'], Response::HTTP_BAD_REQUEST);
    } catch (InvalidUserProfileException $e) {
      return $this->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
    } catch (DomainException $e) {
      return $this->json(['error' => $e->getMessage()], Response::HTTP_CONFLICT);
    } catch (\InvalidArgumentException $e) {
      return $this->json(['error' => $e->getMessage()], Response::HTTP_UNPROCESSABLE_ENTITY);
    }
  }
}
