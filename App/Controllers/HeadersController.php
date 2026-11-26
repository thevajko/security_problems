<?php

namespace App\Controllers;

use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Slajd 25 – Bezpečnostné HTTP hlavičky a clickjacking.
 */
class HeadersController extends DemoController
{
    public function index(Request $request): Response
    {
        $this->sendHeaders($request);
        $host = $request->server('HTTP_HOST') ?? 'localhost';
        $hostname = parse_url('http://' . $host, PHP_URL_HOST);
        $port = parse_url('http://' . $host, PHP_URL_PORT);
        $attackerHost = ($hostname === '127.0.0.1' ? 'localhost' : '127.0.0.1') . ($port ? ':' . $port : '');

        return $this->html([
            'mode' => $this->mode($request),
            'attackerUrl' => 'http://' . $attackerHost . '/attacker/clickjacking.html?target='
                . rawurlencode('http://' . $host . '/'),
        ]);
    }

    /**
     * Cieľová stránka pre clickjacking – „nebezpečné“ tlačidlo, ktoré sa dá vložiť do iframe.
     */
    public function target(Request $request): Response
    {
        $this->sendHeaders($request);
        $deleted = false;
        if ($request->isPost()) {
            $_SESSION['headers.deleted'] = ($_SESSION['headers.deleted'] ?? 0) + 1;
            $deleted = true;
        }
        return $this->html([
            'mode' => $this->mode($request),
            'deleted' => $deleted,
            'count' => $_SESSION['headers.deleted'] ?? 0,
        ]);
    }

    private function sendHeaders(Request $request): void
    {
        if (!$this->isSafe($request)) {
            return;
        }
        header("Content-Security-Policy: frame-ancestors 'none'");
        header('X-Frame-Options: DENY');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        // HSTS má zmysel len cez HTTPS (prehliadač ju cez HTTP ignoruje)
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}
