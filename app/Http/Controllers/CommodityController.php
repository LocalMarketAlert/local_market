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

        // Process prices for all commodities first
        $allCommodities->transform(function ($commodity) {
             $latestPrice = $commodity->prices->sortByDesc('date')->first();
             $commodity->price_amount = $latestPrice ? $latestPrice->price : 0; // Use 0 for math if N/A
             return $commodity;
        });

        // Group by commodity name
        $groupedCommodities = $allCommodities->groupBy(function($item) {
            return strtolower(trim($item->commodity_name));
        })->map(function ($group) {
            // Calculate stats for the group
            $prices = $group->pluck('price_amount')->filter(function($val) { return $val > 0; });
            
            $minPrice = $prices->min() ?? 0;
            $maxPrice = $prices->max() ?? 0;
            $avgPrice = $prices->avg() ?? 0;
            
            // Use the first item for representative data (image, category, name)
            $representative = $group->first();

            return (object) [
                'commodity_name' => $representative->commodity_name, // Keep original casing of first item
                'category_name' => $representative->category->category_name ?? 'Uncategorized',
                'image' => $group->pluck('image')->first(function($img) { return !empty($img); }), // Find first non-empty image
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'avg_price' => round($avgPrice, 2),
                'offers_count' => $group->count(),
                'commodity_id' => $representative->commodity_id // Needed for favorite logic if we keep it, though favorite is per-item
            ];
        });

        $categories = Category::all();

        return view('users.commodities', compact('groupedCommodities', 'categories'));
    }
}
