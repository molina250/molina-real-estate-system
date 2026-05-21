<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * We added 'name' and 'status' here to fix the "Unknown Column" error.
     */
protected $fillable = [
        'name',
        'description',
        'type',
        'location',
        'bedrooms',
        'bathrooms',
        'has_ac',
        'has_launderette',
        'has_parking',
        'price',
        'monthly_price',
        'thumbnail',
        'status',
        'agent_id',
        'customer_id',
    ];

    protected $casts = [
        'bedrooms' => 'integer',
        'bathrooms' => 'integer',
        'has_ac' => 'boolean',
        'has_launderette' => 'boolean',
        'has_parking' => 'boolean',
    ];

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function transactions()
    {
        return $this->hasMany(PropertyTransaction::class);
    }

    public function activeTransaction()
    {
        return $this->hasOne(PropertyTransaction::class)
            ->whereIn('status', array_keys(PropertyTransaction::OPEN_TRANSACTION_STATUSES))
            ->latestOfMany();
    }
}
