<?php

namespace App\Models;

use App\Modules\Shared\Traits\Payable;
use App\Modules\Shared\Traits\Sendable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Invoice extends Model
{
    use HasFactory, Payable, Sendable;

    protected $fillable = [
        'invoiceable_type',
        'invoiceable_id',
        'provider_invoice_id',
        'sent_at',
        'paid_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime:Y-m-d H:i:s',
        'paid_at' => 'datetime:Y-m-d H:i:s',
        'created_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function application(): Attribute
    {
        return Attribute::get(function () {
            return $this->invoiceable instanceof Application
                ? $this->invoiceable
                : null;
        });
    }

    public function invoiceable(): MorphTo
    {
        return $this->morphTo();
    }
}
