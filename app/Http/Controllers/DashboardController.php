<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Commodity;
use App\Models\Favorite;
use App\Models\Price;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Statistics
        $totalProducts = Commodity::count();
        $totalFavorites = Favorite::where('user_id', $userId)->count();
        
        // Top Category
        $topCategoryRow = Commodity::select('category_id')
            ->selectRaw('count(*) as count')
            ->groupBy('category_id')
            ->orderByDesc('count')
            ->first();
            
        $topCategory = '-';
        if ($topCategoryRow && $topCategoryRow->category) {
            $topCategory = $topCategoryRow->category->category_name;
        }

        // Avg Price (simplistic average of all recorded prices for now, or latest prices)
        // detailed: get latest price for each commodity, then avg. 
        // For efficiency/demo: just avg of 'prices' table or 'price' column if cached.
        // Let's try to be slightly accurate: Average of the *latest* price of each commodity.
        $commodities = Commodity::with('prices')->get();
        $totalPrice = 0;
        $countWithPrice = 0;
        foreach ($commodities as $c) {
            $latest = $c->prices->sortByDesc('date')->first();
            if ($latest) {
                $totalPrice += $latest->price;
                $countWithPrice++;
            }
        }
        $avgPrice = $countWithPrice > 0 ? round($totalPrice / $countWithPrice, 2) : 0;

        // Recent Products
        $recentProducts = Commodity::with(['category', 'prices.market'])
            ->latest() // Order by created_at desc
            ->take(6)
            ->get();

        // Transform recent products for easier view consumption (similar to ProductController)
        $recentProducts->transform(function ($product) use ($userId) {
            $latestPrice = $product->prices->sortByDesc('date')->first();
            $product->price_amount = $latestPrice ? $latestPrice->price : 'N/A';
            $product->market_name = $latestPrice && $latestPrice->market ? $latestPrice->market->market_name : $product->location;
            // Check favorite status efficiently? Or just let view handle it if we passed list?
            // For now, let's just do a quick check or eager load if possible.
            // But Favorite is distinct.
            $product->is_favorited = Favorite::where('user_id', $userId)->where('commodity_id', $product->commodity_id)->exists();
            return $product;
        });

        return view('dashboard', compact('totalProducts', 'totalFavorites', 'topCategory', 'avgPrice', 'recentProducts'));
    }
}
