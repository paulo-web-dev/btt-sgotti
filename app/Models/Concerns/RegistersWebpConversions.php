<?php

namespace App\Models\Concerns;

use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Conversões WebP padrão do site (thumb, card, hero).
 */
trait RegistersWebpConversions
{
    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->nonQueued()
            ->format('webp')
            ->fit(Fit::Crop, 400, 400)
            ->quality(80);

        $this->addMediaConversion('card')
            ->nonQueued()
            ->format('webp')
            ->fit(Fit::Max, 960, 960)
            ->quality(80);

        $this->addMediaConversion('hero')
            ->nonQueued()
            ->format('webp')
            ->fit(Fit::Max, 1920, 1280)
            ->quality(75);
    }
}
