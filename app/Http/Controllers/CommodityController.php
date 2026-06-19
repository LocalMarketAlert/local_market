<?php

namespace App\Http\Controllers;

use App\Models\Commodity;
use App\Models\Category;
use Illuminate\Http\Request;

class CommodityController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->type === 'vendor') {
            abort(403, 'Unauthorized action.');
        }

        $query = Commodity::with([
            'category', 
            'prices' => function($q) {
                $q->where('status', 'approved')->with('market');
            }
        ])->whereHas('prices', function($q) {
            $q->where('status', 'approved');
        });

        if ($request->has('category') && $request->category != 'all') {
             $categoryId = $request->category;
             $query->where('category_id', $categoryId);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('commodity_name', 'like', '%' . $request->search . '%');
        }

        $allCommodities = $query->orderBy('created_at', 'desc')->get();

        // Group by commodity name and calculate stats over all approved prices
        $groupedCommodities = $allCommodities->groupBy(function($item) {
            return strtolower(trim($item->commodity_name));
        })->map(function ($group) {
            // Get all approved prices for all commodities in the group
            $prices = $group->flatMap(function($commodity) {
                return $commodity->prices->pluck('price');
            })->filter(function($val) { return $val > 0; });
            
            $minPrice = $prices->min() ?? 0;
            $maxPrice = $prices->max() ?? 0;
            $avgPrice = $prices->avg() ?? 0;
            $offersCount = $prices->count();
            
            // Use the first item for representative data (image, category, name)
            $representative = $group->first();

            return (object) [
                'commodity_name' => $representative->commodity_name, // Keep original casing of first item
                'category_name' => $representative->category->category_name ?? 'Uncategorized',
                'image' => $group->pluck('image')->first(function($img) { return !empty($img); }), // Find first non-empty image
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'avg_price' => round($avgPrice, 2),
                'offers_count' => $offersCount,
                'commodity_id' => $representative->commodity_id // Needed for favorite logic if we keep it, though favorite is per-item
            ];
        });

        $categories = Category::all();

        return view('users.commodities', compact('groupedCommodities', 'categories'));
    }
}
