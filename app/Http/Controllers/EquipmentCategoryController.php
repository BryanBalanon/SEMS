<?php

namespace App\Http\Controllers;

use App\Models\EquipmentCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EquipmentCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('can:manager');
    }

    public function index()
    {
        $categories = EquipmentCategory::withCount('equipment')
            ->orderBy('name')
            ->paginate(15);

        $viewPath = auth()->user()->isAdmin() ? 'admin.equipment-categories.index' : 'manager.equipment-categories.index';
        return view($viewPath, compact('categories'));
    }

    public function create()
    {
        $viewPath = auth()->user()->isAdmin() ? 'admin.equipment-categories.create' : 'manager.equipment-categories.create';
        return view($viewPath);
    }

    public function show(EquipmentCategory $category)
    {
        $category->load(['equipment' => function ($query) {
            $query->orderBy('name');
        }]);
        
        $viewPath = auth()->user()->isAdmin() ? 'admin.equipment-categories.show' : 'manager.equipment-categories.show';
        return view($viewPath, compact('category'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:equipment_categories',
            'description' => 'nullable|string|max:1000',
        ]);

        EquipmentCategory::create($validated);

        return redirect()->route('equipment-categories.index')
            ->with('success', 'Equipment category created successfully');
    }

    public function edit(EquipmentCategory $category)
    {
        $viewPath = auth()->user()->isAdmin() ? 'admin.equipment-categories.edit' : 'manager.equipment-categories.edit';
        return view($viewPath, compact('category'));
    }

    public function update(Request $request, EquipmentCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:equipment_categories,name,' . $category->id,
            'description' => 'nullable|string|max:1000',
        ]);

        $category->update($validated);

        return redirect()->route('equipment-categories.index')
            ->with('success', 'Equipment category updated successfully');
    }

    public function destroy(EquipmentCategory $category)
    {
        // Check if category has equipment
        if ($category->equipment()->count() > 0) {
            return back()->withErrors(['error' => 'Cannot delete category with existing equipment']);
        }

        $category->delete();

        return redirect()->route('equipment-categories.index')
            ->with('success', 'Equipment category deleted successfully');
    }
}
