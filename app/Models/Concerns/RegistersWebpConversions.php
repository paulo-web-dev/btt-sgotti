<?php

namespace App\Models\Concerns;

use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Conversões WebP do site. Cada coleção gera só o que é usado:
 * thumb (capa dos conteúdos no painel), card (srcset e cards) e hero (telas largas).
 * A foto de fundo da faixa final (cta_background) só precisa de hero.
 */
trait RegistersWebpConversions
{
    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->nonQueued()
            ->performOnCollections('cover')
            ->format('webp')
            ->fit(Fit::Crop, 400, 400)
            ->quality(80);

        $this->addMediaConversion('card')
            ->nonQueued()
            ->performOnCollections('background', 'hero_image', 'og_image', 'cover')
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
