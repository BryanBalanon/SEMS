<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * Add equipment to wishlist (increments popularity count)
     */
    public function add(Request $request, Equipment $equipment)
    {
        try {
            // Increment the wishlist count for this equipment
            Wishlist::incrementCount($equipment->id);
            
            return response()->json([
                'success' => true,
                'message' => 'Equipment added to wishlist',
                'wishlist_count' => Wishlist::getCount($equipment->id)
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add to wishlist'
            ], 500);
        }
    }

    /**
     * Get wishlist count for equipment
     */
    public function getCount(Equipment $equipment)
    {
        $count = Wishlist::getCount($equipment->id);
        
        return response()->json([
            'equipment_id' => $equipment->id,
            'wishlist_count' => $count
        ]);
    }
}
