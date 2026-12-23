<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    use HasFactory;

    protected $table = 'tblpost';

    protected $primaryKey = 'PostId';

    public $timestamps = false;

    protected $fillable = [
        'CategoryId',
        'Title',
        'Slug',
        'Content',
        'FeaturedImage',
        'Status',
        'PublishedAt',
        'CreatedAt',
        'CreatedBy',
        'UpdatedAt',
        'UpdatedBy',
    ];

    protected $casts = [
        'PublishedAt' => 'datetime',
        'CreatedAt' => 'datetime',
        'UpdatedAt' => 'datetime',
    ];

    /**
     * Remove image files that no post uses any more.
     */
    protected static function booted(): void
    {
        static::updated(function (Post $post) {
            if ($post->wasChanged('FeaturedImage')) {
                self::deleteImage($post->getOriginal('FeaturedImage'));
            }
        });

        static::deleted(fn (Post $post) => self::deleteImage($post->FeaturedImage));
    }

    private static function deleteImage(?string $path): void
    {
        if (filled($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'CategoryId', 'CategoryId');
    }

    public function createdByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'CreatedBy', 'UserId');
    }
}
