<?php

namespace App\Modules\Shared\Traits;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Trait Payable
 *
 * @mixin Model
 *
 * @property Carbon|null $paid_at
 */
trait Payable
{
    /**
     * Retourne true si l'entité n'a pas encore été payée.
     */
    public function isNotPaid(): bool
    {
        return !$this->isPaid();
    }

    /**
     * Retourne true si l'entité a été payée.
     */
    public function isPaid(): bool
    {
        return $this->{$this->getPaidAtColumn()} instanceof Carbon;
    }

    public function getPaidAtColumn()
    {
        return defined(static::class . '::PAID_AT') ? static::PAID_AT : 'paid_at';
    }

    /**
     * Marque l'entité comme payée maintenant.
     */
    public function markAsPaid(): self
    {
        $this->{$this->getPaidAtColumn()} = now();
        $this->save();

        return $this;
    }

    /**
     * Remet l'entité en état "non payée".
     */
    public function markAsUnpaid(): self
    {
        $this->{$this->getPaidAtColumn()} = null;
        $this->save();

        return $this;
    }

    /**
     * Scope : ne garder que celles déjà payées.
     */
    #[Scope]
    protected function paid(Builder $query): Builder
    {
        return $query->whereNotNull($this->getPaidAtColumn());
    }

    /**
     * Scope : ne garder que celles non payées.
     */
    #[Scope]
    protected function notPaid(Builder $query): Builder
    {
        return $query->whereNull($this->getPaidAtColumn());
    }
}
