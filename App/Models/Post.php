<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Príspevok používateľa (ukážka IDOR).
 */
class Post extends Model
{
    protected static ?string $tableName = 'posts';
    protected static ?array $fillable = ['title', 'text'];

    protected ?int $id = null;
    protected int $user_id = 0;
    protected string $title = '';
    protected string $text = '';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getText(): string
    {
        return $this->text;
    }

    public function getAuthor(): ?User
    {
        return User::getOne($this->user_id);
    }
}
