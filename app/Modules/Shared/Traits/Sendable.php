<?php

namespace App\Modules\Shared\Traits;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Trait Sendable
 *
 * @mixin Model
 *
 * @property Carbon|null $sent_at
 */
trait Sendable
{
    /**
     * Retourne true si l'entité n'a pas encore été envoyée.
     */
    public function isNotSent(): bool
    {
        return !$this->isSent();
    }

    /**
     * Retourne true si l'entité a été envoyée.
     */
    public function isSent(): bool
    {
        return $this->{$this->getSentAtColumn()} instanceof Carbon;
    }

    public function getSentAtColumn()
    {
        return defined(static::class . '::SENT_AT') ? static::SENT_AT : 'sent_at';
    }

    /**
     * Marque l'entité comme envoyée maintenant.
     */
    public function markAsSent(): self
    {
        $this->{$this->getSentAtColumn()} = now();
        $this->save();

        return $this;
    }

    /**
     * Remet l'entité en état "non envoyée".
     */
    public function markAsUnsent(): self
    {
        $this->{$this->getSentAtColumn()} = null;
        $this->save();

        return $this;
    }

    /**
     * Scope : ne garder que celles déjà envoyées.
     */
    #[Scope]
    protected function sent(Builder $query): Builder
    {
        return $query->whereNotNull($this->getSentAtColumn());
    }

    /**
     * Scope : ne garder que celles non envoyées.
     */
    #[Scope]
    protected function notSent(Builder $query): Builder
    {
        return $query->whereNull($this->getSentAtColumn());
    }
}
