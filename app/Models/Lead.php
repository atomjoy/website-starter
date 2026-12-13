<?php

namespace App\Models;

use App\Enums\LeadStatus;
use App\Observers\LeadObserver;
use App\Traits\Filterable;
use App\Traits\Scopes\HasUserRestriction;
use App\Traits\Scopes\HasWithTrashed;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy([LeadObserver::class])]
class Lead extends Model
{
    /** @use HasFactory<\Database\Factories\LeadFactory> */
    use HasFactory, SoftDeletes;
    use Filterable, HasUserRestriction, HasWithTrashed;

    protected $guarded = [];

    protected $casts = [
        'status' => LeadStatus::class,
        'cost' => 'decimal:2',
        'meta_data' => 'array',

        'qualification_level' => 'integer',
        'has_budget' => 'boolean',
        'has_authority' => 'boolean',
        'has_defined_need' => 'boolean',
        'has_timeline' => 'boolean',

        'contacted_at' => 'datetime',
        'delayed_at' => 'datetime',
        'lost_at' => 'datetime',
        'qualified_at' => 'datetime',
    ];

    // Handlowiec
    public function trader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function backupTrader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'backup_user_id');
    }

    public function deal(): HasOne
    {
        return $this->hasOne(Deal::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(LeadHistory::class)->latest();
    }
}
