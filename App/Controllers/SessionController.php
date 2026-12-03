<?php

namespace App\Controllers;

use App\Responses\HtmlResponse;
use App\Support\SessionCookie;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Slajdy 57–58 – Session hijacking, session fixation a bezpečné cookies.
 */
class SessionController extends DemoController
{
    public const FIXED_SESSION_ID = 'utocnik123';

    public function index(Request $request): Response
    {
        return $this->html([
            'sessionName' => session_name(),
            'sessionId' => session_id(),
            'secureFlags' => SessionCookie::secureFlags(),
            'regenerate' => SessionCookie::regenerateOnLogin(),
            'phpinfoEnabled' => $this->phpinfoEnabled(),
            'idBeforeLogin' => $_SESSION['demo.session_id_before_login'] ?? null,
        ]);
    }

    /**
     * Zapne/vypne príznaky HttpOnly a SameSite=Lax pre session cookie.
     */
    public function flags(Request $request): Response
    {
        if ($request->isPost()) {
            $on = $request->post('on') === '1';
            SessionCookie::setDemoCookie(SessionCookie::FLAGS_COOKIE, $on ? '1' : '0');
            SessionCookie::apply($on);
        }
        return $this->redirect($this->url('session.index'));
    }

    /**
     * Zapne/vypne session_regenerate_id() po prihlásení (ochrana proti session fixation).
     */
    public function regenerate(Request $request): Response
    {
        if ($request->isPost()) {
            SessionCookie::setDemoCookie(SessionCookie::REGENERATE_COOKIE, $request->post('on') === '1' ? '1' : '0');
        }
        return $this->redirect($this->url('session.index'));
    }

    /**
     * Simulácia session fixation: útočník obeti podstrčí známe session ID (napr. cez XSS alebo odkaz).
     * PHP s nastavením session.use_strict_mode=0 (predvolené) takéto neznáme ID prijme.
     */
    public function fixate(Request $request): Response
    {
        if ($request->isPost()) {
            SessionCookie::apply(null, self::FIXED_SESSION_ID);
        }
        return $this->redirect($this->url('session.index'));
    }

    /**
     * Zabudnutý skript s phpinfo() – vypíše aj hlavičku Cookie, teda aj HttpOnly session cookie.
     */
    public function phpinfo(Request $request): Response
    {
        if (!$this->phpinfoEnabled()) {
            throw new HttpException(404);
        }
        ob_start();
        phpinfo();
        return new HtmlResponse(ob_get_clean());
    }

    public function phpinfoToggle(Request $request): Response
    {
        if ($request->isPost()) {
            SessionCookie::setDemoCookie('demo_phpinfo', $request->post('on') === '1' ? '1' : '0');
        }
        return $this->redirect($this->url('session.index'));
    }

    private function phpinfoEnabled(): bool
    {
        return ($_COOKIE['demo_phpinfo'] ?? '1') === '1';
    }
}
