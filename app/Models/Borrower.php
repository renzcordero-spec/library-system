<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Borrower extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_code',
        'name',
        'email',
        'phone',
        'address',
        'status',
    ];

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(
            Book::class,
            'borrowings'
        )->withPivot(
            'borrowed_at',
            'due_date',
            'returned_at',
            'status',
            'fine'
        );
    }
}
