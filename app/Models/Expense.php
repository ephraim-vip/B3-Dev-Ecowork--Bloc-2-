<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'category_id',
        'amount',
        'description',
        'date',
        'is_recurring',
        'recurring_frequency',
    ];

    protected $casts = [
        'date' => 'date',

        'is_recurring' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeThisMonth($query)
{
return $query->whereMonth('date', now()->month)
->whereYear('date', now()->year);
}
public function scopeByCategory($query, string $category)
{
return $query->where('category_id', $category);
}
// Accessor
public function getFormattedAmountAttribute(): string
{
return number_format($this->amount, 2, ',', ' ') . 'Fcfa ';
}
}
