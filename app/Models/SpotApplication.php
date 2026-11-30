<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpotApplication extends Model
{
    use HasFactory;

    public $incrementing = false;

    protected $primaryKey = 'application_id';

    protected $fillable = [
        'application_id',
        'spot_id',
        'spot_sharing',
        'information_sharing',
        'need_larger_space',
        'need_larger_space_details',
        'location_preference',
        'requirements',
        'stand_id',
        'notes',
    ];

    protected $casts = [
        'spot_sharing' => 'boolean',
        'need_larger_space' => 'boolean',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function spot(): BelongsTo
    {
        return $this->belongsTo(Spot::class);
    }

    public function presenceDays(): HasMany
    {
        return $this->hasMany(PresenceDay::class, 'application_id', 'application_id');
    }
}
