<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\Material;
use App\Policies\CoursePolicy;
use App\Policies\MaterialPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Course::class => CoursePolicy::class,
        Material::class => MaterialPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
