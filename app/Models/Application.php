<?php

namespace App\Models;

use App\Modules\ApplicationManagement\Enums\ApplicationStatus;
use App\Modules\Shared\Enums\ApplicationType;
use App\Modules\Shared\Traits\Seenable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use function in_array;

class Application extends Model
{
    use HasFactory, Seenable;

    public const string SEEN_AT = 'seen_by_admin_at';

    protected $casts = [
        'status' => ApplicationStatus::class,
        'type' => ApplicationType::class,
        'seen_by_admin_at' => 'datetime',
    ];

    protected $fillable = [
        'market_id',
        'exhibitor_id',
        'status',
        'type',
        'seen_by_admin_at',
    ];

    public function exhibitor(): BelongsTo
    {
        return $this->belongsTo(Exhibitor::class);
    }

    public function market(): BelongsTo
    {
        return $this->belongsTo(Market::class);
    }

    public function spotApplication(): HasOne
    {
        return $this->hasOne(SpotApplication::class);
    }

    public function workshopApplication(): HasOne
    {
        return $this->hasOne(WorkshopApplication::class);
    }

    public function performerApplication(): HasOne
    {
        return $this->hasOne(PerformerApplication::class);
    }

    public function contract(): MorphOne
    {
        return $this->morphOne(Contract::class, 'contractable');
    }

    public function invoice(): MorphOne
    {
        return $this->morphOne(Invoice::class, 'invoiceable');
    }

    public function isApproved(): bool
    {
        return $this->status === ApplicationStatus::Approved;
    }

    public function canBeApproved(): bool
    {
        if (in_array($this->type, [ApplicationType::Workshop, ApplicationType::Performer])) {
            return false;
        }

        return in_array($this->status, [ApplicationStatus::New, ApplicationStatus::Waitlisted]);
    }

    public function canBeConfirmed(): bool
    {
        return match ($this->type) {
            ApplicationType::Spot => $this->status === ApplicationStatus::Approved,
            ApplicationType::Workshop, ApplicationType::Performer => $this->status === ApplicationStatus::New,
            default => false,
        };
    }

    public function canBeRejected(): bool
    {
        return match ($this->type) {
            ApplicationType::Spot => in_array($this->status, [ApplicationStatus::New, ApplicationStatus::Waitlisted]),
            ApplicationType::Workshop, ApplicationType::Performer => $this->status === ApplicationStatus::New,
            default => false,
        };
    }

    public function canBeWaitlisted(): bool
    {
        if (in_array($this->type, [ApplicationType::Workshop, ApplicationType::Performer])) {
            return false;
        }

        return $this->status === ApplicationStatus::New;
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, [ApplicationStatus::Approved, ApplicationStatus::Confirmed]);
    }

    #[Scope]
    protected function awaitingApproval($query)
    {
        return $query->where('status', ApplicationStatus::New->value);
    }

    #[Scope]
    protected function approved($query)
    {
        return $query->where('status', ApplicationStatus::Approved->value);
    }

    #[Scope]
    protected function confirmed($query)
    {
        return $query->where('status', ApplicationStatus::Confirmed->value);
    }

    #[Scope]
    protected function waitlisted($query)
    {
        return $query->where('status', ApplicationStatus::Waitlisted->value);
    }
}
