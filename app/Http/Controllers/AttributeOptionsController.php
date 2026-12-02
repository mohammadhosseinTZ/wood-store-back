<?php

namespace App\Http\Controllers;

use App\Contracts\Interfaces\AttributeOptionsRepository;
use App\Http\Requests\AttributeOptionsRequest;
use App\Http\Requests\AttributeOptionsUpdateRequest;
use App\Models\Attribute;
use App\Models\AttributeOptions;

class AttributeOptionsController extends ApiController
{
    private $attributeOptionsRepository;

    public function __construct(AttributeOptionsRepository $attributeOptionsRepository)
    {
        $this->attributeOptionsRepository = $attributeOptionsRepository;
    }

    public function index(Attribute $attribute)
    {
        return $this->successResponse($this->attributeOptionsRepository->getAll($attribute), 200);
    }

    public function store(Attribute $attribute, AttributeOptionsRequest $attributeOptionsRequest)
    {
        $result = $this->attributeOptionsRepository->store($attribute, $attributeOptionsRequest->validated());
        return $this->successResponse($result, 201);
    }

    public function update(
        AttributeOptions $attributeOptions,
        AttributeOptionsUpdateRequest $attributeOptionsUpdateRequest
    ) {
        return $this->successResponse(
            $this->attributeOptionsRepository->update(
                $attributeOptions,
                $attributeOptionsUpdateRequest->validated()
            ),
            200
        );
    }

    public function destroy(AttributeOptions $attributeOptions)
    {
        $result = $this->attributeOptionsRepository->delete($attributeOptions);
        return $this->successResponse($result, 200);
    }
}
