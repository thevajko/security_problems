<?php

namespace App\Controllers;

use App\Support\Examples;
use Framework\Core\BaseController;
use Framework\DB\Connection;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Úvodná stránka so zoznamom ukážok bezpečnostných problémov.
 */
class HomeController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    public function index(Request $request): Response
    {
        return $this->html([
            'examples' => Examples::all(),
            'reset' => $request->get('reset') === '1',
        ]);
    }

    /**
     * Obnoví databázu do pôvodného stavu (spustí docker/sql/init.sql) a zmaže nahraté súbory.
     */
    public function reset(Request $request): Response
    {
        if ($request->isPost()) {
            $sql = file_get_contents(dirname(__DIR__, 2) . '/docker/sql/init.sql');
            $sql = preg_replace('/^\s*--.*$/m', '', $sql);
            foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
                Connection::getInstance()->exec($statement);
            }
            foreach (['public/uploads/', 'data/uploads/'] as $dir) {
                foreach (glob(dirname(__DIR__, 2) . '/' . $dir . '*') ?: [] as $file) {
                    if (is_file($file)) {
                        @unlink($file);
                    }
                }
            }
            unset($_SESSION['csrf.balance'], $_SESSION['csrf.history'], $_SESSION['headers.deleted']);
        }
        return $this->redirect($this->url('home.index', ['reset' => 1]));
    }
}
