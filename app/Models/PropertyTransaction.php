<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyTransaction extends Model
{
    use HasFactory;

    public const REQUEST_PENDING = 'reservation_requested';
    public const REQUEST_DECLINED = 'reservation_declined';
    public const REQUEST_CANCELLED = 'reservation_cancelled';

    public const OPEN_TRANSACTION_STATUSES = [
        'reserved' => 'Request Accepted',
        'viewing_scheduled' => 'Viewing Scheduled',
        'offer_negotiation' => 'Offer Negotiation',
    ];

    public const REQUEST_BLOCKING_STATUSES = [
        self::REQUEST_PENDING,
        'reserved',
        'viewing_scheduled',
        'offer_negotiation',
    ];

    public const ACTIVE_TRANSACTION_STATUSES = [
        'reserved' => 'Request Accepted',
        'viewing_scheduled' => 'Viewing Scheduled',
        'offer_negotiation' => 'Offer Negotiation',
        'closed' => 'Closed',
        'cancelled' => 'Cancelled',
    ];

    public const STATUSES = [
        self::REQUEST_PENDING => 'Reservation Requested',
        self::REQUEST_DECLINED => 'Request Declined',
        self::REQUEST_CANCELLED => 'Request Cancelled',
        'reserved' => 'Request Accepted',
        'viewing_scheduled' => 'Viewing Scheduled',
        'offer_negotiation' => 'Offer Negotiation',
        'closed' => 'Closed',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = [
        'property_id',
        'customer_id',
        'agent_id',
        'status',
        'viewing_at',
        'offer_amount',
        'payment_months',
        'down_payment_amount',
        'down_payment_paid_at',
        'payment_status',
        'closing_target_at',
        'last_message_at',
    ];

    protected $casts = [
        'viewing_at' => 'datetime',
        'closing_target_at' => 'date',
        'offer_amount' => 'decimal:2',
        'down_payment_amount' => 'decimal:2',
        'down_payment_paid_at' => 'datetime',
        'last_message_at' => 'datetime',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function messages()
    {
        return $this->hasMany(TransactionMessage::class)->oldest();
    }

    public function latestMessage()
    {
        return $this->hasOne(TransactionMessage::class)->latestOfMany();
    }
}
