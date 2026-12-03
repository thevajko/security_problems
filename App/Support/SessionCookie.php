<?php

namespace App\Support;

/**
 * Nastavenia session cookie pre ukážky session hijacking, session fixation a CSRF (slajdy 57–59).
 *
 * Režim je uložený v obyčajných (nie session) cookies, aby prežil aj zmenu session ID.
 */
class SessionCookie
{
    public const FLAGS_COOKIE = 'demo_cookie_flags';     // "1" = HttpOnly + SameSite=Lax
    public const REGENERATE_COOKIE = 'demo_regenerate';  // "0" = bez session_regenerate_id() po prihlásení

    public static function secureFlags(): bool
    {
        return ($_COOKIE[self::FLAGS_COOKIE] ?? '0') === '1';
    }

    public static function regenerateOnLogin(): bool
    {
        return ($_COOKIE[self::REGENERATE_COOKIE] ?? '1') !== '0';
    }

    /**
     * Nastaví parametre session cookie ešte pred session_start() (volá sa v public/index.php).
     */
    public static function configure(): void
    {
        session_set_cookie_params(self::options(self::secureFlags()));
    }

    /**
     * Znovu pošle session cookie s príznakmi podľa zvoleného režimu.
     */
    public static function apply(?bool $secureFlags = null, ?string $sessionId = null): void
    {
        $secureFlags ??= self::secureFlags();
        $options = self::options($secureFlags);
        unset($options['lifetime']);
        setcookie(session_name(), $sessionId ?? session_id(), ['expires' => 0] + $options);
    }

    private static function options(bool $secureFlags): array
    {
        $options = ['lifetime' => 0, 'path' => '/'];
        if ($secureFlags) {
            // Secure vynechávame, aplikácia beží lokálne cez HTTP (na produkcii: 'secure' => true)
            $options['httponly'] = true;
            $options['samesite'] = 'Lax';
        }
        return $options;
    }

    public static function setDemoCookie(string $name, string $value): void
    {
        setcookie($name, $value, ['expires' => time() + 86400 * 30, 'path' => '/', 'samesite' => 'Lax']);
        $_COOKIE[$name] = $value;
    }
}
