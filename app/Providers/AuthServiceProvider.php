<?php

namespace App\Providers;

use App\Models\CourseMaterial;
use App\Policies\CourseMaterialPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        CourseMaterial::class => CourseMaterialPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
