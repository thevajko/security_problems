<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Používateľ aplikácie (tabuľka users).
 */
class User extends Model
{
    protected static ?string $tableName = 'users';
    protected static ?array $fillable = [];

    protected ?int $id = null;
    protected string $login = '';
    protected string $password = '';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLogin(): string
    {
        return $this->login;
    }

    public function getPassword(): string
    {
        return $this->password;
    }
}
