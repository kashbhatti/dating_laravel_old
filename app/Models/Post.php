<?php

namespace App\Models;

use App\Enums\PostTypeEnum;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Post extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'allow_comments' => 'boolean',
            'post_type' => PostTypeEnum::class,
        ];
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)->withTimestamps();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    /**
     * Create media conversions.
     */
    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('post_images')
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

    protected static function booted(): void
    {
        static::creating(function (Post $post) {
            // If caller set sort_order explicitly, respect it
            if (!is_null($post->sort_order)) {
                return;
            }

            $max = static::max('sort_order');
            $post->sort_order = is_null($max) ? 0 : ($max + 1);
        });

        static::deleting(function (Post $post) {
            $mediaItems = $post->getMedia();
            foreach ($mediaItems as $mediaItem) {
                $mediaItem->delete();
            }
        });
    }

    /**
     * Add a permalink
     */
    protected function permalink(): Attribute
    {
        return Attribute::make(
            set: function ($value, array $attributes) {
                // If a value is provided, use it; otherwise fall back to title
                $source = $value;
                if ($source === null || $source === '') {
                    $source = $attributes['title'];
                }

                return Str::slug($source);
            },
        );
    }
}
