<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * @method static ?string company_name(mixed $default = null)
 * @method static ?string company_nip(mixed $default = null)
 * @method static ?string company_phone(mixed $default = null)
 * @method static ?string company_email(mixed $default = null)
 * @method static ?string company_logo(mixed $default = null)
 * @method static ?string company_banner(mixed $default = null)
 * @method static ?string company_country(mixed $default = null)
 * @method static ?string company_city(mixed $default = null)
 * @method static ?string company_street(mixed $default = null)
 * @method static ?string company_postal(mixed $default = null)
 * @method static ?string meta_title(mixed $default = null)
 * @method static ?string meta_description(mixed $default = null)
 * @method static ?string meta_keywords(mixed $default = null)
 * @method static ?string og_image(mixed $default = null)
 * @method static ?string google_analytics_id(mixed $default = null)
 */
class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    private const CACHE_KEY = 'global_settings';
    private const CACHE_TTL_SECONDS = 60;

    protected static function booted(): void
    {
        static::saved(fn() => static::clearCache());
        static::deleted(fn() => static::clearCache());
    }

    public static function allCached(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addSeconds(self::CACHE_TTL_SECONDS), function () {
            return static::query()->pluck('value', 'key')->toArray();
        });
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = static::allCached();

        return array_key_exists($key, $all) ? ($all[$key] ?? $default) : $default;
    }

    public static function set(string $key, mixed $value): self
    {
        return static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    public static function setMany(array $data, string $imageDirectory = 'settings'): void
    {
        static::withoutEvents(function () use ($data, $imageDirectory) {
            foreach ($data as $key => $value) {
                if ($value instanceof UploadedFile) {
                    static::setImage($key, $value, $imageDirectory);
                } else {
                    static::set($key, $value);
                }
            }
        });

        static::clearCache();
    }

    public static function setImage(string $key, UploadedFile $file, string $directory = 'settings'): string
    {
        $oldPath = static::get($key);
        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        $newPath = $file->store($directory, 'public');
        static::set($key, $newPath);

        return $newPath;
    }

    public static function removeImage(string $key): void
    {
        $oldPath = static::get($key);
        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        static::set($key, null);
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function __callStatic($method, $parameters)
    {
        // Jeśli wywoływana metoda to standardowa metoda Query Buildera Eloquent (np. where, orderBy, paginate),
        // przekazuje ją bezpośrednio do rodzica
        if (method_exists(\Illuminate\Database\Eloquent\Builder::class, $method)
            || method_exists(\Illuminate\Database\Query\Builder::class, $method)) {
            return parent::__callStatic($method, $parameters);
        }

        return static::get($method, $parameters[0] ?? null);
    }
}
