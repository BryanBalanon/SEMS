<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\MaintenanceRecord;
use App\Models\EquipmentCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MaintenanceManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('can:manager');
    }

    public function index(Request $request)
    {
        $query = Equipment::with(['category', 'maintenanceRecords']);

        // Filter by maintenance status
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'overdue':
                    $query->where('next_maintenance_date', '<', now());
                    break;
                case 'due_soon':
                    $query->where('next_maintenance_date', '>=', now())
                          ->where('next_maintenance_date', '<=', now()->addDays(7));
                    break;
                case 'upcoming':
                    $query->where('next_maintenance_date', '>', now()->addDays(7))
                          ->where('next_maintenance_date', '<=', now()->addDays(30));
                    break;
                case 'no_maintenance':
                    $query->whereNull('next_maintenance_date');
                    break;
            }
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by equipment name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $equipment = $query->orderBy('next_maintenance_date', 'asc')->paginate(15);
        $categories = EquipmentCategory::orderBy('name')->get();

        // Get maintenance statistics
        $stats = [
            'overdue' => Equipment::where('next_maintenance_date', '<', now())->count(),
            'due_soon' => Equipment::where('next_maintenance_date', '>=', now())
                           ->where('next_maintenance_date', '<=', now()->addDays(7))->count(),
            'upcoming' => Equipment::where('next_maintenance_date', '>', now()->addDays(7))
                           ->where('next_maintenance_date', '<=', now()->addDays(30))->count(),
            'total_maintenance_records' => MaintenanceRecord::count(),
        ];

        $viewPath = auth()->user()->isAdmin() ? 'admin.maintenance-management.index' : 'manager.maintenance-management.index';
        return view($viewPath, compact('equipment', 'categories', 'stats'));
    }

    public function show(Equipment $equipment)
    {
        $equipment->load(['category', 'maintenanceRecords']);
        $maintenanceRecords = $equipment->maintenanceRecords()->latest()->paginate(15);
        
        $viewPath = auth()->user()->isAdmin() ? 'admin.maintenance-management.show' : 'manager.maintenance-management.show';
        return view($viewPath, compact('equipment', 'maintenanceRecords'));
    }

    public function createRecord(Equipment $equipment)
    {
        $viewPath = auth()->user()->isAdmin() ? 'admin.maintenance-management.create-record' : 'manager.maintenance-management.create-record';
        return view($viewPath, compact('equipment'));
    }

    public function storeRecord(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'maintenance_type' => 'required|in:routine,repair,upgrade,inspection,calibration',
            'description' => 'required|string|max:1000',
            'cost' => 'nullable|numeric|min:0',
            'performed_by' => 'required|string|max:255',
            'performed_date' => 'required|date|before_or_equal:today',
            'next_maintenance_date' => 'nullable|date|after:performed_date',
            'maintenance_interval_days' => 'nullable|integer|min:1',
            'notes' => 'nullable|string|max:1000',
            'parts_used' => 'nullable|string|max:500',
            'technician_contact' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $maintenanceRecord = $equipment->maintenanceRecords()->create($validated);

            // Update equipment's next maintenance date
            if ($request->filled('next_maintenance_date')) {
                $equipment->update(['next_maintenance_date' => $request->next_maintenance_date]);
            } elseif ($request->filled('maintenance_interval_days')) {
                $nextDate = Carbon::parse($request->performed_date)->addDays($request->maintenance_interval_days);
                $equipment->update(['next_maintenance_date' => $nextDate]);
            }

            DB::commit();

            return redirect()->route('maintenance-management.show', $equipment)
                ->with('success', 'Maintenance record created successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to create maintenance record: ' . $e->getMessage()]);
        }
    }

    public function editRecord(MaintenanceRecord $maintenanceRecord)
    {
        $equipment = $maintenanceRecord->equipment;
        $viewPath = auth()->user()->isAdmin() ? 'admin.maintenance-management.edit-record' : 'manager.maintenance-management.edit-record';
        return view($viewPath, compact('maintenanceRecord', 'equipment'));
    }

    public function updateRecord(Request $request, MaintenanceRecord $maintenanceRecord)
    {
        $validated = $request->validate([
            'maintenance_type' => 'required|in:routine,repair,upgrade,inspection,calibration',
            'description' => 'required|string|max:1000',
            'cost' => 'nullable|numeric|min:0',
            'performed_by' => 'required|string|max:255',
            'performed_date' => 'required|date',
            'next_maintenance_date' => 'nullable|date|after:performed_date',
            'maintenance_interval_days' => 'nullable|integer|min:1',
            'notes' => 'nullable|string|max:1000',
            'parts_used' => 'nullable|string|max:500',
            'technician_contact' => 'nullable|string|max:255',
        ]);

        $maintenanceRecord->update($validated);

        // Update equipment's next maintenance date if this record affects it
        $equipment = $maintenanceRecord->equipment;
        if ($request->filled('next_maintenance_date')) {
            $equipment->update(['next_maintenance_date' => $request->next_maintenance_date]);
        }

        return redirect()->route('maintenance-management.show', $equipment)
            ->with('success', 'Maintenance record updated successfully');
    }

    public function deleteRecord(MaintenanceRecord $maintenanceRecord)
    {
        $equipment = $maintenanceRecord->equipment;
        $maintenanceRecord->delete();

        return redirect()->route('maintenance-management.show', $equipment)
            ->with('success', 'Maintenance record deleted successfully');
    }

    public function schedule()
    {
        $overdue = Equipment::where('next_maintenance_date', '<', now())
            ->with('category')
            ->orderBy('next_maintenance_date')
            ->get();

        $dueThisWeek = Equipment::where('next_maintenance_date', '>=', now())
            ->where('next_maintenance_date', '<=', now()->addDays(7))
            ->with('category')
            ->orderBy('next_maintenance_date')
            ->get();

        $dueThisMonth = Equipment::where('next_maintenance_date', '>', now()->addDays(7))
            ->where('next_maintenance_date', '<=', now()->addDays(30))
            ->with('category')
            ->orderBy('next_maintenance_date')
            ->get();

        $viewPath = auth()->user()->isAdmin() ? 'admin.maintenance-management.schedule' : 'manager.maintenance-management.schedule';
        return view($viewPath, compact('overdue', 'dueThisWeek', 'dueThisMonth'));
    }

    public function reports()
    {
        // Monthly maintenance costs
        $monthlyCosts = MaintenanceRecord::selectRaw('YEAR(performed_date) as year, MONTH(performed_date) as month, SUM(cost) as total_cost')
            ->whereNotNull('cost')
            ->whereYear('performed_date', date('Y'))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Maintenance by type
        $maintenanceByType = MaintenanceRecord::selectRaw('maintenance_type, COUNT(*) as count')
            ->groupBy('maintenance_type')
            ->get();

        // Equipment with most maintenance
        $equipmentMaintenance = Equipment::with('category')
            ->withCount('maintenanceRecords')
            ->orderBy('maintenance_records_count', 'desc')
            ->limit(10)
            ->get();

        // Average maintenance interval
        $avgInterval = Equipment::whereNotNull('maintenance_interval_days')
            ->avg('maintenance_interval_days');

        $viewPath = auth()->user()->isAdmin() ? 'admin.maintenance-management.reports' : 'manager.maintenance-management.reports';
        return view($viewPath, compact(
            'monthlyCosts', 
            'maintenanceByType', 
            'equipmentMaintenance', 
            'avgInterval'
        ));
    }

    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'equipment_ids' => 'required|array',
            'equipment_ids.*' => 'exists:equipment,id',
            'next_maintenance_date' => 'required|date|after:today',
            'maintenance_interval_days' => 'nullable|integer|min:1',
        ]);

        Equipment::whereIn('id', $validated['equipment_ids'])->update([
            'next_maintenance_date' => $validated['next_maintenance_date'],
            'maintenance_interval_days' => $validated['maintenance_interval_days'] ?? null,
        ]);

        return back()->with('success', 'Maintenance schedule updated for ' . count($validated['equipment_ids']) . ' equipment items');
    }
}
