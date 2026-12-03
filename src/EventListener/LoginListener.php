<?php

namespace App\EventListener;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;
//mettre à jour la derniere connexion
#[AsEventListener(event: LoginSuccessEvent::class, method: 'onLoginSuccess')]
class LoginListener
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        $user = $event->getUser();

            $user->setLastLogAt(new \DateTimeImmutable());

            $this->entityManager->flush();
    }
}
