<?php

namespace App\Http\Controllers\Utils;

use App\Actions\Website\TrackViewsImage;
use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use App\Models\Subscriber;

class TrackingController extends Controller
{
    public function newsletterImage(Newsletter $newsletter, Subscriber $subscriber, TrackViewsImage $track)
    {
        return $track->handle($newsletter, $subscriber);
    }
}
