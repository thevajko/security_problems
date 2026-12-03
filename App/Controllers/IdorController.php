<?php

namespace App\Controllers;

use App\Models\Post;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Slajd 60 – Chybná kontrola prístupu (IDOR – Insecure Direct Object Reference).
 */
class IdorController extends DemoController
{
    /**
     * Overí sa len to, či je používateľ prihlásený – nie to, či smie upraviť konkrétny záznam.
     */
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    public function index(Request $request): Response
    {
        return $this->html([
            'mode' => $this->mode($request),
            'posts' => Post::getAll(orderBy: 'id'),
            'userId' => $this->user->getIdentity()->getId(),
        ]);
    }

    public function edit(Request $request): Response
    {
        $mode = $this->mode($request);
        $post = Post::getOne((int)$request->value('id'));
        if ($post === null) {
            throw new HttpException(404, 'Príspevok neexistuje.');
        }

        if ($this->isSafe($request)) {
            // BEZPEČNÉ: pri každej akcii overiť na serveri, či záznam patrí prihlásenému používateľovi
            if ($post->getUserId() !== $this->user->getIdentity()->getId()) {
                throw new HttpException(403, 'Tento príspevok nie je váš.');
            }
        }

        if ($request->isPost()) {
            $post->setFromRequest($request, ['title', 'text']);
            $post->save();
            return $this->redirect($this->url('idor.index', ['mode' => $mode]));
        }

        return $this->html(['mode' => $mode, 'post' => $post]);
    }
}
