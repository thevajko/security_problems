<?php

namespace App\Controllers;

use App\Auth\DbAuthenticator;
use App\Models\User;
use Exception;
use Framework\DB\Connection;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use PDO;

/**
 * Slajdy 11–13 – SQL injection.
 */
class SqlController extends DemoController
{
    /**
     * Slajd 12 – výpis zákazníka podľa ID.
     */
    public function index(Request $request): Response
    {
        $id = $request->get('ID');
        $sql = null;
        $rows = null;
        $error = null;

        if ($id !== null && $id !== '') {
            $id = (string)$id;
            try {
                if (!$this->isSafe($request)) {
                    // ZRANITEĽNÉ: hodnota z URL sa vloží priamo do SQL dopytu
                    $sql = "SELECT * FROM zakaznici WHERE id=" . $id;
                    $rows = Connection::getInstance()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
                } else {
                    // BEZPEČNÉ: parametrizovaný dopyt (prepared statement)
                    $sql = "SELECT * FROM zakaznici WHERE id = ?";
                    $stmt = Connection::getInstance()->prepare($sql);
                    $stmt->execute([$id]);
                    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                }
            } catch (Exception $e) {
                // Zobrazenie chyby DB útočníkovi pomáha (error-based SQLi) – na produkcii chyby len logovať!
                $error = $e->getMessage();
            }
        }

        return $this->html([
            'mode' => $this->mode($request),
            'id' => $id,
            'sql' => $sql,
            'rows' => $rows,
            'error' => $error,
        ]);
    }

    /**
     * Slajd 13 – SQL injection pri prihlásení vo FW Vajíčko (chybné použitie getAll()).
     */
    public function login(Request $request): Response
    {
        $login = (string)($request->post('login') ?? '');
        $password = (string)($request->post('password') ?? '');
        $where = null;
        $message = null;
        $success = false;
        $legit = false;
        $foundUsers = null;

        if ($request->isPost()) {
            try {
                if (!$this->isSafe($request)) {
                    // ZRANITEĽNÉ: login sa vloží do podmienky WHERE spájaním reťazcov
                    $where = "login='{$login}'";
                    $users = User::getAll($where);
                } else {
                    // BEZPEČNÉ: hodnota sa odovzdá ako parameter
                    $where = 'login=?';
                    $users = User::getAll('login=?', [$login]);
                }
                $foundUsers = array_map(fn(User $u) => [
                    'id' => $u->getId(), 'login' => $u->getLogin(), 'password' => $u->getPassword(),
                ], $users);

                $user = $users[0] ?? null;
                if ($user !== null && password_verify($password, $user->getPassword())) {
                    DbAuthenticator::loginUser($this->app, $user);
                    $success = true;
                    // legitímne prihlásenie: zadaný login presne zodpovedá prihlásenému používateľovi
                    $legit = $login === $user->getLogin();
                    $message = "Prihlásenie úspešné – ste prihlásený ako „{$user->getLogin()}“ (id {$user->getId()}).";
                } else {
                    $message = 'Nesprávny login alebo heslo.';
                }
            } catch (Exception $e) {
                $message = 'Chyba: ' . $e->getMessage();
            }
        }

        return $this->html([
            'mode' => $this->mode($request),
            'login' => $login,
            'where' => $where,
            'message' => $message,
            'success' => $success,
            'legit' => $legit,
            'foundUsers' => $foundUsers,
        ]);
    }
}
