<?php

namespace App\Models;

use App\Modules\Shared\Traits\Publishable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Market extends Model
{
    /** @use HasFactory<\Database\Factories\MarketFactory> */
    use HasFactory, Publishable;

    protected $fillable = [
        'name',
        'image',
        'description',
        'description_en',
        'start_date',
        'end_date',
        'market_category_id',
        'registration_deadline',
        'confirmation_deadline',
        'location_id',
        'location_price',
        'notes',
        'spots_information',
        'spots_information_en',
        'workshops_information',
        'workshops_information_en',
        'performers_information',
        'performers_information_en',
        'published_at',
    ];

    protected $casts = [
        'start_date' => 'datetime:Y-m-d H:i:s',
        'end_date' => 'datetime:Y-m-d H:i:s',
        'registration_deadline' => 'datetime:Y-m-d H:i:s',
        'confirmation_deadline' => 'datetime:Y-m-d H:i:s',
        'published_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function marketCategory(): BelongsTo
    {
        return $this->belongsTo(MarketCategory::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function spots(): HasMany
    {
        return $this->hasMany(Spot::class);
    }

    public function spotApplications(): HasManyThrough
    {
        return $this->hasManyThrough(
            SpotApplication::class,
            Application::class,
            'market_id',      // clé étrangère sur applications
            'application_id', // clé étrangère sur spot_applications
            'id',            // clé locale sur markets
            'id'             // clé locale sur applications
        );
    }

    public function workshopApplications(): HasManyThrough
    {
        return $this->hasManyThrough(
            WorkshopApplication::class,
            Application::class,
            'market_id',      // clé étrangère sur applications
            'application_id', // clé étrangère sur spot_applications
            'id',            // clé locale sur markets
            'id'             // clé locale sur applications
        );
    }

    public function performerApplications(): HasManyThrough
    {
        return $this->hasManyThrough(
            PerformerApplication::class,
            Application::class,
            'market_id',      // clé étrangère sur applications
            'application_id', // clé étrangère sur performer_applications
            'id',            // clé locale sur markets
            'id'             // clé locale sur applications
        );
    }

    public function contractTemplates(): HasMany
    {
        return $this->hasMany(ContractTemplate::class);
    }

    #[Scope]
    protected function filter($query, array $filters): void
    {
        if ($filters['search'] ?? false) {
            $searchTerm = $filters['search'];
            $query
                ->whereRaw('unaccent(lower(name)) LIKE unaccent(lower(?))', ['%' . $searchTerm . '%']);
        }
    }
}
