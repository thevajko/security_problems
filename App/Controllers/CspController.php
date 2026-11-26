<?php

namespace App\Controllers;

use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Slajd 18 – Content Security Policy ako druhá vrstva obrany proti XSS.
 *
 * Stránka obsahuje zámerne tú istú chybu ako reflected XSS (výpis bez escapovania). Mení sa len hlavička CSP.
 */
class CspController extends DemoController
{
    public function index(Request $request): Response
    {
        $mode = $request->get('mode');
        if (!in_array($mode, ['vuln', 'report', 'safe'], true)) {
            $mode = 'vuln';
        }

        // Nonce – náhodná hodnota, nová pri každej požiadavke
        $nonce = base64_encode(random_bytes(16));
        $policy = "default-src 'self'; "
            . "script-src 'self' 'nonce-{$nonce}' https://cdn.jsdelivr.net; "
            . "style-src 'self' https://cdn.jsdelivr.net; "
            . "img-src 'self' data:; "
            . "object-src 'none'; base-uri 'self'; frame-ancestors 'none'";

        $header = null;
        if ($mode === 'report') {
            $header = 'Content-Security-Policy-Report-Only';
        } elseif ($mode === 'safe') {
            $header = 'Content-Security-Policy';
        }
        if ($header !== null) {
            header("{$header}: {$policy}");
        }

        return $this->html([
            'mode' => $mode,
            'meno' => $request->get('meno'),
            'nonce' => $nonce,
            'header' => $header,
            'policy' => $policy,
        ]);
    }
}
