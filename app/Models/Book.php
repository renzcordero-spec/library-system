<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'category',
        'category_id',
        'isbn',
        'publisher',
        'publication_year',
        'quantity',
        'available',
    ];

    public function categoryRelation(): BelongsTo
    {
        return $this->belongsTo(
            Category::class,
            'category_id'
        );
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function borrowers(): BelongsToMany
    {
        return $this->belongsToMany(
            Borrower::class,
            'borrowings'
        )->withPivot(
            'borrowed_at',
            'due_date',
            'returned_at',
            'status',
            'fine'
        );
    }

    public function scopeAvailable($query)
    {
        return $query->where('available', '>', 0);
    }
}
