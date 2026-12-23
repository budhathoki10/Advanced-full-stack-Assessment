<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUniqueSlug
{
    /** Column the slug is generated from. */
    abstract protected function slugSource(): string;

    public static function bootHasUniqueSlug(): void
    {
        static::creating(function ($model) {
            if (! empty($model->slug)) {
                return;
            }

            $base = Str::slug((string) $model->{$model->slugSource()}) ?: 'item';
            $slug = $base;
            $i = 2;

            while (static::where('slug', $slug)->exists()) {
                $slug = $base.'-'.$i++;
            }

            $model->slug = $slug;
        });
    }
}
