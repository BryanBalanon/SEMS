<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category_id',
        'description',
        'brand',
        'serial_number',
        'quantity_total',
        'quantity_available',
        'wishlist_count',
        'condition',
        'location',
        'purchase_price',
        'purchase_date',
        'last_maintenance_date',
        'next_maintenance_date',
        'maintenance_interval_days',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'purchase_date' => 'date',
        'last_maintenance_date' => 'date',
        'next_maintenance_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(EquipmentCategory::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function images()
    {
        return $this->hasMany(EquipmentImage::class);
    }

    public function maintenanceRecords()
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    public function reservationItems()
    {
        return $this->hasMany(ReservationItem::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function getPrimaryImageAttribute()
    {
        return $this->images()->where('is_primary', true)->first() ?? $this->images()->first();
    }

    public function getAvailabilityStatusAttribute()
    {
        if ($this->quantity_available <= 0) {
            return 'unavailable';
        } elseif ($this->quantity_available < $this->quantity_total) {
            return 'limited';
        } else {
            return 'available';
        }
    }
}
