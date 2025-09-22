<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{

public function article()
    {
         $articles = [
        ['title' => 'Understanding Laravel Middleware', 'content' => 'Middleware provides a convenient mechanism for filtering HTTP requests entering your application.'],
        ['title' => 'Getting Started with Eloquent ORM', 'content' => 'Eloquent ORM is a simple and elegant way to interact with your database using Active Record implementation.'],
        ['title' => 'Building RESTful APIs with Laravel', 'content' => 'Laravel makes it easy to build robust and scalable RESTful APIs with its built-in tools and features.'],
    ];
        return view("articles", compact('articles'));
    }
}
