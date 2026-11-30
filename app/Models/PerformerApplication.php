<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformerApplication extends Model
{
    use HasFactory;

    public $incrementing = false;

    protected $primaryKey = 'application_id';

    protected $fillable = [
        'application_id',
        'candidate_description',
        'duration',
        'flexible_duration',
        'cost',
        'requirements',
        'notes',
    ];

    protected $casts = [
        'cost' => 'decimal:2',
        'flexible_duration' => 'boolean',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
