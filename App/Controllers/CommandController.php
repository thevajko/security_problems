<?php

namespace App\Controllers;

use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Slajd 47 – OS command injection.
 */
class CommandController extends DemoController
{
    public function index(Request $request): Response
    {
        $server = $request->get('server');
        $command = null;
        $output = null;
        $error = null;

        if ($server !== null && $server !== '') {
            $server = (string)$server;
            if (!$this->isSafe($request)) {
                // ZRANITEĽNÉ: vstup od používateľa ide priamo do príkazového riadku
                $command = 'ping -c 2 ' . $server;
                $output = shell_exec($command . ' 2>&1');
            } else {
                // BEZPEČNÉ: whitelist (IP adresa alebo názov hostiteľa) + escapeshellarg()
                if (filter_var($server, FILTER_VALIDATE_IP) === false
                    && filter_var($server, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) === false) {
                    $error = 'Neplatná IP adresa alebo názov servera.';
                } else {
                    $command = 'ping -c 2 ' . escapeshellarg($server);
                    $output = shell_exec($command . ' 2>&1');
                }
            }
        }

        return $this->html([
            'mode' => $this->mode($request),
            'server' => $server,
            'command' => $command,
            'output' => $output,
            'error' => $error,
        ]);
    }
}
