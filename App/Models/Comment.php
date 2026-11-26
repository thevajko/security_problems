<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Komentár v knihe návštev (ukážka stored XSS).
 */
class Comment extends Model
{
    protected static ?string $tableName = 'comments';
    protected static ?array $fillable = ['author', 'text'];

    protected ?int $id = null;
    protected string $author = '';
    protected string $text = '';
    protected ?string $created_at = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

    public function getText(): string
    {
        return $this->text;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->created_at = $createdAt;
    }

    public function getCreatedAt(): ?string
    {
        return $this->created_at;
    }
}
