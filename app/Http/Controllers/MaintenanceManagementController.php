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
        $overdueCount = Equipment::where('next_maintenance_date', '<', now())->count();
        $dueThisWeek = Equipment::where('next_maintenance_date', '>=', now())
                       ->where('next_maintenance_date', '<=', now()->addDays(7))->count();
        $completedThisMonth = MaintenanceRecord::whereMonth('maintenance_date', now()->month)
                               ->whereYear('maintenance_date', now()->year)->count();
        $totalEquipment = Equipment::count();

        $viewPath = auth()->user()->isAdmin() ? 'admin.maintenance-management.index' : 'manager.maintenance-management.index';
        
        // Debug: Check if variables are being passed correctly
        \Log::info('Maintenance Management Debug', [
            'equipment_count' => $equipment->count(),
            'categories_count' => $categories->count(),
            'overdueCount' => $overdueCount,
            'dueThisWeek' => $dueThisWeek,
            'completedThisMonth' => $completedThisMonth,
            'totalEquipment' => $totalEquipment,
            'viewPath' => $viewPath
        ]);
        
        return view($viewPath, compact('equipment', 'categories', 'overdueCount', 'dueThisWeek', 'completedThisMonth', 'totalEquipment'));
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
        $equipment->load('instances');
        $viewPath = auth()->user()->isAdmin() ? 'admin.maintenance-management.create-record' : 'manager.maintenance-management.create-record';
        return view($viewPath, compact('equipment'));
    }

    public function storeRecord(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'maintenance_type' => 'required|in:routine,repair,upgrade,inspection,calibration',
            'description' => 'required|string|max:1000',
            'performed_date' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string|max:1000',
            'instances' => 'required|array|min:1',
            'instances.*.id' => 'required|exists:equipment_instances,id',
            'instances.*.condition' => 'required|in:excellent,good,fair,needs_repair,damaged',
            'instances.*.notes' => 'nullable|string|max:500',
        ], [
            'maintenance_type.required' => 'Maintenance type is required.',
            'maintenance_type.in' => 'Maintenance type must be routine, repair, upgrade, inspection, or calibration.',
            'description.required' => 'Description is required.',
            'description.max' => 'Description cannot exceed 1000 characters.',
            'performed_date.required' => 'Performed date is required.',
            'performed_date.date' => 'Performed date must be a valid date.',
            'performed_date.before_or_equal' => 'Performed date cannot be in the future.',
            'notes.max' => 'Notes cannot exceed 1000 characters.',
            'instances.required' => 'Select at least one instance to update.',
        ]);

        DB::beginTransaction();
        try {
            // Map form fields to database fields
            foreach ($validated['instances'] as $instData) {
                $instance = \App\Models\EquipmentInstance::find($instData['id']);
                // Create maintenance record per instance
                $equipment->maintenanceRecords()->create([
                    'equipment_id' => $equipment->id,
                    'equipment_instance_id' => $instance->id,
                    'maintenance_type' => $validated['maintenance_type'],
                    'description' => $validated['description'],
                    'maintenance_date' => $validated['performed_date'],
                    'performed_by' => auth()->user()->name,
                    'notes' => $instData['notes'] ?? null,
                ]);
                // Update instance condition according to maintenance result
                $instance->update([
                    'condition' => $instData['condition'],
                    'is_available' => in_array($instData['condition'], ['excellent','good','fair']),
                ]);
            }

            // No scheduling fields anymore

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
            'performed_by' => 'required|string|max:255',
            'performed_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
            'parts_used' => 'nullable|string|max:500',
        ]);

        // Map form fields to database fields
        $maintenanceData = [
            'maintenance_type' => $validated['maintenance_type'],
            'description' => $validated['description'],
            'maintenance_date' => $validated['performed_date'], // Map performed_date to maintenance_date
            'performed_by' => $validated['performed_by'],
            'notes' => $validated['notes'] ?? null,
            'parts_used' => $validated['parts_used'] ?? null,
        ];

        $maintenanceRecord->update($maintenanceData);

        // No schedule updating here anymore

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



    public function reports()
    {
        try {
            // Simple test first
            $totalRecords = MaintenanceRecord::count();
            $totalEquipment = Equipment::count();
            
            // Monthly maintenance costs - simplified
            $monthlyCosts = collect(); // Empty collection for now
            try {
                $monthlyCosts = MaintenanceRecord::selectRaw('YEAR(maintenance_date) as year, MONTH(maintenance_date) as month, SUM(cost) as total_cost')
                    ->whereNotNull('cost')
                    ->whereYear('maintenance_date', date('Y'))
                    ->groupBy('year', 'month')
                    ->orderBy('year')
                    ->orderBy('month')
                    ->get();
            } catch (\Exception $e) {
                \Log::error('Monthly costs query error: ' . $e->getMessage());
            }

            // Maintenance by type - simplified
            $maintenanceByType = collect(); // Empty collection for now
            try {
                $maintenanceByType = MaintenanceRecord::selectRaw('maintenance_type, COUNT(*) as count')
                    ->groupBy('maintenance_type')
                    ->get();
            } catch (\Exception $e) {
                \Log::error('Maintenance by type query error: ' . $e->getMessage());
            }

            // Equipment with most maintenance - simplified
            $equipmentMaintenance = collect(); // Empty collection for now
            try {
                $equipmentMaintenance = Equipment::with('category')
                    ->withCount('maintenanceRecords')
                    ->orderBy('maintenance_records_count', 'desc')
                    ->limit(10)
                    ->get();
            } catch (\Exception $e) {
                \Log::error('Equipment maintenance query error: ' . $e->getMessage());
            }

            // Average maintenance interval - simplified
            $avgInterval = 0;
            try {
                $avgInterval = Equipment::whereNotNull('maintenance_interval_days')
                    ->avg('maintenance_interval_days');
            } catch (\Exception $e) {
                \Log::error('Average interval query error: ' . $e->getMessage());
            }

            $viewPath = auth()->user()->isAdmin() ? 'admin.maintenance-management.reports' : 'manager.maintenance-management.reports';
            return view($viewPath, compact(
                'monthlyCosts', 
                'maintenanceByType', 
                'equipmentMaintenance', 
                'avgInterval',
                'totalRecords',
                'totalEquipment'
            ));
        } catch (\Exception $e) {
            \Log::error('Maintenance reports error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to load maintenance reports: ' . $e->getMessage()]);
        }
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

    public function generatePDF(Request $request)
    {
        try {
            // Get filters from request
            $filters = $request->only(['equipment', 'maintenance_type', 'date_from', 'date_to']);
            
            // Build query with filters
            $query = MaintenanceRecord::with('equipment.category');
            
            if ($request->filled('equipment')) {
                $query->whereHas('equipment', function($equipmentQuery) use ($request) {
                    $equipmentQuery->where('name', 'like', '%' . $request->equipment . '%');
                });
            }
            
            if ($request->filled('maintenance_type')) {
                $query->where('maintenance_type', $request->maintenance_type);
            }
            
            if ($request->filled('date_from')) {
                $query->where('maintenance_date', '>=', $request->date_from);
            }
            
            if ($request->filled('date_to')) {
                $query->where('maintenance_date', '<=', $request->date_to);
            }
            
            $maintenanceRecords = $query->latest('maintenance_date')->get();
            
            // Generate PDF
            $pdf = \App\Services\PDFService::generateMaintenanceReport($maintenanceRecords, $filters);
            
            $filename = 'maintenance_report_' . now()->format('Y-m-d_H-i-s') . '.pdf';
            
            return $pdf->download($filename);
        } catch (\Exception $e) {
            \Log::error('PDF Generation Error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to generate PDF: ' . $e->getMessage()]);
        }
    }
}
