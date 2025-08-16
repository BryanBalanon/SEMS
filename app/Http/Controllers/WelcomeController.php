<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipment::with('category', 'images')
            ->where('is_active', true);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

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

        $equipment = $query->orderBy('created_at', 'desc')->paginate(12);
        return view('welcome', compact('equipment'));
    }
}
