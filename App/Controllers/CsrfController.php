<?php

namespace App\Controllers;

use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Slajd 59 – Cross-site request forgery. Jednoduchá „banka“, zostatok účtu je uložený v session.
 */
class CsrfController extends DemoController
{
    private const START_BALANCE = 1000;

    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    public function index(Request $request): Response
    {
        // Zvolený režim si aplikácia pamätá na serveri – útočník ho nevie zmeniť parametrom v URL
        $_SESSION['csrf.mode'] = $this->mode($request);
        return $this->html([
            'mode' => $this->mode($request),
            'balance' => $_SESSION['csrf.balance'] ?? self::START_BALANCE,
            'history' => $_SESSION['csrf.history'] ?? [],
            'token' => $this->csrfToken(),
        ]);
    }

    /**
     * ZRANITEĽNÉ: prevod cez GET aj POST, bez CSRF tokenu – stačí, že prehliadač pošle session cookie.
     */
    public function transferVuln(Request $request): Response
    {
        // V bezpečnej verzii aplikácie zraniteľný endpoint neexistuje
        if (($_SESSION['csrf.mode'] ?? 'vuln') === 'safe') {
            throw new HttpException(404, 'V bezpečnej verzii aplikácie zraniteľný endpoint transferVuln neexistuje.');
        }
        $this->transfer($request, 'zraniteľný');
        return $this->redirect($this->url('csrf.index', ['mode' => 'vuln']));
    }

    /**
     * BEZPEČNÉ: len POST, overenie CSRF tokenu (a hlavičky Origin, ak ju prehliadač poslal).
     */
    public function transferSafe(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405, 'GET nesmie meniť stav – použite POST.');
        }
        $token = (string)($request->post('csrf_token') ?? '');
        if (!hash_equals($this->csrfToken(), $token)) {
            throw new HttpException(403, 'Neplatný CSRF token – požiadavka bola zamietnutá.');
        }
        $origin = $request->server('HTTP_ORIGIN');
        if ($origin !== null && parse_url($origin, PHP_URL_HOST) !== parse_url('http://' . $request->server('HTTP_HOST'), PHP_URL_HOST)) {
            throw new HttpException(403, 'Požiadavka prišla z cudzej stránky (Origin: ' . $origin . ').');
        }
        $this->transfer($request, 'bezpečný');
        return $this->redirect($this->url('csrf.index', ['mode' => 'safe']));
    }

    public function reset(Request $request): Response
    {
        if ($request->isPost()) {
            unset($_SESSION['csrf.balance'], $_SESSION['csrf.history']);
        }
        return $this->redirect($this->url('csrf.index', ['mode' => $this->mode($request)]));
    }

    private function transfer(Request $request, string $endpoint): void
    {
        $to = trim((string)($request->value('to') ?? ''));
        $amount = (int)($request->value('amount') ?? 0);
        if ($to === '' || $amount <= 0) {
            return;
        }
        $_SESSION['csrf.balance'] = ($_SESSION['csrf.balance'] ?? self::START_BALANCE) - $amount;
        $_SESSION['csrf.history'][] = [
            'time' => date('H:i:s'),
            'to' => mb_substr($to, 0, 50),
            'amount' => $amount,
            'method' => $request->server('REQUEST_METHOD'),
            'endpoint' => $endpoint,
            'referer' => $request->server('HTTP_REFERER'),
        ];
    }

    /**
     * Náhodný CSRF token uložený v session (jeden pre celú session; prísnejšie – pre každý formulár).
     */
    private function csrfToken(): string
    {
        if (empty($_SESSION['csrf.token'])) {
            $_SESSION['csrf.token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf.token'];
    }
}
