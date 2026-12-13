<?php

use App\Models\Lead;
use App\Models\UtmLog;
use App\Models\VisitLog;
use Illuminate\Support\Facades\Route;

Route::get('/stats', function () {
	return UtmLog::latest('id')->paginate(12);
});

Route::get('/visits', function () {
	return VisitLog::latest('id')->paginate(12);
});

Route::get('/leads', function () {
	return Lead::latest('id')->paginate(12);
});
