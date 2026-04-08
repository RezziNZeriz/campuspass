<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'price',
        'image',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->price == 0) {
            return 'GRATIS';
        }
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function isFree(): bool
    {
        return $this->price == 0;
    }

    public function isOwnedBy($userId): bool
    {
        return $this->user_id == $userId;
    }
}
