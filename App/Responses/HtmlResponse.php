<?php

namespace App\Responses;

use Framework\Http\Responses\Response;

/**
 * Odpoveď s už hotovým HTML (napr. výstup phpinfo()) alebo iným textom bez šablóny.
 */
class HtmlResponse extends Response
{
    public function __construct(private string $content, private string $contentType = 'text/html; charset=UTF-8')
    {
    }

    protected function generate(): void
    {
        header('Content-Type: ' . $this->contentType);
        echo $this->content;
    }
}
