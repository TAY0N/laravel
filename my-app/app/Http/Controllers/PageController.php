<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function welcome() {
        return view("welcome");
    }

    public function hello() {
        return "Привет из контроллера!";
    }

    public function show(string $id) {
        return '(Контроллер) Cтарница пользователя №' . $id;
    }

    public function about() {
        return 'Страница о нашем проекте';
    }

    public function post(int $id = 1) {
        return view('post', ['id' => $id]);
    }

    public function posts(string $post, string $comment) {
        return "Статья №{$post}, комментарий №{$comment}";
    }

    public function postsId(string $id) {
        return 'Просмотр статьи №' . $id;
    }
}
