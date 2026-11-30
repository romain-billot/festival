<?php

namespace App\Modules\Shared\Traits;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Trait Seen
 *
 * @mixin Model
 *
 * @property Carbon|null $seen_at
 */
trait Seenable
{
    /**
     * Retourne true si l'entité n'a pas encore été vue par l'admin.
     */
    public function isNotSeen(): bool
    {
        return !$this->isSeen();
    }

    /**
     * Retourne true si l'entité a été vue par l'admin.
     */
    public function isSeen(): bool
    {
        return $this->{$this->getSeenAtColumn()} instanceof Carbon;
    }

    public function getSeenAtColumn()
    {
        return defined(static::class . '::SEEN_AT') ? static::SEEN_AT : 'seen_at';
    }

    /**
     * Marque l'entité comme vue maintenant.
     */
    public function markAsSeen(): self
    {
        $this->{$this->getSeenAtColumn()} = now();
        $this->save();

        return $this;
    }

    /**
     * Remet l'entité en état "non vue".
     */
    public function markAsUnseen(): self
    {
        $this->{$this->getSeenAtColumn()} = null;
        $this->save();

        return $this;
    }

    /**
     * Scope : ne garder que celles déjà vues.
     */
    #[Scope]
    protected function seen(Builder $query): Builder
    {
        return $query->whereNotNull($this->getSeenAtColumn());
    }

    /**
     * Scope : ne garder que celles non vues.
     */
    #[Scope]
    protected function notSeen(Builder $query): Builder
    {
        return $query->whereNull($this->getSeenAtColumn());
    }
}
