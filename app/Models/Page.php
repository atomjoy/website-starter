<?php

namespace App\Models;

use App\Traits\Filterable;
use App\Validate\Html;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class Page extends Model
{
    /** @use HasFactory<\Database\Factories\PageFactory> */
    use HasFactory, Filterable;

    protected $guarded = [];

    protected $casts = [
        'show_menu' => 'boolean',
        'show_footer' => 'boolean',
        'show_form' => 'boolean',
        'header' => 'boolean',
        'footer' => 'boolean',
    ];

    /**
     * Automatic operations upon changes to the model.
     */
    protected static function booted(): void
    {
        static::saved(function ($page) {
            static::clearPageCache($page);
        });

        static::deleted(function ($page) {
            static::clearPageCache($page);
        });
    }

    /**
     * Get page object from cache (for Seo).
     *
     * @param string $path Page slug from url
     * @return Page
     */
    public static function getCachedPage(string $path): Page
    {
        $slug = Str::slug($path);

        // Callback required
        $pageData = function () use ($slug) {
            $page = self::where('slug', $slug)->firstOrFail();
            $page->content = Html::format($page->content); // Required
            return $page->toArray(); // Required
        };

        // No cache for admin
        $page = auth()->check() ? $pageData() : Cache::remember(self::getPageCacheKey($slug), now()->addHour(), $pageData);

        // Required for (Page object)
        return (new self())->setRawAttributes($page, true);
    }

    /**
     * Page cache key
     *
     * @param string $slug
     * @return string
     */
    public static function getPageCacheKey(string $slug): string
    {
        return 'page_cache_' . Str::slug($slug);
    }

    /**
     * Share pages menu links in Inertia Middleware
     *
     * @param integer $perPage
     * @return array
     */
    static public function shareMenuLinks($perPage = 20): array
    {
        return [
            'menu' => [
                // 'header' => fn() => Cache::remember('page_menu_header', now()->addMinutes(5), function () use ($perPage) {
                //     return self::select('id', 'title', 'slug')->where('header', true)
                //         ->latest('id')->limit($perPage)->get()->toArray();
                // }),
                // 'footer' => fn() => Cache::remember('page_menu_footer', now()->addMinute(5), function () use ($perPage) {
                //     return self::select('id', 'title', 'slug')->where('footer', true)
                //         ->latest('id')->limit($perPage)->get()->toArray();
                // }),
                'header' => self::select('id', 'title', 'slug')->where('header', true)
                    ->latest('id')->limit($perPage)->get()->toArray(),
                'footer' => self::select('id', 'title', 'slug')->where('footer', true)
                    ->latest('id')->limit($perPage)->get()->toArray(),
            ],
        ];
    }

    /**
     * Cache clearing method.
     */
    public static function clearPageCache(Page $page)
    {
        // Pages
        Cache::forget(self::getPageCacheKey($page->slug));

        // Menu links
        Cache::forget('page_menu_header');
        Cache::forget('page_menu_footer');
    }
}
