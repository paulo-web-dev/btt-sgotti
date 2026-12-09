<?php

namespace App\Support;

use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Atributos de <img> responsivos a partir das conversões WebP (thumb, card, hero).
 */
class Responsive
{
    /**
     * @param  list<string>  $conversions  da menor para a maior
     * @return array{src: string, srcset: ?string, width: ?int, height: ?int}
     */
    public static function attributes(Media $media, array $conversions = ['card', 'hero']): array
    {
        $candidates = [];

        foreach ($conversions as $conversion) {
            if (! $media->hasGeneratedConversion($conversion)) {
                continue;
            }

            /** @var array{0: int, 1: int}|null $size */
            $size = $media->getCustomProperty("dimensoes.{$conversion}");
            $candidates[] = ['url' => $media->getUrl($conversion), 'size' => $size];
        }

        if ($candidates === []) {
            return ['src' => $media->getUrl(), 'srcset' => null, 'width' => null, 'height' => null];
        }

        $largest = end($candidates);
        $srcset = collect($candidates)
            ->filter(fn (array $c): bool => $c['size'] !== null)
            ->unique(fn (array $c): int => $c['size'][0])
            ->map(fn (array $c): string => $c['url'].' '.$c['size'][0].'w')
            ->implode(', ');

        return [
            'src' => $largest['url'],
            'srcset' => $srcset !== '' ? $srcset : null,
            'width' => $largest['size'][0] ?? null,
            'height' => $largest['size'][1] ?? null,
        ];
    }
}
