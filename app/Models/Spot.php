<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Spot extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'capacity',
        'description',
        'description_en',
        'market_id',
    ];

    public function market(): BelongsTo
    {
        return $this->belongsTo(Market::class);
    }

    public function remainingCapacity(): int
    {
        $reservationsCount = $this->applications()->approved()->count() +
            $this->applications()->confirmed()->count();

        return $this->capacity - $reservationsCount;
    }

    public function applications(): HasManyThrough
    {
        return $this->hasManyThrough(Application::class, SpotApplication::class, 'spot_id', 'id', 'id', 'application_id');
    }

    public function spotApplications(): HasMany
    {
        return $this->hasMany(SpotApplication::class);
    }
}
