<?php

namespace App\Http\Controllers;

use App\Contracts\Interfaces\PriceTypeRepository;
use App\Http\Requests\PriceTypeRequest;
use App\Models\PriceTypes;

class PriceTypeController extends ApiController
{
    private $priceTypeRepository;

    public function __construct(PriceTypeRepository $priceTypeRepository)
    {
        $this->priceTypeRepository = $priceTypeRepository;
    }
    public function index()
    {
        return $this->successResponse($this->priceTypeRepository->getAll(), 200);
    }
    public function list()
    {
        return $this->successResponse($this->priceTypeRepository->list(), 200);
    }
    public function store(PriceTypeRequest $priceTypeRequest)
    {
        return $this->successResponse($this->priceTypeRepository->store($priceTypeRequest->validated()), 200);
    }
    public function update(PriceTypes $priceType, PriceTypeRequest $priceTypeRequest)
    {
        return $this->successResponse(
            $this->priceTypeRepository->update($priceType, $priceTypeRequest->validated()),
            200
        );
    }
    public function show(PriceTypes $priceType)
    {
        return $this->successResponse($this->priceTypeRepository->show($priceType), 200);
    }
    public function destroy(PriceTypes $priceType)
    {
        $result = $this->priceTypeRepository->delete($priceType);
        return $this->successResponse($result, 200);
    }
}
