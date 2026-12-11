<?php

namespace App\Http\Controllers;

use App\Contracts\Interfaces\ProductPricesRepository;
use App\Http\Requests\ProductPricesRequest;
use App\Models\ProductPrices;

class ProductPricesController extends ApiController
{
    private $productPricesRepository;

    public function __construct(ProductPricesRepository $productPricesRepository)
    {
        $this->productPricesRepository = $productPricesRepository;
    }
    public function index()
    {
        return $this->successResponse($this->productPricesRepository->getAll(), 200);
    }
    public function store(ProductPricesRequest $productPricesRequest)
    {
        return $this->successResponse($this->productPricesRepository->store($productPricesRequest->validated()), 200);
    }
    public function update(ProductPrices $productPrice, ProductPricesRequest $productPricesRequest)
    {
        return $this->successResponse(
            $this->productPricesRepository->update($productPrice, $productPricesRequest->validated()),
            200
        );
    }
    public function show(ProductPrices $productPrice)
    {
        return $this->successResponse($this->productPricesRepository->show($productPrice), 200);
    }
    public function destroy(ProductPrices $productPrice)
    {
        $result = $this->productPricesRepository->delete($productPrice);
        return $this->successResponse($result, 200);
    }
}
