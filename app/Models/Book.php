<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'isbn',
        'quantity_total',
        'quantity_available',
        'category_id',
        'cover_image_path',
    ];

    protected $appends = [
        'cover_url',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getCoverUrlAttribute(): string
    {
        $path = (string) ($this->cover_image_path ?? '');

        if ($path !== '' && Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        return asset('images/MacDinh.png');
    }
}
