<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait CommonQueryScopes
{
    public function scopeFilterByDate(Builder $query, ?string $from = null, ?string $to = null): Builder
    {
        if ($from) {
            $query->whereDate('date', '>=', $from);
        }
        if ($to) {
            $query->whereDate('date', '<=', $to);
        }
        return $query;
    }

    public function scopeSearchByTitle(Builder $query, ?string $term = null): Builder
    {
        if ($term) {
            $query->where('title', 'like', "%{$term}%");
        }
        return $query;
    }
}


