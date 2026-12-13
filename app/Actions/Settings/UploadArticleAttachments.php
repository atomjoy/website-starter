<?php

namespace App\Actions\Settings;

use App\Models\Article;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class UploadArticleAttachments
{
    /**
     * Upload item image
     *
     * @param Article $article
     * @return void
     */
    function handle(Article $article, $input = 'attachments')
    {
        try {
            if ($article && !empty($input) && request()->hasFile($input)) {
                foreach (request()->file($input) as $file) {
                    $path = Storage::putFile("articles/{$article->id}/attachments", $file);
                    $subFolder = str_starts_with($file->getClientMimeType(), 'image/') ? '/image/' : '/download/';
                    $article->attachments()->create([
                        'file_path' => $subFolder . $path,
                        'original_name' => $file->getClientOriginalName(),
                        'file_type' => $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                    ]);

                    Cache::store('file')->flush(md5($path));
                }
            }
        } catch (\Throwable $e) {
            report($e);
            throw ValidationException::withMessages([
                $input => 'Image upload error.'
            ]);
        }
    }
}
