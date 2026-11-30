<?php

namespace App\Modules\Shared\Traits;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

trait Expires
{
    /**
     * Retourne true si la date expires_at n'est pas encore passée.
     */
    public function isNotExpired(): bool
    {
        return !$this->isExpired();
    }

    /**
     * Retourne true si la date expires_at est passée.
     */
    public function isExpired(): bool
    {
        $expiresAt = $this->{$this->getExpiresAtColumn()};

        return $expiresAt instanceof Carbon && $expiresAt->isPast();
    }

    public function getExpiresAtColumn()
    {
        return defined(static::class . '::EXPIRES_AT') ? static::EXPIRES_AT : 'expires_at';
    }

    /**
     * Marque l’entité comme expirée maintenant.
     */
    public function markAsExpired(): self
    {
        $this->{$this->getExpiresAtColumn()} = now();
        $this->save();

        return $this;
    }

    /**
     * Scope Eloquent : ne garder que les enregistrements expirés.
     */
    #[Scope]
    protected function expired(Builder $query): Builder
    {
        return $query->whereNotNull($this->getExpiresAtColumn())
            ->where($this->getExpiresAtColumn(), '<=', now());
    }

    /**
     * Scope Eloquent : ne garder que les enregistrements non-expirés.
     */
    #[Scope]
    protected function notExpired(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->whereNull($this->getExpiresAtColumn())
                ->orWhere($this->getExpiresAtColumn(), '>', now());
        });
    }
}
