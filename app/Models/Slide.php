<?php

namespace App\Models;

use App\Models\Concerns\RegistersWebpConversions;
use Database\Factories\SlideFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[Fillable([
    'eyebrow', 'title', 'subtitle', 'illustration', 'primary_label', 'page_id', 'primary_url',
    'whatsapp_message', 'background_alt', 'sort', 'is_active',
])]
class Slide extends Model implements HasMedia
{
    /** @use HasFactory<SlideFactory> */
    use HasFactory, InteractsWithMedia, LogsActivity, RegistersWebpConversions {
        RegistersWebpConversions::registerMediaConversions insteadof InteractsWithMedia;
    }

    /**
     * Ilustrações SVG disponíveis (componentes x-illustration.*).
     *
     * @var array<string, string>
     */
    public const ILLUSTRATIONS = [
        'livro' => 'Livro aberto e lápis (professores)',
        'sol-trigo' => 'Sol, trigo e colinas (rural)',
        'prancheta' => 'Prancheta e escudo (incapacidade)',
        'curativo' => 'Curativo e escudo (auxílio-acidente)',
        'trigo-predio' => 'Trigo + prédio (híbrida)',
    ];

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
        $this->addMediaCollection('background')->singleFile();
    }

    /**
     * @return BelongsTo<Page, $this>
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * @param  Builder<Slide>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort');
    }

    public function primaryHref(): ?string
    {
        if ($this->page !== null) {
            return $this->page->url();
        }

        return $this->primary_url ?: null;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['title', 'is_active', 'sort'])->logOnlyDirty();
    }
}
