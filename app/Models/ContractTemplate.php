<?php

namespace App\Models;

use App\Modules\Shared\Enums\ApplicationType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContractTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'market_id',
        'type',
    ];

    protected $casts = [
        'type' => ApplicationType::class,
    ];

    public function market(): BelongsTo
    {
        return $this->belongsTo(Market::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(ContractTemplateSection::class)->orderBy('position');
    }
}
