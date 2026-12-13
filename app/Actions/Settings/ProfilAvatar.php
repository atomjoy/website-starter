<?php

namespace App\Actions\Settings;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProfilAvatar
{
    public int $height = 256;

    public function handle()
    {
        if (request()->hasFile('avatar')) {
            $path = 'avatars/' . Auth::id() . '.webp';
            $image = (new ImageManager(new Driver()))->read(request()->file('avatar'))
                ->scaleDown(width: (int) $this->height)->toWebp(100);

            Storage::put($path, (string) $image);
            Cache::store('file')->forget(md5($path));

            if (Storage::has($path)) {
                request()->user()->avatar = $path;
                request()->user()->save();
            }
        }
    }
}
