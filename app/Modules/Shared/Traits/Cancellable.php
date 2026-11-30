<?php

namespace App\Modules\Shared\Traits;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

trait Cancellable
{
    /**
     * Retourne true si la date cancelled_at est null.
     */
    public function isNotCancelled(): bool
    {
        return !$this->isCancelled();
    }

    /**
     * Retourne true si la date cancelled_at existe.
     */
    public function isCancelled(): bool
    {
        return $this->{$this->getCancelledAtColumn()} instanceof Carbon;
    }

    public function getCancelledAtColumn()
    {
        return defined(static::class . '::CANCELLED_AT') ? static::CANCELLED_AT : 'cancelled_at';
    }

    /**
     * Marque l'entité comme annulée maintenant.
     */
    public function markAsCancelled(): self
    {
        $this->{$this->getCancelledAtColumn()} = now();
        $this->save();

        return $this;
    }

    /**
     * Scope Eloquent : ne garder que les entités annulées.
     */
    #[Scope]
    protected function cancelled(Builder $query): Builder
    {
        return $query->whereNotNull($this->getCancelledAtColumn());
    }

    /**
     * Scope Eloquent : ne garder que les entités non-annulées.
     */
    #[Scope]
    protected function notCancelled(Builder $query): Builder
    {
        return $query->whereNull($this->getCancelledAtColumn());
    }
}
