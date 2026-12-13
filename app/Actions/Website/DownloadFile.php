<?php

namespace App\Actions\Website;

use Illuminate\Support\Facades\Storage;

class DownloadFile
{
    /**
     * Download file
     *
     * @param string $path
     * @return mixed Response or null
     */
    function handle($path)
    {
        try {
            if (Storage::has($path)) {
                return Storage::download($path);
            } else {
                return response()->file(public_path('/default/user.webp'), [
                    'Content-Type' => 'image/webp',
                    'Cache-Control' => 'public, max-age=3600'
                ]);
            }
        } catch (\Throwable $e) {
            report($e);
            return null;
        }
    }
}
