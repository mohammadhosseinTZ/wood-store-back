<?php

namespace App\Http\Controllers;

use App\Contracts\Interfaces\ProductImagesRepository;
use App\Http\Requests\ProductImageRequest;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ImageService;
use Illuminate\Http\Request;

class ProductImageController extends ApiController
{
    private $productImagesRepository;
    private $imageService;

    public function __construct(ProductImagesRepository $productImagesRepository, ImageService $imageService)
    {
        $this->productImagesRepository = $productImagesRepository;
        $this->imageService = $imageService;
    }

    public function store(ProductImageRequest $request, Product $product)
    {
        $images = [];
        $uploadedPaths = [];

        try {

            foreach ($request->file('images') as $image) {

                $path = $this->imageService->store(
                    $image,
                    'images/product'
                );

                $uploadedPaths[] = $path;

                $images[] = [
                    'image' => $path,
                ];
            }

            $result = $this->productImagesRepository->store(
                $product,
                $images
            );

            return $this->successResponse(
                $result,
                201,
                'تصاویر با موفقیت ذخیره شدند.'
            );
        } catch (\Throwable $e) {

            // حذف فایل‌هایی که در این درخواست آپلود شده‌اند
            foreach ($uploadedPaths as $path) {
                $this->imageService->delete($path);
            }

            throw $e;
        }
    }

    public function destroy(ProductImage $productImage)
    {
        $this->imageService->delete($productImage->image);

        $this->productImagesRepository->delete($productImage);

        return $this->successResponse(
            [],
            200,
            'تصویر با موفقیت حذف شد.'
        );
    }
}
