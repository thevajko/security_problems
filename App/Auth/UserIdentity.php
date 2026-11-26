<?php

namespace App\Auth;

use Framework\Core\IIdentity;

/**
 * Identita prihláseného používateľa uložená v session (len id a login, nie celý model).
 */
class UserIdentity implements IIdentity
{
    public function __construct(private int $id, private string $login)
    {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->login;
    }
}
