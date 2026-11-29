<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'order_id',
        'order_item_id',
        'ticket_type_id',
        'attendee_user_id',
        'ticket_number',
        'qr_token_hash',
        'status',
        'issued_at',
        'redeemed_at',
        'redeemed_by_user_id',
        'cancelled_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'order_id' => 'integer',
            'order_item_id' => 'integer',
            'ticket_type_id' => 'integer',
            'attendee_user_id' => 'integer',
            'issued_at' => 'datetime',
            'redeemed_at' => 'datetime',
            'redeemed_by_user_id' => 'integer',
            'cancelled_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function ticketType(): BelongsTo
    {
        return $this->belongsTo(TicketType::class);
    }

    public function attendeeUser(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function redeemedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
