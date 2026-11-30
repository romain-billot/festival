<?php

namespace App\Models;

use App\Modules\ApplicationManagement\Enums\WorkshopPaymentType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkshopApplication extends Model
{
    use HasFactory;

    public $incrementing = false;

    protected $primaryKey = 'application_id';

    protected $fillable = [
        'application_id',
        'candidate_description',
        'duration',
        'flexible_duration',
        'max_capacity',
        'cost',
        'participant_cost',
        'requirements',
        'payment_type',
        'animator_fee',
        'participant_price',
        'notes',
    ];

    protected $casts = [
        'flexible_duration' => 'boolean',
        'cost' => 'decimal:2',
        'participant_cost' => 'decimal:2',
        'animator_fee' => 'decimal:2',
        'participant_price' => 'decimal:2',
        'payment_type' => WorkshopPaymentType::class,
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(WorkshopSession::class, 'application_id', 'application_id');
    }
}
