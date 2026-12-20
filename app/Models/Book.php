<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'year',
        'cover',
        'category_id',
        'isbn',
        'available_copies',
        'total_copies',
        'description',
        'shelf_location',
        'condition',
        'borrow_count',
    ];

    protected $attributes = [
        'available_copies' => 1,
        'total_copies' => 1,
        'condition' => 'good',
        'borrow_count' => 0,
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(BookView::class);
    }

    public function readingActivities(): HasMany
    {
        return $this->hasMany(ReadingActivity::class);
    }

    public function coverUrl(): ?string
    {
        if ($this->cover && Str::startsWith($this->cover, ['https://', 'http://'])) {
            return $this->cover;
        }

        if ($this->cover) {
            return asset('storage/'.$this->cover);
        }

        return $this->isbn
            ? 'https://covers.openlibrary.org/b/isbn/'.$this->isbn.'-L.jpg?default=false'
            : null;
    }
}
