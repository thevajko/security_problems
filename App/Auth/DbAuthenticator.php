<?php

namespace App\Auth;

use App\Configuration;
use App\Models\User;
use App\Support\SessionCookie;
use Framework\Core\App;
use Framework\Core\IIdentity;
use Framework\Auth\SessionAuthenticator;

/**
 * Prihlásenie voči tabuľke users (bezpečná verzia – parametrizovaný dopyt a password_verify()).
 *
 * Kvôli ukážke session fixation (slajd 19) sa dá session_regenerate_id() po prihlásení vypnúť
 * na stránke „Session hijacking“ (cookie demo_regenerate=0).
 */
class DbAuthenticator extends SessionAuthenticator
{
    public function __construct(App $app)
    {
        parent::__construct($app);
    }

    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $user = User::getAll('login = ?', [$username])[0] ?? null;
        if ($user === null || !password_verify($password, $user->getPassword())) {
            return null;
        }
        self::startUserSession();
        return new UserIdentity($user->getId(), $user->getLogin());
    }

    /**
     * Prihlási používateľa priamo (používa ho aj ukážka SQL injection vo FW, kde sa overenie robí v kontroléri).
     */
    public static function loginUser(App $app, User $user): void
    {
        self::startUserSession();
        $app->getSession()->set(Configuration::IDENTITY_SESSION_KEY, new UserIdentity($user->getId(), $user->getLogin()));
    }

    /**
     * Pred prihlásením si zapamätá pôvodné session ID a (ak nie je vypnuté) vygeneruje nové – ochrana pred
     * session fixation.
     */
    private static function startUserSession(): void
    {
        $_SESSION['demo.session_id_before_login'] = session_id();
        if (SessionCookie::regenerateOnLogin()) {
            session_regenerate_id(true);
        }
    }
}
