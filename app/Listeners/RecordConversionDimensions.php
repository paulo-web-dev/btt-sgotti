<?php

namespace App\Listeners;

use Spatie\MediaLibrary\Conversions\Events\ConversionHasBeenCompletedEvent;

/**
 * Guarda largura e altura reais de cada conversão (custom property "dimensoes"),
 * para montar srcset e width/height corretos sem ler o arquivo a cada requisição.
 */
class RecordConversionDimensions
{
    public function handle(ConversionHasBeenCompletedEvent $event): void
    {
        $media = $event->media;
        $name = $event->conversion->getName();
        $path = $media->getPath($name);

        if (! is_file($path) || ! ($size = @getimagesize($path))) {
            return;
        }

        $media->setCustomProperty("dimensoes.{$name}", [$size[0], $size[1]]);
        $media->saveQuietly();
    }
}
