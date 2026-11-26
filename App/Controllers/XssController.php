<?php

namespace App\Controllers;

use App\Models\Comment;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Slajdy 14–17 – Cross site scripting (DOM based, reflected, stored).
 */
class XssController extends DemoController
{
    public function index(Request $request): Response
    {
        return $this->redirect($this->url('xss.reflected'));
    }

    /**
     * Slajd 15 – DOM based XSS: chyba je len v JavaScripte, server parameter vôbec nespracúva.
     */
    public function dom(Request $request): Response
    {
        return $this->html(['mode' => $this->mode($request)]);
    }

    /**
     * Slajd 16 – reflected XSS: server vráti parameter z URL bez escapovania.
     */
    public function reflected(Request $request): Response
    {
        return $this->html([
            'mode' => $this->mode($request),
            'meno' => $request->get('meno'),
        ]);
    }

    /**
     * Slajd 17 – stored XSS: komentár sa uloží do DB a vypíše sa každému návštevníkovi.
     */
    public function stored(Request $request): Response
    {
        $mode = $this->mode($request);
        if ($request->isPost()) {
            if ($request->hasValue('clear')) {
                foreach (Comment::getAll() as $comment) {
                    $comment->delete();
                }
            } else {
                // Ukladá sa presne to, čo používateľ zadal – escapuje sa až pri výpise (v šablóne)
                $comment = new Comment();
                $comment->setFromRequest($request);
                if (trim($comment->getAuthor()) !== '' && trim($comment->getText()) !== '') {
                    $comment->setCreatedAt(date('Y-m-d H:i:s'));
                    $comment->save();
                }
            }
            return $this->redirect($this->url('xss.stored', ['mode' => $mode]));
        }

        return $this->html([
            'mode' => $mode,
            'comments' => Comment::getAll(orderBy: 'id DESC'),
        ]);
    }
}
