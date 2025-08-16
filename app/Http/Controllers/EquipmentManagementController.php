<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\EquipmentCategory;
use App\Models\MaintenanceRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class EquipmentManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('can:manager');
    }

    public function index(Request $request)
    {
        $query = Equipment::with(['category', 'images']);

        // Apply filters
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('brand', 'like', '%' . $request->search . '%')
                  ->orWhere('serial_number', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            switch ($request->status) {
                case 'available':
                    $query->where('quantity_available', '>', 0);
                    break;
                case 'unavailable':
                    $query->where('quantity_available', 0);
                    break;
                case 'maintenance':
                    $query->where('next_maintenance_date', '<=', now());
                    break;
            }
        }

        if ($request->filled('availability')) {
            if ($request->availability === 'available') {
                $query->where('quantity_available', '>', 0);
            } elseif ($request->availability === 'unavailable') {
                $query->where('quantity_available', 0);
            }
        }

        $equipment = $query->orderBy('name')->paginate(15);
        $categories = EquipmentCategory::orderBy('name')->get();

        $viewPath = auth()->user()->isAdmin() ? 'admin.equipment-management.index' : 'manager.equipment-management.index';
        return view($viewPath, compact('equipment', 'categories'));
    }

    public function create(Request $request)
    {
        $categories = EquipmentCategory::orderBy('name')->get();
        $selectedCategory = $request->get('category');
        $viewPath = auth()->user()->isAdmin() ? 'admin.equipment-management.create' : 'manager.equipment-management.create';
        return view($viewPath, compact('categories', 'selectedCategory'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255|unique:equipment',
            'category_id' => 'required|exists:equipment_categories,id',
            'description' => 'nullable|string|max:1000',
            'quantity_total' => 'required|integer|min:1',
            'quantity_available' => 'required|integer|min:0|lte:quantity_total',
            'condition' => 'required|in:excellent,good,fair,needs_repair,damaged,lost',
            'location' => 'nullable|string|max:255',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'next_maintenance_date' => 'nullable|date|after_or_equal:today',
            'maintenance_interval_days' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'Equipment name is required.',
            'name.max' => 'Equipment name cannot exceed 255 characters.',
            'brand.max' => 'Brand name cannot exceed 255 characters.',
            'serial_number.unique' => 'This serial number is already in use.',
            'serial_number.max' => 'Serial number cannot exceed 255 characters.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category is invalid.',
            'description.max' => 'Description cannot exceed 1000 characters.',
            'quantity_total.required' => 'Total quantity is required.',
            'quantity_total.integer' => 'Total quantity must be a whole number.',
            'quantity_total.min' => 'Total quantity must be at least 1.',
            'quantity_available.required' => 'Available quantity is required.',
            'quantity_available.integer' => 'Available quantity must be a whole number.',
            'quantity_available.min' => 'Available quantity cannot be negative.',
            'quantity_available.lte' => 'Available quantity cannot exceed total quantity.',
            'location.max' => 'Location cannot exceed 255 characters.',
            'purchase_date.date' => 'Purchase date must be a valid date.',
            'purchase_price.numeric' => 'Purchase price must be a valid number.',
            'purchase_price.min' => 'Purchase price cannot be negative.',
            'next_maintenance_date.date' => 'Next maintenance date must be a valid date.',
            'next_maintenance_date.after_or_equal' => 'Next maintenance date must be today or in the future.',
            'maintenance_interval_days.integer' => 'Maintenance interval must be a whole number.',
            'maintenance_interval_days.min' => 'Maintenance interval must be at least 1 day.',
            'images.*.image' => 'Uploaded files must be images.',
            'images.*.mimes' => 'Images must be in JPEG, PNG, JPG, or GIF format.',
            'images.*.max' => 'Each image must be smaller than 2MB.',
        ]);

        DB::beginTransaction();
        try {
            $validated['created_by'] = auth()->id();
            $equipment = Equipment::create($validated);

            // Handle image uploads
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('equipment', 'public');
                    $equipment->images()->create(['image_path' => $path]);
                }
            }

            DB::commit();

            return redirect()->route('equipment-management.index')
                ->with('success', 'Equipment created successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to create equipment: ' . $e->getMessage()]);
        }
    }

    public function show(Equipment $equipment)
    {
        $equipment->load(['category', 'images', 'maintenanceRecords']);
        $maintenanceRecords = $equipment->maintenanceRecords()->latest()->paginate(10);
        
        $viewPath = auth()->user()->isAdmin() ? 'admin.equipment-management.show' : 'manager.equipment-management.show';
        return view($viewPath, compact('equipment', 'maintenanceRecords'));
    }

    public function edit(Equipment $equipment)
    {
        $categories = EquipmentCategory::orderBy('name')->get();
        $viewPath = auth()->user()->isAdmin() ? 'admin.equipment-management.edit' : 'manager.equipment-management.edit';
        return view($viewPath, compact('equipment', 'categories'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        // Debug: Log the request data
        \Log::info('Equipment update request', [
            'equipment_id' => $equipment->id,
            'request_data' => $request->all()
        ]);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255|unique:equipment,serial_number,' . $equipment->id,
            'category_id' => 'required|exists:equipment_categories,id',
            'description' => 'nullable|string|max:1000',
            'quantity_total' => 'required|integer|min:1',
            'quantity_available' => 'required|integer|min:0|lte:quantity_total',
            'condition' => 'required|in:excellent,good,fair,needs_repair,damaged,lost',
            'location' => 'nullable|string|max:255',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'next_maintenance_date' => 'nullable|date',
            'maintenance_interval_days' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'Equipment name is required.',
            'name.max' => 'Equipment name cannot exceed 255 characters.',
            'brand.max' => 'Brand name cannot exceed 255 characters.',
            'serial_number.unique' => 'This serial number is already in use.',
            'serial_number.max' => 'Serial number cannot exceed 255 characters.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category is invalid.',
            'description.max' => 'Description cannot exceed 1000 characters.',
            'quantity_total.required' => 'Total quantity is required.',
            'quantity_total.integer' => 'Total quantity must be a whole number.',
            'quantity_total.min' => 'Total quantity must be at least 1.',
            'quantity_available.required' => 'Available quantity is required.',
            'quantity_available.integer' => 'Available quantity must be a whole number.',
            'quantity_available.min' => 'Available quantity cannot be negative.',
            'quantity_available.lte' => 'Available quantity cannot exceed total quantity.',
            'location.max' => 'Location cannot exceed 255 characters.',
            'purchase_date.date' => 'Purchase date must be a valid date.',
            'purchase_price.numeric' => 'Purchase price must be a valid number.',
            'purchase_price.min' => 'Purchase price cannot be negative.',
            'next_maintenance_date.date' => 'Next maintenance date must be a valid date.',
            'maintenance_interval_days.integer' => 'Maintenance interval must be a whole number.',
            'maintenance_interval_days.min' => 'Maintenance interval must be at least 1 day.',
            'images.*.image' => 'Uploaded files must be images.',
            'images.*.mimes' => 'Images must be in JPEG, PNG, JPG, or GIF format.',
            'images.*.max' => 'Each image must be smaller than 2MB.',
        ]);

        DB::beginTransaction();
        try {
            // Handle checkbox fields
            $validated['is_active'] = $request->has('is_active');
            
            $equipment->update($validated);

            // Handle image uploads
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('equipment', 'public');
                    $equipment->images()->create(['image_path' => $path]);
                }
            }

            DB::commit();

            \Log::info('Equipment updated successfully', ['equipment_id' => $equipment->id]);
            
            return redirect()->route('equipment-management.show', $equipment)
                ->with('success', 'Equipment updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Equipment update failed', [
                'equipment_id' => $equipment->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withErrors(['error' => 'Failed to update equipment: ' . $e->getMessage()]);
        }
    }

    public function destroy(Equipment $equipment)
    {
        // Check if equipment has active reservations
        if ($equipment->reservationItems()->whereHas('reservation', function ($q) {
            $q->whereIn('status', ['pending', 'approved', 'picked_up']);
        })->exists()) {
            return back()->withErrors(['error' => 'Cannot delete equipment with active reservations']);
        }

        // Delete associated images
        foreach ($equipment->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        $equipment->delete();

        return redirect()->route('equipment-management.index')
            ->with('success', 'Equipment deleted successfully');
    }

    public function maintenance(Equipment $equipment)
    {
        $maintenanceRecords = $equipment->maintenanceRecords()->latest()->paginate(15);
        $viewPath = auth()->user()->isAdmin() ? 'admin.equipment-management.maintenance' : 'manager.equipment-management.maintenance';
        return view($viewPath, compact('equipment', 'maintenanceRecords'));
    }

    public function addMaintenanceRecord(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'maintenance_type' => 'required|in:routine,repair,upgrade,inspection',
            'description' => 'required|string|max:1000',
            'cost' => 'nullable|numeric|min:0',
            'performed_by' => 'required|string|max:255',
            'performed_date' => 'required|date|before_or_equal:today',
            'next_maintenance_date' => 'nullable|date|after:performed_date',
            'notes' => 'nullable|string|max:1000',
        ], [
            'maintenance_type.required' => 'Maintenance type is required.',
            'maintenance_type.in' => 'Maintenance type must be routine, repair, upgrade, or inspection.',
            'description.required' => 'Maintenance description is required.',
            'description.max' => 'Description cannot exceed 1000 characters.',
            'cost.numeric' => 'Cost must be a valid number.',
            'cost.min' => 'Cost cannot be negative.',
            'performed_by.required' => 'Technician name is required.',
            'performed_by.max' => 'Technician name cannot exceed 255 characters.',
            'performed_date.required' => 'Performed date is required.',
            'performed_date.date' => 'Performed date must be a valid date.',
            'performed_date.before_or_equal' => 'Performed date cannot be in the future.',
            'next_maintenance_date.date' => 'Next maintenance date must be a valid date.',
            'next_maintenance_date.after' => 'Next maintenance date must be after the performed date.',
            'notes.max' => 'Notes cannot exceed 1000 characters.',
        ]);

        $maintenanceRecord = $equipment->maintenanceRecords()->create($validated);

        // Update equipment's next maintenance date if provided
        if ($request->filled('next_maintenance_date')) {
            $equipment->update(['next_maintenance_date' => $request->next_maintenance_date]);
        }

        return redirect()->route('equipment-management.maintenance', $equipment)
            ->with('success', 'Maintenance record added successfully');
    }

    public function deleteImage($equipmentId, $imageId)
    {
        $equipment = Equipment::findOrFail($equipmentId);
        $image = $equipment->images()->findOrFail($imageId);

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Image deleted successfully');
    }
}
