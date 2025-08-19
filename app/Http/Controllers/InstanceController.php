<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\EquipmentInstance;
use App\Models\InstanceRetirement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstanceController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('can:manager');
    }

    public function restore($instanceId)
    {
        $instance = EquipmentInstance::findOrFail($instanceId);
        $instance->update(['is_active' => true, 'is_available' => true, 'condition' => 'good']);
        InstanceRetirement::create([
            'equipment_instance_id' => $instance->id,
            'reason' => 'restored',
            'notes' => 'Restored to fleet',
            'acted_by' => Auth::id(),
            'acted_at' => now(),
        ]);
        optional($instance->equipment)->recalculateCounts();
        return back()->with('success', 'Instance restored and made available.');
    }

    public function add(Equipment $equipment)
    {
        $instance = EquipmentInstance::create([
            'equipment_id' => $equipment->id,
            'instance_code' => EquipmentInstance::generateInstanceCode($equipment),
            'condition' => 'good',
            'is_available' => true,
            'is_active' => true,
            'location' => $equipment->location,
        ]);
        optional($equipment)->recalculateCounts();
        return back()->with('success', 'New instance added: ' . $instance->instance_code);
    }

    public function destroy($instanceId)
    {
        $instance = EquipmentInstance::findOrFail($instanceId);
        // Safety: do not delete if assigned to an active reservation
        $assigned = \App\Models\ReservationItemInstance::where('equipment_instance_id', $instance->id)
            ->whereNull('returned_at')
            ->exists();
        if ($assigned) {
            return back()->withErrors(['error' => 'Cannot delete an instance that is currently assigned to a reservation.']);
        }
        $equipment = $instance->equipment;
        $instance->delete();
        optional($equipment)->recalculateCounts();
        return back()->with('success', 'Instance deleted successfully.');
    }
}


