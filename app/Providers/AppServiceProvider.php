<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        // Define your model policies here
    ];

    public function boot()
    {
        $this->registerPolicies();

        // Define any additional gates or authorization logic here
    }
}