<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'is_signature',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'is_signature' => 'boolean',
            'is_available' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function photoUrl(): string
    {
        $slug = $this->category?->slug ?? '';

        $categoryPhotos = [
            'signature-coffee' => 'images/cat-signature.jpg',
            'espresso-classic' => 'images/cat-espresso.jpg',
            'non-kopi-chilled-tea' => 'images/cat-nonkopi.jpg',
            'makanan-camilan' => 'images/cat-makanan.jpg',
        ];

        return asset($categoryPhotos[$slug] ?? 'images/cat-signature.jpg');
    }
}
