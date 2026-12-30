<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Article $article) {
            if (blank($article->slug)) {
                $base = Str::slug($article->title);
                $slug = $base;
                $counter = 1;
                while (static::where('slug', $slug)->where('id', '!=', $article->id)->exists()) {
                    $slug = $base . '-' . $counter++;
                }
                $article->slug = $slug;
            }
            if ($article->is_published && blank($article->published_at)) {
                $article->published_at = now();
            }
            if (blank($article->excerpt) && filled($article->content)) {
                $article->excerpt = Str::limit(strip_tags($article->content), 140);
            }
        });

        static::updating(function (Article $article) {
            if ($article->isDirty('image')) {
                $old = $article->getOriginal('image');
                if ($old && ! Str::startsWith($old, ['http://', 'https://'])) {
                    Storage::disk('artikel')->delete(basename($old));
                }
            }
        });

        static::deleting(function (Article $article) {
            if ($article->image && ! Str::startsWith($article->image, ['http://', 'https://'])) {
                Storage::disk('artikel')->delete(basename($article->image));
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderByDesc('published_at')->orderByDesc('id');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return asset('images/artikel/' . basename($this->image));
    }
}
