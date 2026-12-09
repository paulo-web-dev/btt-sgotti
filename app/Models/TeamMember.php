<?php

namespace App\Models;

use Database\Factories\TeamMemberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

#[Fillable(['name', 'bio', 'oab', 'sort', 'is_active'])]
class TeamMember extends Model implements HasMedia
{
    /** @use HasFactory<TeamMemberFactory> */
    use HasFactory, InteractsWithMedia, LogsActivity;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photo')->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('card')
            ->nonQueued()
            ->format('webp')
            ->fit(Fit::Crop, 600, 600)
            ->quality(80);
    }

    /**
     * @param  Builder<TeamMember>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort');
    }

    /**
     * Iniciais para o avatar quando não há foto (ignora "Dr." / "Dra.").
     */
    public function initials(): string
    {
        $words = collect(explode(' ', (string) $this->name))
            ->reject(fn (string $word): bool => in_array(Str::lower(rtrim($word, '.')), ['dr', 'dra', ''], true))
            ->values();

        $first = (string) ($words->first() ?? '');
        $last = $words->count() > 1 ? (string) $words->last() : '';

        return Str::upper(Str::substr($first, 0, 1).Str::substr($last, 0, 1));
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['name', 'oab', 'is_active'])->logOnlyDirty();
    }
}
