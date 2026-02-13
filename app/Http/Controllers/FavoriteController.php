<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Commodity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $favorites = Favorite::where('user_id', $userId)
                             ->with(['commodity.category', 'commodity.prices.market'])
                             ->get()
                             ->pluck('commodity'); // Get the commodities, not the pivot rows

        // Transform if needed (similar to ProductController logic to get prices)
        // Since we are returning commodities, we can reuse logic or rely on view logic.
        // Let's ensure prices are attached.
        
        return view('users.favorites', compact('favorites'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'commodity_id' => 'required|exists:commodities,commodity_id'
        ]);

        $userId = Auth::id();
        $commodityId = $request->commodity_id;

        $favorite = Favorite::where('user_id', $userId)
                            ->where('commodity_id', $commodityId)
                            ->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json(['success' => true, 'is_favorite' => false, 'message' => 'Removed from favorites']);
        } else {
            Favorite::create([
                'user_id' => $userId,
                'commodity_id' => $commodityId
            ]);
            return response()->json(['success' => true, 'is_favorite' => true, 'message' => 'Added to favorites']);
        }
    }
}
