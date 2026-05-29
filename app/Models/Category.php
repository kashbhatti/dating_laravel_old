<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Category extends Model implements HasMedia
{
    use HasTranslations;
    use InteractsWithMedia;

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

    public $translatable = ['name'];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'sort_order' => 'integer',
            'show_in_menu' => 'boolean',
            'show_in_footer' => 'boolean',
        ];
    }

    /**
     * Add a slug
     */
    protected function slug(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => Str::slug($value),
        );
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(__CLASS__, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(__CLASS__, 'parent_id');
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class)->where('post_type', \App\Enums\PostTypeEnum::POST)->withTimestamps();
    }

    public function pages(): BelongsToMany
    {
        return $this->belongsToMany(Post::class)->where('post_type', \App\Enums\PostTypeEnum::PAGE)->withTimestamps();
    }

    protected static function booted(): void
    {
        static::creating(function (Category $category) {
            // If caller set sort_order explicitly, respect it
            if (!is_null($category->sort_order)) {
                return;
            }

            $max = static::max('sort_order');
            $category->sort_order = is_null($max) ? 0 : ($max + 1);
        });

        static::deleting(function (Category $category) {
            $mediaItems = $category->getMedia();
            foreach ($mediaItems as $mediaItem) {
                $mediaItem->delete();
            }
        });
    }

    /**
     * Create media conversions.
     */
    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('category_images')
            ->acceptsMimeTypes(['image/png', 'image/jpg', 'image/jpeg', 'image/gif'])
            ->singleFile()
            ->registerMediaConversions(function (): void {
                $this
                    ->addMediaConversion('lg')
                    ->width(900)
                    ->nonQueued();
                $this
                    ->addMediaConversion('md')
                    ->width(600)
                    ->nonQueued();
                $this
                    ->addMediaConversion('sm')
                    ->width(400)
                    ->nonQueued();
            });
    }

    public function getAllDescendantIds(): array
    {
        $ids = [];

        foreach ($this->children as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $child->getAllDescendantIds());
        }

        return $ids;
    }
}
