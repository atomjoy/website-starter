<?php

namespace App\Models;

use App\Enums\DealStatus;
use App\Traits\Filterable;
use App\Traits\Scopes\HasUserRestriction;
use App\Observers\DealObserver;
use App\Traits\Scopes\HasWithTrashed;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy([DealObserver::class])]
class Deal extends Model
{
    /** @use HasFactory<\Database\Factories\DealFactory> */
    use HasFactory, SoftDeletes;
    use Filterable, HasUserRestriction, HasWithTrashed;

    protected $guarded = [];

    protected $appends = ['weighted_value'];

    protected $casts = [
        'status' => DealStatus::class,
        'estimated_value' => 'decimal:2',
        'actual_value' => 'decimal:2',
        'closed_at' => 'datetime',
    ];

    public function trader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function backupTrader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'backup_user_id');
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(DealHistory::class)->latest();
    }

    /**
     * Automatyczne wyliczanie wartości ważonej (Weighted Value).
     * Wywoływane przez: $deal->weighted_value
     */
    protected function weightedValue(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->status === DealStatus::WON) {
                    return number_format((float) $this->actual_value, 2, '.', '');
                }

                if ($this->status === DealStatus::LOST) {
                    return 0.0;
                }

                $baseValue = ((float) $this->actual_value > 0)
                    ? (float) $this->actual_value
                    : (float) $this->estimated_value;

                return number_format($baseValue * ($this->probability / 100), 2, '.', '');
            }
        );
    }
}
