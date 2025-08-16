<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function add(Request $request, Equipment $equipment)
    {
        try {
            // Increment wishlist count for popularity tracking
            $equipment->increment('wishlist_count');
            
            // If user is logged in, also create a wishlist record
            if (auth()->check()) {
                $user = auth()->user();
                $wishlist = \App\Models\Wishlist::firstOrCreate([
                    'user_id' => $user->id,
                    'equipment_id' => $equipment->id
                ]);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Added to wishlist successfully!',
                'wishlist_count' => $equipment->fresh()->wishlist_count
            ]);
        } catch (\Exception $e) {
            \Log::error('Wishlist error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error adding to wishlist: ' . $e->getMessage()
            ], 500);
        }
    }
}
