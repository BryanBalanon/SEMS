<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\EquipmentInstance;
use App\Models\ReturnLog;
use App\Models\ReservationItemInstance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class EquipmentReturnController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('can:manager');
    }

    public function showReturnForm(Reservation $reservation)
    {
        // Load the reservation with assigned instances only
        $reservation->load([
            'user',
            'items.instances.equipmentInstance',
            'items.equipment'
        ]);
        
        // Check if reservation has items
        if ($reservation->items->isEmpty()) {
            return back()->withErrors(['error' => 'This reservation has no equipment items to return.']);
        }
        
        // Ensure there are assigned instances to be returned
        $assignedCount = $reservation->items->sum(function ($item) { return $item->instances->count(); });
        if ($assignedCount === 0) {
            return back()->withErrors(['error' => 'No assigned equipment instances for this reservation. Mark as picked up first.']);
        }
        
        return view('equipment-returns.return-form', compact('reservation'));
    }

    public function processReturn(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'returns' => 'required|array|min:1',
            'returns.*.equipment_instance_id' => [
                'required',
                Rule::exists('equipment_instances', 'id'),
                // Ensure the instance belongs to this reservation via assignment
                function ($attribute, $value, $fail) use ($reservation) {
                    $assignedIds = \App\Models\ReservationItemInstance::whereIn('reservation_item_id', $reservation->items->pluck('id'))
                        ->pluck('equipment_instance_id')
                        ->all();
                    if (!in_array($value, $assignedIds, true)) {
                        $fail('The selected instance is not assigned to this reservation.');
                    }
                },
            ],
            'returns.*.returned_condition' => 'required|in:excellent,good,fair,needs_repair,damaged,lost',
            'returns.*.condition_notes' => 'nullable|string|max:500',
            'returns.*.damage_description' => 'nullable|string|max:1000',
            'returns.*.penalty_amount' => 'nullable|numeric|min:0',
            'returns.*.penalty_reason' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            foreach ($validated['returns'] as $returnData) {
                $instance = EquipmentInstance::find($returnData['equipment_instance_id']);
                
                // Create return log
                ReturnLog::create([
                    'reservation_id' => $reservation->id,
                    'equipment_instance_id' => $instance->id,
                    'returned_condition' => $returnData['returned_condition'],
                    'condition_notes' => $returnData['condition_notes'] ?? null,
                    'quantity_returned' => 1,
                    'quantity_damaged' => $returnData['returned_condition'] === 'damaged' ? 1 : 0,
                    'quantity_lost' => $returnData['returned_condition'] === 'lost' ? 1 : 0,
                    'damage_description' => $returnData['damage_description'] ?? null,
                    'penalty_amount' => $returnData['penalty_amount'] ?? 0,
                    'penalty_reason' => $returnData['penalty_reason'] ?? null,
                    'processed_by' => Auth::id(),
                    'returned_at' => now(),
                ]);

                // Update instance condition
                $instance->update([
                    'condition' => $returnData['returned_condition'],
                    'condition_notes' => $returnData['condition_notes'] ?? null,
                    'is_available' => in_array($returnData['returned_condition'], ['damaged','needs_repair']) ? false : true,
                ]);

                // Mark the reservation item instance as returned for this reservation
                $reservationItemIds = $reservation->items->pluck('id');
                ReservationItemInstance::whereIn('reservation_item_id', $reservationItemIds)
                    ->where('equipment_instance_id', $instance->id)
                    ->update([
                        'status' => 'returned',
                        'returned_at' => now(),
                    ]);

                // If lost, deactivate instance from fleet; if damaged/needs_repair, keep active but unavailable
                if (in_array($returnData['returned_condition'], ['lost'])) {
                    $instance->update([
                        'is_active' => false,
                        'is_available' => false,
                    ]);
                }

                // Recalculate equipment counts after each instance update
                optional($instance->equipment)->recalculateCounts();
            }

            // If all assigned instances are returned, mark reservation as returned
            $totalAssigned = ReservationItemInstance::whereIn('reservation_item_id', $reservation->items->pluck('id'))->count();
            $totalReturned = ReservationItemInstance::whereIn('reservation_item_id', $reservation->items->pluck('id'))
                ->where('status', 'returned')
                ->count();
            if ($totalAssigned > 0 && $totalAssigned === $totalReturned) {
                $reservation->update([
                    'status' => 'returned',
                    'returned_at' => now(),
                ]);
            }

            DB::commit();

            return redirect()->route('reservation-management.index')
                ->with('success', 'Equipment return processed successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to process return: ' . $e->getMessage()]);
        }
    }

    public function showReturnHistory()
    {
        $returnLogs = ReturnLog::with(['reservation.user', 'equipmentInstance.equipment', 'processedBy'])
            ->latest('returned_at')
            ->paginate(20);

        return view('equipment-returns.history', compact('returnLogs'));
    }

    public function showInstanceHistory(EquipmentInstance $instance)
    {
        $returnLogs = $instance->returnLogs()
            ->with(['reservation.user', 'processedBy'])
            ->latest('returned_at')
            ->paginate(15);

        return view('equipment-returns.instance-history', compact('instance', 'returnLogs'));
    }
}
