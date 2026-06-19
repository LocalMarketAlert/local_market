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

        $isVendor = Auth::user()->type === 'vendor';

        // Statistics
        $totalProducts = Commodity::when($isVendor, function ($q) use ($userId) {
            return $q->whereHas('prices', function ($subQ) use ($userId) {
                $subQ->where('user_id', $userId)->where('status', 'approved');
            });
        }, function ($q) {
            return $q->whereHas('prices', function ($subQ) {
                $subQ->where('status', 'approved');
            });
        })->count();

        $totalFavorites = Favorite::where('user_id', $userId)->count();

        // Top Category
        $topCategoryRow = Commodity::select('category_id')
            ->when($isVendor, function ($q) use ($userId) {
                return $q->whereHas('prices', function ($subQ) use ($userId) {
                    $subQ->where('user_id', $userId); });
            })
            ->selectRaw('count(*) as count')
            ->groupBy('category_id')
            ->orderByDesc('count')
            ->first();

        $topCategory = '-';
        if ($topCategoryRow && $topCategoryRow->category) {
            $topCategory = $topCategoryRow->category->category_name;
        }

        $priceUpdates7Days = 0;
        if ($isVendor) {
            $priceUpdates7Days = Price::where('user_id', $userId)
                ->where('date', '>=', now()->subDays(7)->toDateString())
                ->count();
        }

        // Recent Products
        $recentProducts = Commodity::with([
            'category',
            'prices' => function ($q) use ($isVendor, $userId) {
                if (!$isVendor) {
                    $q->where('status', 'approved');
                } else {
                    $q->where('user_id', $userId);
                }
                $q->with('market');
            }
        ])
        ->when($isVendor, function ($q) use ($userId) {
            return $q->whereHas('prices', function ($subQ) use ($userId) {
                $subQ->where('user_id', $userId);
            });
        }, function ($q) {
            return $q->whereHas('prices', function ($subQ) {
                $subQ->where('status', 'approved');
            });
        })
        ->latest() // Order by created_at desc
        ->take(6)
        ->get();

        // Transform recent products for easier view consumption (similar to ProductController)
        $recentProducts->transform(function ($product) use ($userId) {
            $latestPrice = $product->prices->sortByDesc('date')->first();
            $product->price_id = $latestPrice ? $latestPrice->price_id : 'N/A';
            $product->price_amount = $latestPrice ? $latestPrice->price : 'N/A';
            $product->price_status = $latestPrice ? $latestPrice->status : 'approved';
            $product->market_name = $latestPrice && $latestPrice->market ? $latestPrice->market->market_name : $product->location;
            // Check favorite status efficiently? Or just let view handle it if we passed list?
            // For now, let's just do a quick check or eager load if possible.
            // But Favorite is distinct.
            $product->is_favorited = Favorite::where('user_id', $userId)->where('commodity_id', $product->commodity_id)->exists();
            return $product;
        });

        return view('dashboard', compact('totalProducts', 'totalFavorites', 'topCategory', 'priceUpdates7Days', 'recentProducts'));
    }
}
