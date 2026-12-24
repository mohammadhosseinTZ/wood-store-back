<?php

namespace App\Http\Controllers;

use App\Contracts\Interfaces\ArticleRepository;
use App\Http\Requests\ArticleRequest;
use App\Http\Requests\UploadImageArticleRequest;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use App\Services\ImageService;

class ArticleController extends ApiController
{
    private $articleRepository;
    private $imageService;

    public function __construct(ArticleRepository $articleRepository, ImageService $imageService)
    {
        $this->articleRepository = $articleRepository;
        $this->imageService = $imageService;
    }

    public function index()
    {
        $result = $this->successResponse($this->articleRepository->getAll(), 200);

        return $result;
    }
    public function tops()
    {
        $result = ArticleResource::collection($this->articleRepository->tops());
        return $this->successResponse($result, 200);
    }
    public function show(Article $article)
    {
        $result = $this->successResponse($this->articleRepository->show($article), 200);

        return $result;
    }
    public function update(Article $article, ArticleRequest $articleRequest)
    {

        $data = $articleRequest->validated();

        if ($articleRequest->hasFile('image')) {

            $this->imageService->delete($article->image);

            $data['image'] = $this->imageService->store(
                $articleRequest->file('image'),
                'images/article'
            );
        }

        return $this->successResponse(
            $this->articleRepository->update($article, $data),
            200
        );
    }
    public function delete(Article $article)
    {
        $result = $this->articleRepository->delete($article);

        if ($article->image) {
            $this->imageService->delete($article->image);
        }

        return  $this->successResponse($result, 200);
    }
    public function store(ArticleRequest $articleRequest)
    {

        $data = $articleRequest->validated();

        if ($articleRequest->hasFile('image')) {
            $data['image'] = $this->imageService->store(
                $articleRequest->file('image'),
                'images/article'
            );
        }

        $article = $this->articleRepository->store($data);

        return $this->successResponse($article, 201);
    }

    public function uploadImage(UploadImageArticleRequest $uploadImageArticleRequest)
    {

        $path = $this->imageService->store(
            $uploadImageArticleRequest->file('upload'),
            'images/article'
        );

        return response()->json([
            'uploaded' => true,
            'url' => asset('/' . $path),
        ]);
    }
}
