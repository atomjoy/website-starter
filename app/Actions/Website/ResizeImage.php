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
class ResizeImage
{
    /**
     * Display image
     *
     * @param string $path
     * @return mixed Response or null
     */
    function handle($path, $width = 1024)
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
                    md5($path . "resize"),
                    now()->addMinutes(120),
                    function () use ($path, $width) {
                        $img = new ImageManager(new Driver())
                            ->read(Storage::get($path))
                            ->scaleDown(width: (int) $width)
                            ->toWebp();
                        return serialize($img);
                    }
                );
                return response(unserialize($content))
                    ->header('Content-Type', 'image/webp')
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
