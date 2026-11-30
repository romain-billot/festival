<?php

namespace App\Modules\Shared\Traits;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

trait Publishable
{
    /**
     * Retourne true si l'entité n'est pas encore publiée.
     */
    public function isNotPublished(): bool
    {
        return !$this->isPublished();
    }

    /**
     * Retourne true si l'entité est publiée (published_at est défini).
     */
    public function isPublished(): bool
    {
        return $this->{$this->getPublishedAtColumn()} instanceof Carbon
            && $this->{$this->getPublishedAtColumn()}->isPast();
    }

    public function getPublishedAtColumn()
    {
        return defined(static::class . '::PUBLISHED_AT') ? static::PUBLISHED_AT : 'published_at';
    }

    /**
     * Marque l'entité comme publiée maintenant.
     */
    public function publish(): self
    {
        $this->{$this->getPublishedAtColumn()} = now();
        $this->save();

        return $this;
    }

    /**
     * Dépublie l'entité (remet published_at à null).
     */
    public function unpublish(): self
    {
        $this->{$this->getPublishedAtColumn()} = null;
        $this->save();

        return $this;
    }

    /**
     * Scope Eloquent : ne garder que les enregistrements publiés.
     */
    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->whereNotNull($this->getPublishedAtColumn())
            ->where($this->getPublishedAtColumn(), '<=', now());
    }

    /**
     * Scope Eloquent : ne garder que les enregistrements non publiés (brouillons + programmés).
     */
    #[Scope]
    protected function notPublished(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->whereNull($this->getPublishedAtColumn())
                ->orWhere($this->getPublishedAtColumn(), '>', now());
        });
    }
}
