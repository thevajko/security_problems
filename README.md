# Bezpečnostné problémy webových aplikácií

Ukážky útokov k prednáške **VAII 10 – Bezpečnosť a AA** (1. časť – útoky na webové aplikácie, slajdy 9–30),
postavené na frameworku Vajíčko. Každá ukážka má **zraniteľnú** verziu, na ktorej sa dá útok vyskúšať,
a **bezpečnú** verziu s opraveným kódom. Zoznam všetkých ukážok je na úvodnej stránke <http://localhost/>.

> **Pozor:** aplikácia je zámerne zraniteľná (umožňuje spúšťať príkazy na serveri, čítať súbory, nahrať web shell).
> Spúšťajte ju len lokálne cez Docker (porty sú viazané na `127.0.0.1`), nikdy na verejnom serveri.

| # | Ukážka | Slajd | Kontrolér |
|---|--------|-------|-----------|
| 1 | OS command injection | 9 | `CommandController` |
| 2 | Directory traversal | 10 | `TraversalController` |
| 3 | SQL injection | 11–12 | `SqlController::index` |
| 4 | SQL injection vo FW Vajíčko (`User::getAll()`) | 13 | `SqlController::login` |
| 5 | XSS – DOM based | 15 | `XssController::dom` |
| 6 | XSS – reflected | 16 | `XssController::reflected` |
| 7 | XSS – stored (+ krádež cookies na „server útočníka“) | 17 | `XssController::stored`, `AttackerController` |
| 8 | Content Security Policy (bez CSP / Report-Only / vynútená s nonce) | 18 | `CspController` |
| 9 | Session hijacking, HttpOnly/SameSite, `phpinfo()`, session fixation | 19–20 | `SessionController` |
| 10 | Cross-site request forgery | 21 | `CsrfController`, `public/attacker/csrf.html` |
| 11 | Chybná kontrola prístupu (IDOR) | 22 | `IdorController` |
| 12 | Nebezpečné nahrávanie súborov | 23 | `UploadController` |
| 13 | Bezpečnostné HTTP hlavičky a clickjacking | 25 | `HeadersController`, `public/attacker/clickjacking.html` |
| 14 | Validácia vstupu (klient vs. server) | 27–30 | `ValidationController` |

Testovacie účty: `peter / peter`, `fero / fero`, `admin / admin`. Databáza sa vytvorí pri prvom štarte DB kontajnera
zo skriptu `docker/sql/init.sql`; do pôvodného stavu sa dá vrátiť tlačidlom **Obnoviť dáta** na úvodnej stránke.
Ak už DB kontajner existoval pred pridaním skriptu, spustite ho znova od nuly (`docker compose down` a `up`)
alebo použite tlačidlo Obnoviť dáta.

Ukážky CSRF a clickjacking potrebujú stránku útočníka na inej „site“: ak aplikáciu otvoríte cez `http://localhost/`,
odkazy v ukážkach otvoria stránku útočníka cez `http://127.0.0.1/` (a naopak).

# About

This framework was created to support the teaching of the subject Development of intranet and intranet applications 
(VAII) at the [Faculty of Management Science and Informatics](https://www.fri.uniza.sk/) of
[University of Žilina](https://www.uniza.sk/). Framework demonstrates how the MVC architecture works.

# Instructions and documentation 

The framework source code is fully commented. In case you need additional information to understand,
visit the [WIKI stránky](https://github.com/thevajko/vaiicko/wiki/00-%C3%9Avodn%C3%A9-inform%C3%A1cie) (only in Slovak).

# Docker configuration

The Framework has a basic configuration for running and debugging web applications in the `<root>/docker` directory. 
All necessary services are set in `docker-compose.yml` file. After starting them, it creates the following services:

- web server (Apache) with the __PHP 8.3__ 
- MariaDB database server with a created _database_ named according `MYSQL_DATABASE` environment variable
- Adminer application for MariaDB administration

## Other notes:

- __WWW document root__ is set to the `public` in the project directory.
- The website is available at [http://localhost/](http://localhost/).
- The server includes an extension for PHP code debugging [__Xdebug 3__](https://xdebug.org/), uses the  
  port __9003__ and works in "auto-start" mode.
- PHP contains the __PDO__ extension.
- The database server is available locally on the port __3306__. The default login details can be found in `.env` file.
- Adminer is available at [http://localhost:8080/](http://localhost:8080/)

