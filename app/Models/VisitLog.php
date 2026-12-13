<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitLog extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'ip_address',
        'country_code',
        'city',
        'url_path',
        'user_agent',
        'session_hash',
        'referrer_host',
        'visitor_uid',
        'os_name',
        'browser_name',
    ];
}
