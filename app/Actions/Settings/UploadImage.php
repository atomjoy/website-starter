<?php

namespace App\Actions\Settings;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\ValidationException;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class UploadImage
{
    /**
     * Upload item image
     *
     * @param Model $item
     * @param string $dir Upload directory in storage.
     * @return void
     */
    function handle(Model $item, $dir = 'tmp', $input = 'image', $width = 1920)
    {
        try {
            if (
                $item &&
                !empty($dir) &&
                !empty($input) &&
                request()->hasFile($input) &&
                Schema::hasColumn($item->getTable(), $input)
            ) {
                $id = $item->id ?? uniqid();
                $path = $dir . '/' . $id . '.webp';

                $image = (new ImageManager(new Driver()))
                    ->read(request()->file($input))->scaleDown(width: (int) $width);
                $encoded = $image->toWebp(100);

                Storage::put($path, (string) $encoded); // Overwrite file
                Cache::store('file')->flush(md5($path)); // Clear local cache

                $item->$input = $path;
                $item->save();
            }
        } catch (\Throwable $e) {
            report($e);
            throw ValidationException::withMessages([
                $input => 'Image upload error.'
            ]);
        }
    }

    /**
     * Form validation
     *
     * @param string $input Image input name param.
     * @return void
     */
    function validateImage($input = 'image')
    {
        request()->validate([
            $input . '' => [
                'sometimes',
                'nullable',
                'image',
                File::types([
                    'webp',
                    'png',
                    'gif',
                    'jpeg',
                    'jpg'
                ])->max('20mb')
            ]
        ]);
    }
}
