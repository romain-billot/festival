<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkshopSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'datetime',
    ];

    protected $casts = [
        'datetime' => 'datetime',
    ];

    public function workshopApplication(): BelongsTo
    {
        return $this->belongsTo(WorkshopApplication::class, 'application_id', 'application_id');
    }
}
