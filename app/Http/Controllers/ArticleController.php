<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{

public function article()
    {
         $articles = [
        ['title' => 'title 1', 'content' => 'Middleware provides a convenient mechanism for filtering HTTP requests entering your application.'],
        ['title' => 'title 3', 'content' => 'Eloquent ORM is a simple and elegant way to interact with your database using Active Record implementation.'],
        ['title' => 'title 2', 'content' => 'Laravel makes it easy to build robust and scalable RESTful APIs with its built-in tools and features.'],
    ];
        return view("articles", compact('articles'));
    }
}
