<?php

namespace App\Modules\Shared\Traits;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

trait Signable
{
    /**
     * Retourne true si la date signed_at est null.
     */
    public function isNotSigned(): bool
    {
        return !$this->isSigned();
    }

    /**
     * Retourne true si la date signed_at existe.
     */
    public function isSigned(): bool
    {
        return $this->{$this->getSignedAtColumn()} instanceof Carbon;
    }

    public function getSignedAtColumn()
    {
        return defined(static::class . '::SIGNED_AT') ? static::SIGNED_AT : 'signed_at';
    }

    /**
     * Marque l’entité comme signée maintenant.
     */
    public function markAsSigned(): self
    {
        $this->{$this->getSignedAtColumn()} = now();
        $this->save();

        return $this;
    }

    /**
     * Scope Eloquent : ne garder que les entités signées.
     */
    #[Scope]
    protected function signed(Builder $query): Builder
    {
        return $query->whereNotNull($this->getSignedAtColumn());
    }

    /**
     * Scope Eloquent : ne garder que les entités non-signées.
     */
    #[Scope]
    protected function notSigned(Builder $query): Builder
    {
        return $query->whereNull($this->getSignedAtColumn());
    }
}
