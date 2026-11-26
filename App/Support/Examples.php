<?php

namespace App\Support;

/**
 * Zoznam ukážok z prednášky VAII 10 – Bezpečnosť webových aplikácií (1. časť, slajdy 9–30).
 * Používa ho úvodná stránka aj menu v hlavičke.
 */
class Examples
{
    public static function all(): array
    {
        return [
            [
                'c' => 'command', 'a' => 'index', 'slide' => '9', 'owasp' => 'A05 Injection',
                'title' => 'OS command injection',
                'desc' => 'Skript spúšťa na serveri príkaz ping s parametrom z URL. Za „;“ sa dá pripojiť ľubovoľný príkaz.',
            ],
            [
                'c' => 'traversal', 'a' => 'index', 'slide' => '10', 'owasp' => 'A01 Broken Access Control',
                'title' => 'Directory traversal',
                'desc' => 'Skript vypíše súbor podľa parametra. Pomocou ../ sa dá prečítať /etc/passwd alebo konfigurácia aplikácie.',
            ],
            [
                'c' => 'sql', 'a' => 'index', 'slide' => '11–12', 'owasp' => 'A05 Injection',
                'title' => 'SQL injection',
                'desc' => 'ID zákazníka sa vkladá priamo do SQL. Pomocou OR alebo UNION sa vypíšu všetci zákazníci aj heslá.',
            ],
            [
                'c' => 'sql', 'a' => 'login', 'slide' => '13', 'owasp' => 'A05 Injection',
                'title' => 'SQL injection vo FW Vajíčko',
                'desc' => 'Chybné použitie User::getAll() pri prihlásení – prihlásenie pod cudzím loginom s vlastným heslom.',
            ],
            [
                'c' => 'xss', 'a' => 'dom', 'slide' => '15', 'owasp' => 'A05 Injection',
                'title' => 'XSS – DOM based',
                'desc' => 'JavaScript vloží parameter z URL cez innerHTML. Útok cez &lt;img onerror&gt;.',
            ],
            [
                'c' => 'xss', 'a' => 'reflected', 'slide' => '16', 'owasp' => 'A05 Injection',
                'title' => 'XSS – reflected',
                'desc' => 'PHP vypíše parameter z URL bez escapovania (echo $_GET[\'meno\']).',
            ],
            [
                'c' => 'xss', 'a' => 'stored', 'slide' => '17', 'owasp' => 'A05 Injection',
                'title' => 'XSS – stored',
                'desc' => 'Komentár so skriptom sa uloží do DB a spustí sa každému návštevníkovi. Môže ukradnúť session cookie.',
            ],
            [
                'c' => 'csp', 'a' => 'index', 'slide' => '18', 'owasp' => 'A05 Injection',
                'title' => 'Content Security Policy',
                'desc' => 'Tá istá XSS chyba bez CSP, s CSP v režime Report-Only a s vynútenou CSP a nonce.',
            ],
            [
                'c' => 'session', 'a' => 'index', 'slide' => '19–20', 'owasp' => 'A07 Authentication Failures',
                'title' => 'Session hijacking a bezpečné cookies',
                'desc' => 'Krádež session ID cez document.cookie a phpinfo(), príznaky HttpOnly/SameSite, session fixation.',
            ],
            [
                'c' => 'csrf', 'a' => 'index', 'slide' => '21', 'owasp' => 'A01 Broken Access Control',
                'title' => 'Cross-site request forgery',
                'desc' => 'Stránka útočníka pošle v mene prihlásenej obete prevod peňazí. Ochrana: POST, CSRF token, SameSite.',
            ],
            [
                'c' => 'idor', 'a' => 'index', 'slide' => '22', 'owasp' => 'A01 Broken Access Control',
                'title' => 'Chybná kontrola prístupu (IDOR)',
                'desc' => 'Zmenou id v URL sa dá upraviť cudzí príspevok – overuje sa len prihlásenie, nie vlastník.',
            ],
            [
                'c' => 'upload', 'a' => 'index', 'slide' => '23', 'owasp' => 'A06 Insecure Design',
                'title' => 'Nebezpečné nahrávanie súborov',
                'desc' => 'Namiesto obrázka sa nahrá PHP skript (web shell) alebo SVG s JavaScriptom a spustí sa cez URL.',
            ],
            [
                'c' => 'headers', 'a' => 'index', 'slide' => '25', 'owasp' => 'A02 Security Misconfiguration',
                'title' => 'Bezpečnostné HTTP hlavičky a clickjacking',
                'desc' => 'Stránka sa vloží do neviditeľného iframe na stránke útočníka. Ochrana: frame-ancestors, X-Frame-Options.',
            ],
            [
                'c' => 'validation', 'a' => 'index', 'slide' => '27–30', 'owasp' => 'A06 Insecure Design',
                'title' => 'Validácia vstupu (klient vs. server)',
                'desc' => 'HTML5 validácia sa dá obísť. Spoľahlivá je len kontrola na serveri (filter_var()).',
            ],
        ];
    }
}
