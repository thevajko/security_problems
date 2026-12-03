<?php

namespace App\Controllers;

use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Slajd 48 – Directory traversal.
 */
class TraversalController extends DemoController
{
    private function filesDir(): string
    {
        return dirname(__DIR__, 2) . '/data/files/';
    }

    public function index(Request $request): Response
    {
        $subor = $request->get('subor');
        $content = null;
        $path = null;
        $error = null;

        if ($subor !== null && $subor !== '') {
            $subor = (string)$subor;
            if (!$this->isSafe($request)) {
                // ZRANITEĽNÉ: názov súboru od používateľa sa len pripojí k adresáru
                $path = $this->filesDir() . $subor;
                $fp = @fopen($path, 'r');
                if ($fp) {
                    $content = stream_get_contents($fp);
                    fclose($fp);
                } else {
                    $error = 'Súbor sa nepodarilo otvoriť.';
                }
            } else {
                // BEZPEČNÉ: basename() odstráni cestu, realpath() + kontrola, že súbor je v povolenom adresári
                $baseDir = realpath($this->filesDir());
                $path = realpath($baseDir . DIRECTORY_SEPARATOR . basename($subor));
                if ($path === false || !str_starts_with($path, $baseDir . DIRECTORY_SEPARATOR) || !is_file($path)) {
                    $error = 'Súbor neexistuje alebo k nemu nemáte prístup.';
                    $path = null;
                } else {
                    $content = file_get_contents($path);
                }
            }
        }

        $files = array_map('basename', glob($this->filesDir() . '*.txt'));
        return $this->html([
            'mode' => $this->mode($request),
            'subor' => $subor,
            'files' => $files,
            'path' => $path,
            'content' => $content,
            'error' => $error,
        ]);
    }
}
