<?php

namespace App\Http\Controllers;

use App\Models\Articles\Article;
use App\Repositories\Articles\ArticlesRepository;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;

class ArticlesController extends Controller
{
    private ArticlesRepository $repository;

    public function __construct(ArticlesRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index(): Renderable
    {
        return view(
            'welcome',
            [
                'articles' => Article::all(),
            ]
        );
    }

    public function search(Request $request)
    {
        return view(
            'welcome',
            [
                'articles' => $this->repository->search((string)$request->query('q')),
            ]
        );
    }
}
