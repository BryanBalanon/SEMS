<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EquipmentInstance extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipment_id',
        'instance_code',
        'condition',
        'condition_notes',
        'location',
        'is_available',
        'is_active',
        'last_maintenance_date',
        'next_maintenance_date',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'is_active' => 'boolean',
        'last_maintenance_date' => 'date',
        'next_maintenance_date' => 'date',
    ];

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function returnLogs(): HasMany
    {
        return $this->hasMany(ReturnLog::class);
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    public function retirements(): HasMany
    {
        return $this->hasMany(InstanceRetirement::class);
    }

    // Generate unique instance code
    public static function generateInstanceCode(Equipment $equipment): string
    {
        $prefix = strtoupper(substr($equipment->name, 0, 3));
        $count = static::where('equipment_id', $equipment->id)->count() + 1;
        return $prefix . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    // Check if instance needs maintenance
    public function needsMaintenance(): bool
    {
        if (!$this->next_maintenance_date) {
            return false;
        }
        return $this->next_maintenance_date <= now();
    }

    // Check if instance is overdue for maintenance
    public function isOverdue(): bool
    {
        if (!$this->next_maintenance_date) {
            return false;
        }
        return $this->next_maintenance_date < now();
    }
}
