<?php

namespace App\Controllers;

use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Slajdy 27–30 – Validácia používateľského vstupu na strane klienta a servera.
 */
class ValidationController extends DemoController
{
    public function index(Request $request): Response
    {
        $data = null;
        $errors = [];

        if ($request->isPost()) {
            $data = [
                'meno' => (string)($request->post('meno') ?? ''),
                'email' => (string)($request->post('email') ?? ''),
                'vek' => (string)($request->post('vek') ?? ''),
                'web' => (string)($request->post('web') ?? ''),
            ];
            if ($this->isSafe($request)) {
                $errors = $this->validate($data);
            }
        }

        return $this->html([
            'mode' => $this->mode($request),
            'data' => $data,
            'errors' => $errors,
        ]);
    }

    /**
     * Validácia na serveri – jediná spoľahlivá forma ochrany.
     */
    private function validate(array $data): array
    {
        $errors = [];
        $meno = trim($data['meno']);
        if ($meno === '') {
            $errors['meno'] = 'Meno je povinné.';
        } elseif (mb_strlen($meno) > 50) {
            $errors['meno'] = 'Meno môže mať najviac 50 znakov.';
        }
        if (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Zadajte platný e-mail.';
        }
        if (filter_var($data['vek'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 120]]) === false) {
            $errors['vek'] = 'Vek musí byť celé číslo od 1 do 120.';
        }
        if ($data['web'] !== '') {
            $scheme = strtolower((string)parse_url($data['web'], PHP_URL_SCHEME));
            if (filter_var($data['web'], FILTER_VALIDATE_URL) === false || !in_array($scheme, ['http', 'https'], true)) {
                $errors['web'] = 'Zadajte platnú adresu začínajúcu http:// alebo https://.';
            }
        }
        return $errors;
    }
}
