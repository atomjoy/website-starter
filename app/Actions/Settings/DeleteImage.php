<?php

namespace App\Actions\Settings;

use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DeleteImage
{
    /**
     * Upload item image
     *
     * @param Model $item
     * @return void
     */
    function handle(Model $item, $input = 'image')
    {
        try {
            if ($item && !empty($input)) {
                $path = $item->{$input};
                $path = Str::after($path, '/image/'); // Clear '/image/' prefix
                if (!empty($path) && Storage::has($path)) {
                    Cache::store('file')->flush(md5($path));
                    Storage::delete($path);
                    $item->{$input} = null;
                    $item->save();
                }
            }
        } catch (\Throwable $e) {
            report($e);
            throw ValidationException::withMessages([
                $input => 'Image delete error.'
            ]);
        }
    }
}
