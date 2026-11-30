<?php

namespace App\Models;

use App\Modules\Shared\Traits\Cancellable;
use App\Modules\Shared\Traits\Expires;
use App\Modules\Shared\Traits\Seenable;
use App\Modules\Shared\Traits\Sendable;
use App\Modules\Shared\Traits\Signable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Contract extends Model
{
    use Cancellable, Expires, HasFactory, HasUuids, Seenable, Sendable, Signable;

    public const string EXPIRES_AT = 'signature_expires_at';

    protected $fillable = [
        'contractable_type',
        'contractable_id',
        'signature_expires_at',
        'sent_at',
        'seen_at',
        'signed_at',
        'signed_name',
        'signed_ip_address',
        'cancelled_at',
        'pdf_path',
    ];

    protected $casts = [
        'signature_expires_at' => 'datetime:Y-m-d H:i:s',
        'sent_at' => 'datetime:Y-m-d H:i:s',
        'seen_at' => 'datetime:Y-m-d H:i:s',
        'signed_at' => 'datetime:Y-m-d H:i:s',
        'cancelled_at' => 'datetime:Y-m-d H:i:s',
        'created_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function application(): Attribute
    {
        return Attribute::get(function () {
            return $this->contractable instanceof Application
                ? $this->contractable
                : null;
        });
    }

    public function contractable(): MorphTo
    {
        return $this->morphTo();
    }
}
