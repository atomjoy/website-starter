<?php

namespace App\Actions\Website;

use App\Models\Newsletter;
use App\Models\Subscriber;

/**
 * Newsletter tracking image
 *
 * Image Src Url: '/track/newsletter/{newsletter}/{subscriber}'
 */
class TrackViewsImage
{
    /**
     * Display image
     *
     * @return mixed Response or null
     */
    function handle(Newsletter $newsletter, Subscriber $subscriber)
    {

        try {
            // Track views (or create event here)
            $newsletter->views++;
            $newsletter->save();

            // Log database subscriber activity here if needed.

            // Tracking pixel
            $pixel = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');

            return response($pixel, 200)
                ->header('Content-Type', 'image/gif')
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        } catch (\Throwable $e) {
            return null;
        }
    }
}
