<?php

use App\Providers\AppServiceProvider;
use App\Providers\CurrencyProvider;
use App\Providers\FortifyServiceProvider;
use App\Providers\LocaleProvider;
use App\Providers\SpatieProvider;
use App\Providers\StripeProvider;
use App\Providers\TrackingServiceProvider;

return [
    AppServiceProvider::class,
    FortifyServiceProvider::class,
    LocaleProvider::class,
    StripeProvider::class,
    SpatieProvider::class,
    CurrencyProvider::class,
    TrackingServiceProvider::class,
];
