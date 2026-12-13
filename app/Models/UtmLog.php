<?php

namespace App\Models;

use App\Enums\UtmParams;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UtmLog extends Model
{
    protected $guarded = [];

    /**
     * Creates a UTM entry based on data from the session or cookies.
     */
    public static function createFromSession(array $additionalData = []): ?self
    {
        $utmData = [];
        $hasData = false;

        foreach (UtmParams::values() as $param) {
            $value = session($param) ?: request()->cookie($param);
            if ($value) {
                $utmData[$param] = $value;
                $hasData = true;
            }
        }

        if (!$hasData) {
            return null;
        }

        $attributes = array_merge($utmData, $additionalData);

        return self::create($attributes);
    }

    /**
     * For capturing UTM parameters directly at the time of user registration.
     */
    public static function createWithUser(User $user): ?self
    {
        $userId = $user instanceof Model ? $user->id : $user;

        return self::createFromSession(['user_id' => $userId]);
    }

    /**
     * For recording UTM parameters directly when creating an order.
     */
    public static function createWithOrder(Order $order): ?self
    {
        $orderId = $order instanceof Model ? $order->id : $order;

        return self::createFromSession(['order_id' => $orderId]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
