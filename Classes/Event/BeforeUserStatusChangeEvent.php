<?php

namespace Slub\DigasFeManagement\Event;

use Slub\DigasFeManagement\Controller\AdministrationController;
use Slub\DigasFeManagement\Domain\Model\User;

final class BeforeUserStatusChangeEvent
{
    public function __construct(
        private readonly User $user,
        private readonly AdministrationController $controller,
        private readonly bool $setActiveState
    ) {
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getController(): AdministrationController
    {
        return $this->controller;
    }

    public function isSetActiveState(): bool
    {
        return $this->setActiveState;
    }
}
