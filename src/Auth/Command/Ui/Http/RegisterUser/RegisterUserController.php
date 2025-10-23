<?php

declare(strict_types=1);

namespace App\Auth\Command\Ui\Http\RegisterUser;

use App\Auth\Command\Application\RegisterUser\RegisterUserCommand;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegisterUserController extends AbstractController
{
    public function __construct(
        private readonly MessageBusInterface $transactionalCommandBus,
    ) {
    }

    /**
     * @throws ExceptionInterface
     */
    #[Route('/users/', name: 'register_user', methods: ['POST'])]
    public function __invoke(#[MapRequestPayload] RegisterUserPayload $payload): Response
    {
        $this->transactionalCommandBus->dispatch(new RegisterUserCommand(
            $payload->email,
            $payload->password,
        ));

        return $this->json(
            [
                'status' => 'success',
                'data' => null,
                'error' => null,
            ],
            Response::HTTP_CREATED,
        );
    }
}
