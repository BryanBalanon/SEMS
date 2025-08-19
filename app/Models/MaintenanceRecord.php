<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipment_id',
        'equipment_instance_id',
        'performed_by',
        'maintenance_date',
        'maintenance_type',
        'description',
        'notes',
        'cost',
        'next_maintenance_date',
        'proof_document',
        'technician_name',
        'performed_at',
    ];

    protected $casts = [
        'maintenance_date' => 'date',
        'next_maintenance_date' => 'date',
        'performed_at' => 'datetime',
        'cost' => 'decimal:2',
    ];

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }

    public function equipmentInstance()
    {
        return $this->belongsTo(EquipmentInstance::class);
    }

    // performed_by is now a string field, not a foreign key
}
