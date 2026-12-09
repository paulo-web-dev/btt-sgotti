<?php

namespace App\Models;

use App\Enums\PostStatus;
use App\Models\Concerns\RegistersWebpConversions;
use App\Support\HtmlSanitizer;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property ?string $excerpt
 * @property string $body
 * @property PostStatus $status
 * @property ?Carbon $published_at
 * @property ?Carbon $updated_at
 */
#[Fillable([
    'title', 'slug', 'excerpt', 'body', 'category_id', 'user_id', 'status', 'published_at', 'cover_alt',
    'seo_title', 'seo_description', 'legacy_id',
])]
class Post extends Model implements HasMedia
{
    /** @use HasFactory<PostFactory> */
    use HasFactory, InteractsWithMedia, LogsActivity, RegistersWebpConversions, SoftDeletes {
        RegistersWebpConversions::registerMediaConversions insteadof InteractsWithMedia;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => PostStatus::class,
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Post $post): void {
            // O HTML do corpo é sempre sanitizado ao salvar.
            $post->body = HtmlSanitizer::clean($post->body);

            if (blank($post->slug)) {
                $post->slug = static::uniqueSlug($post->title, $post->id);
            }

            if (blank($post->excerpt) && filled($post->body)) {
                $post->excerpt = static::excerptFrom($post->body);
            }

            if ($post->status === PostStatus::Published && $post->published_at === null) {
                $post->published_at = now();
            }
        });
    }

    /**
     * Resumo de 160 caracteres a partir de HTML já sanitizado (blocos viram espaço).
     */
    public static function excerptFrom(string $html, int $limit = 160): string
    {
        $texto = (string) preg_replace('/<\/(p|li|h[1-6]|blockquote|figcaption)>|<br\s*\/?>/i', ' ', $html);
        $texto = html_entity_decode(strip_tags($texto), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return Str::limit(trim((string) preg_replace('/\s+/u', ' ', $texto)), $limit);
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'conteudo';
        $slug = $base;
        $counter = 2;

        while (static::withTrashed()->where('slug', $slug)->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
    }

    /**
     * Publicados e com data de publicação já alcançada (permite agendamento).
     *
     * @param  Builder<Post>  $query
     */
    public function scopeVisible(Builder $query): void
    {
        $query->where('status', PostStatus::Published)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['title', 'slug', 'status', 'published_at'])->logOnlyDirty();
    }
}
