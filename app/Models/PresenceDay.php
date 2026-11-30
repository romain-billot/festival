<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresenceDay extends Model
{
    protected $fillable = [
        'application_id',
        'date',
    ];

    protected $casts = [
        'date' => 'date:Y-m-d',
    ];

    public function spotApplication(): BelongsTo
    {
        return $this->belongsTo(SpotApplication::class, 'application_id', 'application_id');
    }
}
