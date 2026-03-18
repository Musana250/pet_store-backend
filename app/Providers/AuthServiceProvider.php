<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Product;
use App\Observers\ProductObserver;
use App\Observers\ServiceObserver;
use App\Observers\PurchaseObserver;
use App\Observers\SaleObserver;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Service;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot()
    {
        Product::observe(ProductObserver::class);
        Purchase::observe(PurchaseObserver::class);
        Sale::observe(SaleObserver::class);
        Service::observe(ServiceObserver::class);
    }
}
