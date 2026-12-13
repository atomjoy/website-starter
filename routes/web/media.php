<?php

use App\Actions\Website\DisplayImage;
use App\Actions\Website\DownloadFile;
use App\Actions\Website\ResizeImage;
use Illuminate\Support\Facades\Route;

Route::get('/image/{path}', function ($path, DisplayImage $di) {
    return $di->handle($path);
})->where('path', '.*');

Route::get('/resize/{path}', function ($path, ResizeImage $ri) {
    return $ri->handle($path, 768);
})->where('path', '.*');

Route::get('/download/{path}', function ($path, DownloadFile $df) {
    return $df->handle($path);
})->where('path', '.*');
