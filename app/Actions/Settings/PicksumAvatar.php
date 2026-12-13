<?php

namespace App\Actions\Settings;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PicksumAvatar
{
	/**
	 * Pobiera losowe zdjęcie avatara.
	 */
	static public function randomImage(string $dir = 'picsum/avatar')
	{
		try {
			$imageUrl = "https://i.pravatar.cc/256";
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
