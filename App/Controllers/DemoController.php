<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;

/**
 * Spoločný predok kontrolérov s ukážkami. Každá ukážka má zraniteľnú (mode=vuln, predvolená)
 * a bezpečnú verziu (mode=safe).
 *
 * POZOR: zraniteľné verzie sú zámerne napísané zle – nikdy ich nekopírujte do skutočnej aplikácie!
 */
abstract class DemoController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    protected function isSafe(Request $request): bool
    {
        return $request->value('mode') === 'safe';
    }

    protected function mode(Request $request): string
    {
        return $this->isSafe($request) ? 'safe' : 'vuln';
    }
}
