<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class YouTubeService
{
	private string $baseUrl = 'https://www.googleapis.com/youtube/v3';
	private string $apiKey;

	public function __construct()
	{
		$this->apiKey = (string) config('services.youtube.key');
	}

	/**
	 * Returns the number of live viewers (int), or null if the stream is offline or an error has occurred.
	 *
	 * For $videoId select string after ?v= from youtube stream url
	 * Stream url https://www.youtube.com/watch?v=WYetg3AuLE4
	 */
	public function getConcurrentViewers(string $videoId, int $cacheSeconds = 60): ?int
	{
		return Cache::remember("yt_viewers_{$videoId}", $cacheSeconds, function () use ($videoId) {
			try {
				$response = Http::baseUrl($this->baseUrl)->timeout(5)->retry(2, 100)
					->get('videos', [
						'part'   => 'liveStreamingDetails',
						'fields' => 'items/liveStreamingDetails/concurrentViewers',
						'id'     => $videoId,
						'key'    => $this->apiKey,
					]);

				if ($response->failed()) {
					Log::warning('YouTube API error while retrieving viewers', [
						'video_id' => $videoId,
						'status'   => $response->status(),
						'body'     => $response->json(),
					]);

					return null;
				}

				$viewers = $response->json('items.0.liveStreamingDetails.concurrentViewers');

				return $viewers !== null ? (int) $viewers : null;
			} catch (Throwable $e) {
				Log::error('YouTube API connection exception', [
					'video_id' => $videoId,
					'message'  => $e->getMessage(),
				]);

				return null;
			}
		});
	}

	public function getConcurrentViewersFromUrl(string $url): ?int
	{
		$videoId = $this->extractVideoId($url);

		if (!$videoId) {
			return null;
		}

		try {
			$response = Http::baseUrl($this->baseUrl)->timeout(5)->retry(2, 100)
				->get('videos', [
					'part'   => 'liveStreamingDetails',
					'fields' => 'items/liveStreamingDetails/concurrentViewers',
					'id'     => $videoId,
					'key'    => $this->apiKey,
				]);

			if ($response->failed()) {
				Log::warning('YouTube API error while retrieving viewers', [
					'video_id' => $videoId,
					'status'   => $response->status(),
					'body'     => $response->json(),
				]);

				return null;
			}

			$viewers = $response->json('items.0.liveStreamingDetails.concurrentViewers');

			return $viewers !== null ? (int) $viewers : null;
		} catch (Throwable $e) {
			Log::error('YouTube API connection exception', [
				'video_id' => $videoId,
				'message'  => $e->getMessage(),
			]);

			return null;
		}
	}

	private function extractVideoId(string $url): ?string
	{
		// Domains: ://youtube.com, youtu.be/ID, ://youtube.com, ://youtube.com
		$pattern = '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?|live)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i';

		if (preg_match($pattern, $url, $matches)) {
			return $matches[1];
		}

		// If someone provided the clean 11-character ID right away
		return strlen(trim($url)) === 11 ? trim($url) : null;
	}
}
