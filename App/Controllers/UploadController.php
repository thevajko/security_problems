<?php

namespace App\Controllers;

use App\Responses\HtmlResponse;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Slajd 61 – Nebezpečné nahrávanie súborov.
 */
class UploadController extends DemoController
{
    private const MAX_SIZE = 2 * 1024 * 1024;
    private const ALLOWED_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    /** Verejný adresár – súbory sú priamo dostupné cez URL /uploads/… */
    private function publicDir(): string
    {
        return dirname(__DIR__, 2) . '/public/uploads/';
    }

    /** Adresár mimo webrootu – súbory sa posielajú len cez akciu show() */
    private function privateDir(): string
    {
        return dirname(__DIR__, 2) . '/data/uploads/';
    }

    public function index(Request $request): Response
    {
        $mode = $this->mode($request);
        $message = null;
        $error = null;

        if ($request->isPost()) {
            $file = $request->file('subor');
            if ($file === null || !$file->isOk()) {
                $error = 'Súbor sa nepodarilo nahrať' . ($file?->getErrorMessage() ? ': ' . $file->getErrorMessage() : '.');
            } elseif (!$this->isSafe($request)) {
                // ZRANITEĽNÉ: žiadna kontrola, pôvodný názov, verejný adresár
                $target = $this->publicDir() . $file->getName();
                if ($file->store($target)) {
                    $message = 'Súbor bol uložený ako ' . \App\Configuration::UPLOAD_URL . $file->getName();
                } else {
                    $error = 'Uloženie zlyhalo – má web server právo zápisu do public/uploads/?';
                }
            } else {
                $error = $this->storeSafely($file, $message);
            }
        }

        return $this->html([
            'mode' => $mode,
            'message' => $message,
            'error' => $error,
            'publicFiles' => $this->listFiles($this->publicDir()),
            'privateFiles' => $this->listFiles($this->privateDir()),
        ]);
    }

    /**
     * BEZPEČNÉ uloženie: veľkosť, typ podľa obsahu, náhodný názov, adresár mimo webrootu.
     */
    private function storeSafely(\Framework\Http\UploadedFile $file, ?string &$message): ?string
    {
        if ($file->getSize() > self::MAX_SIZE) {
            return 'Súbor je väčší ako 2 MB.';
        }
        // Typ podľa obsahu súboru, nie podľa prípony ani MIME typu z prehliadača
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file->getFileTempPath());
        if (!isset(self::ALLOWED_TYPES[$mime]) || @getimagesize($file->getFileTempPath()) === false) {
            return "Nepovolený typ súboru ({$mime}). Povolené sú len obrázky JPG, PNG, GIF a WEBP.";
        }
        // Nový náhodný názov s príponou podľa skutočného typu
        $name = bin2hex(random_bytes(16)) . '.' . self::ALLOWED_TYPES[$mime];
        if (!$file->store($this->privateDir() . $name)) {
            return 'Uloženie zlyhalo – má web server právo zápisu do data/uploads/?';
        }
        $message = "Obrázok bol uložený mimo webrootu ako {$name}.";
        return null;
    }

    /**
     * Pošle obrázok z adresára mimo webrootu so správnym Content-Type a hlavičkou nosniff.
     */
    public function show(Request $request): Response
    {
        $name = basename((string)$request->get('file'));
        $path = $this->privateDir() . $name;
        if (!preg_match('/^[0-9a-f]{32}\.(jpg|png|gif|webp)$/', $name) || !is_file($path)) {
            throw new HttpException(404);
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path);
        header('X-Content-Type-Options: nosniff');
        header('Content-Disposition: inline; filename="' . $name . '"');
        return new HtmlResponse(file_get_contents($path), $mime);
    }

    public function clear(Request $request): Response
    {
        if ($request->isPost()) {
            foreach ([$this->publicDir(), $this->privateDir()] as $dir) {
                foreach ($this->listFiles($dir) as $f) {
                    @unlink($dir . $f);
                }
            }
        }
        return $this->redirect($this->url('upload.index', ['mode' => $this->mode($request)]));
    }

    private function listFiles(string $dir): array
    {
        $files = array_filter(scandir($dir) ?: [], fn($f) => $f[0] !== '.' && is_file($dir . $f));
        return array_values($files);
    }
}
