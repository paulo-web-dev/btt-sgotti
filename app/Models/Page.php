<?php

namespace App\Models;

use App\Enums\MenuGroup;
use App\Models\Concerns\RegistersWebpConversions;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Página interna montada por blocos (áreas de atuação, O Escritório, política etc.).
 *
 * @property array<int, array{type: string, data: array<string, mixed>}>|null $blocks
 */
#[Fillable([
    'slug', 'title', 'menu_label', 'eyebrow', 'intro', 'illustration', 'blocks', 'cta_title', 'cta_label', 'whatsapp_message',
    'menu_group', 'sort', 'is_published', 'hero_image_alt', 'seo_title', 'seo_description', 'review_note',
])]
class Page extends Model implements HasMedia
{
    /** @use HasFactory<PageFactory> */
    use HasFactory, InteractsWithMedia, LogsActivity, RegistersWebpConversions {
        RegistersWebpConversions::registerMediaConversions insteadof InteractsWithMedia;
    }

    /**
     * Slugs que não podem ser usados por páginas (rotas fixas do site).
     *
     * @var list<string>
     */
    public const RESERVED_SLUGS = [
        'painel', 'conteudos', 'equipe', 'contato', 'sitemap.xml', 'robots.txt', 'livewire', 'storage', 'up', 'build', 'filament',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'blocks' => 'array',
            'menu_group' => MenuGroup::class,
            'is_published' => 'boolean',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('hero_image')->singleFile();
        $this->addMediaCollection('og_image')->singleFile();
        $this->addMediaCollection('cta_background')->singleFile();
    }

    /**
     * @param  Builder<Page>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function hasIllustration(): bool
    {
        return filled($this->illustration) && array_key_exists($this->illustration, Slide::ILLUSTRATIONS);
    }

    public function menuLabel(): string
    {
        return $this->menu_label ?: $this->title;
    }

    public function url(): string
    {
        return route('pages.show', $this);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['title', 'slug', 'is_published'])->logOnlyDirty();
    }
}
