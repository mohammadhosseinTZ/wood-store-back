<?php

namespace App\Contracts\Interfaces;

interface ArticleRepository
{
    public function getAll();
    public function tops();
    public function store(array $data);
    public function update(\App\Models\Article $article, array $data);
    public function delete(\App\Models\Article $article);
    public function show(\App\Models\Article $article);

}
