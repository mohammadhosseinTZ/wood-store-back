<?php

namespace App\Http\Controllers;

use App\Contracts\Interfaces\ProductAttributesRepository;
use App\Http\Requests\ProductAttributeRequest;
use App\Models\ProductAttributes;

class ProductAttributeController extends ApiController
{
    private $productAttributesRepository;

    public function __construct(ProductAttributesRepository $productAttributesRepository)
    {
        $this->productAttributesRepository = $productAttributesRepository;
    }
    public function index()
    {
        return $this->successResponse($this->productAttributesRepository->getAll(), 200);
    }
    public function list()
    {
        return $this->successResponse($this->productAttributesRepository->list(), 200);
    }

    public function store(ProductAttributeRequest $productAttributeRequest)
    {
        return $this->successResponse($this->productAttributesRepository->store($productAttributeRequest->validated()), 200);
    }
    public function update(ProductAttributes $productAttribute, ProductAttributeRequest $productAttributeRequest)
    {
        return $this->successResponse(
            $this->productAttributesRepository->update($productAttribute, $productAttributeRequest->validated()),
            200
        );
    }
    public function show(ProductAttributes $productAttribute)
    {
        return $this->successResponse($this->productAttributesRepository->show($productAttribute), 200);
    }
    public function destroy(ProductAttributes $productAttribute)
    {
        $result = $this->productAttributesRepository->delete($productAttribute);
        return $this->successResponse($result, 200);
    }
}
