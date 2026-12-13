<?php

namespace App\Actions\Settings;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PicksumImage
{
	/**
	 * Pobiera losowe zdjęcie i przypisuje je do artykułu.
	 */
	static public function randomImage(string $dir = 'picsum')
	{
		try {
			$randomId = rand(1, 1050);
			$imageUrl = "https://picsum.photos/id/{$randomId}/800/450";
			$response = Http::timeout(10)->withoutVerifying()->get($imageUrl);
			if ($response->successful()) {
				$contentType = $response->header('Content-Type');
				$extension = $contentType === 'image/webp' ? 'webp' : 'jpg';
				$filename = $dir . '/' . Str::random(40) . '.' . $extension;
				Storage::put($filename, $response->body());
				return $filename;
			}
		} catch (\Exception $e) {
			report($e);
		}
		return null;
	}
}
