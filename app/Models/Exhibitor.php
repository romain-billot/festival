<?php

namespace App\Models;

use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Laravel\Cashier\Billable;

class Exhibitor extends Model implements HasLocalePreference
{
    use Billable, HasFactory;

    protected $fillable = [
        'firstname',
        'lastname',
        'pronoun',
        'phone',
        'email',
        'address_id',
        'company',
        'social_media',
        'description',
        'other_category',
        'data_retention_consent',
        'notes',
        'locale',
    ];

    protected $casts = [
        'data_retention_consent' => 'boolean',
    ];

    protected array $anonymizable = [
        'firstname',
        'lastname',
        'pronoun',
        'phone',
        'address_id',
        'company',
        'social_media',
        'description',
        'other_category',
        'notes',
        'locale',
        'stripe_id',
        'pm_type',
        'pm_last_four',
        'trial_ends_at',
    ];

    public function getAnonymizableAttributes(): array
    {
        return $this->anonymizable;
    }

    public function preferredLocale(): string
    {
        return $this->locale;
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function exhibitorCategories(): BelongsToMany
    {
        return $this->belongsToMany(ExhibitorCategory::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ExhibitorImage::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * Case-insensitive email match (PostgreSQL compares strings case-sensitively).
     */
    #[Scope]
    protected function withEmail(Builder $query, string $email): void
    {
        $query->whereRaw('lower(email) = ?', [Str::lower(trim($email))]);
    }

    #[Scope]
    protected function filter($query, array $filters): void
    {
        if ($filters['search'] ?? false) {
            $searchTerm = $filters['search'];
            $query->where(function ($query) use ($searchTerm) {
                $query->whereRaw('unaccent(lower(firstname)) LIKE unaccent(lower(?))', ['%'.$searchTerm.'%'])
                    ->orWhereRaw('unaccent(lower(lastname)) LIKE unaccent(lower(?))', ['%'.$searchTerm.'%'])
                    ->orWhereRaw('unaccent(lower(company)) LIKE unaccent(lower(?))', ['%'.$searchTerm.'%'])
                    ->orWhereRaw('unaccent(lower(email)) LIKE unaccent(lower(?))', ['%'.$searchTerm.'%']);
            });
        }
    }
}
