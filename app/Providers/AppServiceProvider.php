<?php

namespace App\Providers;

use App\Contracts\Interfaces\ArticleRepository;
use App\Contracts\Interfaces\AttributeOptionsRepository;
use App\Contracts\Interfaces\AttributeRepository;
use App\Contracts\Interfaces\CategoryRepository;
use App\Contracts\Interfaces\HeroRepository;
use App\Contracts\Interfaces\PriceTypeRepository;
use App\Contracts\Interfaces\ProductAttributesRepository;
use App\Contracts\Interfaces\ProductImagesRepository;
use App\Contracts\Interfaces\ProductPricesRepository;
use App\Contracts\Interfaces\ProductRepository;
use App\Contracts\Interfaces\SiteInfoRepository;
use App\Repository\ArticleRepositoryImp;
use App\Repository\AttributeOptionsRepositoryImp;
use App\Repository\AttributeRepositoryImp;
use App\Repository\CategoryRepositoryImp;
use App\Repository\HeroRepositoryImp;
use App\Repository\PriceTypeRepositoryImp;
use App\Repository\ProductAttributesRepositoryImp;
use App\Repository\ProductImagesRepositoryImp;
use App\Repository\ProductPricesRepositoryImp;
use App\Repository\ProductRepositoryImp;
use App\Repository\SiteInfoRepositoryImp;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            CategoryRepository::class,
            CategoryRepositoryImp::class
        );
        $this->app->bind(
            AttributeRepository::class,
            AttributeRepositoryImp::class
        );
        $this->app->bind(
            AttributeOptionsRepository::class,
            AttributeOptionsRepositoryImp::class
        );
        $this->app->bind(
            ProductRepository::class,
            ProductRepositoryImp::class
        );
        $this->app->bind(
            HeroRepository::class,
            HeroRepositoryImp::class
        );
        $this->app->bind(
            PriceTypeRepository::class,
            PriceTypeRepositoryImp::class
        );
        $this->app->bind(
            ProductPricesRepository::class,
            ProductPricesRepositoryImp::class
        );
        $this->app->bind(
            ProductAttributesRepository::class,
            ProductAttributesRepositoryImp::class
        );
        $this->app->bind(
            ProductImagesRepository::class,
            ProductImagesRepositoryImp::class
        );
        $this->app->bind(
            SiteInfoRepository::class,
            SiteInfoRepositoryImp::class
        );
        $this->app->bind(
            ArticleRepository::class,
            ArticleRepositoryImp::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
