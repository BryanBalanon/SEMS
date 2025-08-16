<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_code',
        'user_id',
        'name',
        'email',
        'contact_number',
        'department',
        'borrow_date',
        'return_date',
        'status',
        'reason',
        'additional_details',
        'remarks',
        'approved_by',
        'approved_at',
        'pickup_date',
        'picked_up_at',
        'returned_at',
        'penalty_amount',
        'penalty_reason',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'return_date' => 'date',
        'pickup_date' => 'date',
        'approved_at' => 'datetime',
        'picked_up_at' => 'datetime',
        'returned_at' => 'datetime',
        'penalty_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items()
    {
        return $this->hasMany(ReservationItem::class);
    }

    public function equipment()
    {
        return $this->belongsToMany(Equipment::class, 'reservation_items')
            ->withPivot('quantity_requested', 'quantity_approved');
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'yellow',
            'approved' => 'green',
            'denied' => 'red',
            'picked_up' => 'blue',
            'returned' => 'gray',
            'overdue' => 'red',
            'cancelled' => 'gray',
            default => 'gray',
        };
    }

    public function getStatusTextAttribute()
    {
        return ucfirst(str_replace('_', ' ', $this->status));
    }
}
