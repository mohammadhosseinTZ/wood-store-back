<?php

namespace App\Repository;

use App\Contracts\Interfaces\ArticleRepository;
use App\Models\Article;

class ArticleRepositoryImp implements ArticleRepository
{
    public function getAll()
    {
        return Article::orderBy("id", "desc")->paginate(10);
    }
    public function tops()
    {
        return Article::orderBy("id", "desc")->where("status", 1)
            ->limit(10)->get();
    }

    public function store(array $data)
    {
        $result = Article::create($data);
        return $result;
    }
    public function update(Article $article, array $data)
    {
        $article->update($data);
        return $article;
    }
    public function show(Article $article)
    {
        return $article;
    }
    public function delete(Article $article)
    {
        $article->delete();
        return $article;
    }
}
