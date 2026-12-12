<?php

namespace App\Providers;

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\ServiceProvider;
use Stripe\StripeClient;

class StripeProvider extends ServiceProvider
{
    public function register(): void
    {
        PreventRequestForgery::except(['stripe/webhook']);

        $this->app->singleton(StripeClient::class, function () {
            return new StripeClient((string) config('services.stripe.secret'));
        });
    }

    public function boot(): void
    {
        //
    }
}
