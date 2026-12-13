<?php

namespace App\Actions\Website;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

// Display image from html
// <img src="image/media/avatars/donkey.webp">
// Image path media/avatars/donkey.webp
// File in private/media/avatars/donkey.webp directory
// For storage disk default settings (FILESYSTEM_DISK=local).
// In php.ini change session.cache_limiter = nocache to empty string session.cache_limiter = ''.
class DisplayImage
{
    /**
     * Display image
     *
     * @param string $path
     * @return mixed Response or null
     */
    function handle($path)
    {
        try {
            $arr = explode('.', $path);
            $ext = end($arr);
            if (!in_array($ext, ['webp', 'png', 'gif', 'jpeg', 'jpg'])) {
                return null;
            }
            // Cache and get image
            if (Storage::has($path)) {
                $content = Cache::store('file')->remember(
                    md5($path),
                    now()->addMinutes(120),
                    function () use ($path) {
                        return Storage::get($path);
                    }
                );
                $mime = 'image/jpeg';
                switch ($ext) {
                    case 'webp':
                        $mime = 'image/webp';
                        break;
                    case 'png':
                        $mime = 'image/png';
                        break;
                    case 'gif':
                        $mime = 'image/gif';
                        break;
                }
                return response($content)
                    ->header('Content-Type', $mime)
                    ->header('Cache-Control', 'public, max-age=7200');
            } else {
                return null;
                // return response()->file(public_path('/default/user.webp'), [
                //     'Content-Type' => 'image/webp',
                //     'Cache-Control' => 'public, max-age=7200'
                // ]);
            }
        } catch (\Throwable $e) {
            report($e);
            return null;
        }
    }
}
