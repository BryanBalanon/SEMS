<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\EquipmentCategory;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Equipment::with('category', 'images')
                ->where('is_active', true);

            // Search functionality
            if ($request->filled('search')) {
                $searchTerm = $request->search;
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'like', '%' . $searchTerm . '%')
                      ->orWhere('description', 'like', '%' . $searchTerm . '%')
                      ->orWhere('brand', 'like', '%' . $searchTerm . '%')
                      ->orWhere('model', 'like', '%' . $searchTerm . '%')
                      ->orWhereHas('category', function($categoryQuery) use ($searchTerm) {
                          $categoryQuery->where('name', 'like', '%' . $searchTerm . '%');
                      });
                });
            }

            // Category filter
            if ($request->filled('category')) {
                $query->where('category_id', $request->category);
            }

            // Availability filter
            if ($request->filled('availability')) {
                switch ($request->availability) {
                    case 'available':
                        $query->where('quantity_available', '>', 0);
                        break;
                    case 'limited':
                        $query->where('quantity_available', '>', 0)->where('quantity_available', '<=', 5);
                        break;
                    case 'unavailable':
                        $query->where('quantity_available', 0);
                        break;
                }
            }

            // Condition filter
            if ($request->filled('condition')) {
                $query->where('condition', $request->condition);
            }

            $equipment = $query->orderBy('created_at', 'desc')->paginate(12);
            $categories = EquipmentCategory::where('is_active', true)->get();

            return view('welcome', compact('equipment', 'categories'));
            
        } catch (\Exception $e) {
            \Log::error('Error in welcome page: ' . $e->getMessage());
            return view('welcome', [
                'equipment' => collect([]),
                'categories' => EquipmentCategory::where('is_active', true)->get(),
                'error' => 'Unable to load equipment. Please try again.'
            ]);
        }
    }
}
