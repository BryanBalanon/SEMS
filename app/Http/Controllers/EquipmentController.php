<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\EquipmentCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\EquipmentInstance;

class EquipmentController extends Controller
{
    public function index()
    {
        // Redirect to welcome page for equipment listing
        return redirect()->route('welcome');
    }

    public function show(Equipment $equipment)
    {
        return view('user.equipment.show', compact('equipment'));
    }

    public function create()
    {
        $this->authorize('create', Equipment::class);
        
        $categories = EquipmentCategory::where('is_active', true)->get();
        return view('user.equipment.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Equipment::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:equipment_categories,id',
            'description' => 'nullable|string',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            // serial_number removed from system
            'quantity_total' => 'required|integer|min:0',
            'condition' => 'required|in:excellent,good,fair,needs_repair,damaged,lost',
            'location' => 'nullable|string|max:255',
            'purchase_price' => 'nullable|numeric|min:0',
            'purchase_date' => 'nullable|date',
            'images.*' => 'nullable|image|max:2048',
        ]);

        $validated['quantity_available'] = $validated['quantity_total'];
        $validated['created_by'] = Auth::id();

        $equipment = Equipment::create($validated);

        // Auto-generate instance records per quantity_total
        if ($equipment->quantity_total > 0) {
            for ($i = 0; $i < $equipment->quantity_total; $i++) {
                EquipmentInstance::create([
                    'equipment_id' => $equipment->id,
                    'instance_code' => EquipmentInstance::generateInstanceCode($equipment),
                    'condition' => $equipment->condition,
                    'is_available' => true,
                    'is_active' => true,
                    'location' => $equipment->location,
                ]);
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('equipment_images', 'public');
                $equipment->images()->create([
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        return redirect()->route('equipment.show', $equipment)
            ->with('success', 'Equipment added successfully!');
    }

    public function edit(Equipment $equipment)
    {
        $this->authorize('update', $equipment);
        
        $categories = EquipmentCategory::where('is_active', true)->get();
        return view('user.equipment.edit', compact('equipment', 'categories'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        $this->authorize('update', $equipment);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:equipment_categories,id',
            'description' => 'nullable|string',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            // serial_number removed from system
            'condition' => 'required|in:excellent,good,fair,needs_repair,damaged,lost',
            'location' => 'nullable|string|max:255',
            'purchase_price' => 'nullable|numeric|min:0',
            'purchase_date' => 'nullable|date',
            'images.*' => 'nullable|image|max:2048',
        ]);

        $equipment->update($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('equipment_images', 'public');
                $equipment->images()->create([
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        return redirect()->route('equipment.show', $equipment)
            ->with('success', 'Equipment updated successfully!');
    }

    public function destroy(Equipment $equipment)
    {
        $this->authorize('delete', $equipment);
        
        $equipment->delete();
        return redirect()->route('equipment.index')
            ->with('success', 'Equipment deleted successfully!');
    }

    public function search(Request $request)
    {
        // Redirect unavailable equipment searches to welcome page with filtering
        if ($request->filled('availability') && $request->availability === 'unavailable') {
            return redirect()->route('welcome', ['availability' => 'unavailable']);
        }
        
        // For other searches, redirect to welcome page with search parameters
        $params = $request->only(['search', 'category', 'availability']);
        return redirect()->route('welcome', $params);
    }

}

