<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Field;
use App\Policies\FieldPolicy;
use App\Models\Harvest;
use App\Policies\HarvestPolicy;
use App\Models\Crop;
use App\Policies\CropPolicy;
use App\Models\CropNutrient;
use App\Policies\CropNutrientPolicy;
use App\Models\Nutrient;
use App\Policies\NutrientPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Field::class => FieldPolicy::class,
        Harvest::class => HarvestPolicy::class,
        Crop::class => CropPolicy::class,
        CropNutrient::class => CropNutrientPolicy::class,
        Nutrient::class => NutrientPolicy::class, 
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}