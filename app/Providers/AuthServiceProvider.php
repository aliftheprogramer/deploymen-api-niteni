<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Field;
use App\Policies\FieldPolicy;
use App\Models\Harvest;
use App\Policies\HarvestPolicy;
use App\Models\Crop;
use App\Policies\CropPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Field::class => FieldPolicy::class,
        Harvest::class => HarvestPolicy::class,
        Crop::class => CropPolicy::class, 
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}