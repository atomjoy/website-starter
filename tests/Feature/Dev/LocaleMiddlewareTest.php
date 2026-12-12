<?php

use App\Http\Middleware\LocaleMiddleware;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    Route::middleware(['web', LocaleMiddleware::class])
        ->get('/_test-locale', fn () => response()->json(['locale' => app()->getLocale()]));
});

it('sets default application locale when session and query are empty', function () {
    config(['app.locale' => 'pl']);

    $this->get('/_test-locale')
        ->assertOk()
        ->assertJson(['locale' => 'pl']);
});

it('sets locale from session when available', function () {
    config(['app.locale' => 'pl']);

    $this->withSession(['locale' => 'EN'])
        ->get('/_test-locale')
        ->assertOk()
        ->assertJson(['locale' => 'en']);
});

it('overrides session locale with query parameter', function () {
    config(['app.locale' => 'pl']);

    $this->withSession(['locale' => 'en'])
        ->get('/_test-locale?locale=DE')
        ->assertOk()
        ->assertJson(['locale' => 'de']);
});

it('changes locale via controller route and stores it in session', function () {
    $this->from('/dashboard')
        ->get('/change/locale/en')
        ->assertRedirect('/dashboard')
        ->assertSessionHas('locale', 'en');
});
