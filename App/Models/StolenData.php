<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Dáta, ktoré „ukradol“ XSS útok a poslal na server útočníka.
 */
class StolenData extends Model
{
    protected static ?string $tableName = 'stolen_data';
    protected static ?array $fillable = [];

    protected ?int $id = null;
    protected string $data = '';
    protected ?string $referer = null;
    protected ?string $user_agent = null;
    protected ?string $created_at = null;

    public static function record(string $data, ?string $referer, ?string $userAgent): void
    {
        $item = new self();
        $item->data = mb_substr($data, 0, 5000);
        $item->referer = $referer !== null ? mb_substr($referer, 0, 500) : null;
        $item->user_agent = $userAgent !== null ? mb_substr($userAgent, 0, 500) : null;
        $item->created_at = date('Y-m-d H:i:s');
        $item->save();
    }

    public function getData(): string
    {
        return $this->data;
    }

    public function getReferer(): ?string
    {
        return $this->referer;
    }

    public function getUserAgent(): ?string
    {
        return $this->user_agent;
    }

    public function getCreatedAt(): ?string
    {
        return $this->created_at;
    }
}
