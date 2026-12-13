<?php

namespace App\Http\Controllers;

use App\Contracts\Interfaces\ProductRepository;
use App\Http\Requests\ProductBySlugRequest;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Http\Resources\ProductResource;
use App\Http\Resources\CategoriesResource;
use App\Models\Category;
use App\Models\Product;
use App\Services\ImageService;
use Illuminate\Http\Request;

class ProductController extends ApiController
{
    private $productRepository;
    private $imageService;

    public function __construct(ProductRepository $productRepository, ImageService $imageService)
    {
        $this->productRepository = $productRepository;
        $this->imageService = $imageService;
    }
    public function index()
    {
        return  $this->successResponse($this->productRepository->getAll(), 200);
    }
    public function tops()
    {
        return  $this->successResponse(ProductResource::collection($this->productRepository->tops()), 200);
    }
    public function productsByCategoryId(Category $category)
    {
        $products = $this->productRepository->productsByCategoryId($category);

        return response()->json([
            'status' => 200,
            'message' => null,
            'data' => ProductResource::collection($products)
                ->response()
                ->getData(true),
        ]);
    }
    public function store(ProductRequest $productRequest)
    {

        $data = $productRequest->validated();

        if ($productRequest->hasFile('image')) {
            $data['image'] = $this->imageService->store(
                $productRequest->file('image'),
                'images/product'
            );
        }

        $product = $this->productRepository->store($data);

        return $this->successResponse($product, 201);
    }
    public function update(ProductUpdateRequest $productUpdateRequest, Product $product)
    {
        $data = $productUpdateRequest->validated();

        if ($productUpdateRequest->hasFile('image')) {

            $this->imageService->delete($product->image);

            $data['image'] = $this->imageService->store(
                $productUpdateRequest->file('image'),
                'images/product'
            );
        }

        return $this->successResponse(
            $this->productRepository->update($product, $data),
            200
        );
    }
    public function show(Product $product)
    {
        return $this->successResponse($this->productRepository->show($product), 200);
    }
    public function destroy(Product $product)
    {
        $result = $this->productRepository->delete($product);

        $this->imageService->delete($product->image);

        return  $this->successResponse($result, 200);
    }
    public function bySlug(ProductBySlugRequest $productBySlugRequest)
    {
        $result = $this->productRepository->bySlug($productBySlugRequest->validated()['slug']);

        return  $this->successResponse(new ProductResource($result), 200);
    }
}
