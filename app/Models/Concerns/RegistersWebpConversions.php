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
            ->format('webp')
            ->fit(Fit::Crop, 400, 400)
            ->quality(80)
            ->nonQueued();

        $this->addMediaConversion('card')
            ->format('webp')
            ->fit(Fit::Max, 960, 960)
            ->quality(80)
            ->nonQueued();

        $this->addMediaConversion('hero')
            ->format('webp')
            ->fit(Fit::Max, 1920, 1280)
            ->quality(75)
            ->nonQueued();
    }
}
