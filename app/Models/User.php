<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

   protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status', // Added this line!
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // New relationships for customer role
    public function propertiesAsCustomer()
    {
        return $this->hasMany(Property::class, 'customer_id');
    }

    public function propertiesAsAgent()
    {
        return $this->hasMany(Property::class, 'agent_id');
    }

    public function assignedProperties()
    {
        return $this->hasMany(Property::class, 'agent_id');
    }

    public function customerTransactions()
    {
        return $this->hasMany(PropertyTransaction::class, 'customer_id');
    }

    public function agentTransactions()
    {
        return $this->hasMany(PropertyTransaction::class, 'agent_id');
    }

    public function transactionMessages()
    {
        return $this->hasMany(TransactionMessage::class, 'sender_id');
    }
}
