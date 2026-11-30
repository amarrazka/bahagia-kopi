<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending' => 'Menunggu',
        'preparing' => 'Diproses',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public const TYPES = [
        'dine_in' => 'Dine In',
        'takeaway' => 'Takeaway',
    ];

    public const PAYMENT_METHODS = [
        'cash' => 'Tunai / Kasir',
        'qris' => 'QRIS',
    ];

    public const PAYMENT_STATUSES = [
        'unpaid' => 'Belum Dibayar',
        'pending_verification' => 'Menunggu Verifikasi',
        'paid' => 'Lunas',
    ];

    protected $fillable = [
        'order_code',
        'customer_id',
        'user_id',
        'order_type',
        'table_number',
        'total_price',
        'payment_method',
        'payment_status',
        'payment_reference',
        'payment_proof_path',
        'paid_at',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'total_price' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
