<?php

namespace App\Models;

use App\Support\Normalize;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Seo extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'schema' => 'array',
            'breadcrumbs' => 'array',
        ];
    }

    protected function url(): Attribute
    {
        return Attribute::make(
            set: fn(string $value) => Normalize::url($value),
        );
    }

    public static function forRequest(Request $request): ?self
    {
        return once(function () use ($request) {
            $path = Normalize::url($request->path());

            return static::where('url', $path)->first();
        });
    }
}


/*
$seo = SeoMeta::forRequest($request);

return view('pages.contact', [
    'seo' => $seo->toArray() ?? [],
]);
*/