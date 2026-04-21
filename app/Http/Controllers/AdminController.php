<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Commodity;
use App\Models\Category;
use App\Models\Price;

class AdminController extends Controller
{
    public function index()
    {
        // Overview stats
        $vendorCount = User::where('type', 'vendor')->count();
        $userCount = User::count(); 
        $productCount = Commodity::count();
        $categoryCount = Category::count();
        $recentProducts = Commodity::with(['user', 'category'])->latest()->take(8)->get();
        $recentProducts->each(function ($commodity) {
            $latestPrice = Price::where('commodity_id', $commodity->commodity_id)->where('status', 'approved')->latest('date')->first();
            $commodity->price_amount = $latestPrice ? $latestPrice->price : 0;
        });

        // Manage Vendors: active/inactive status needed
        $vendors = User::where('type', 'vendor')->withCount('products')->get();

        // Manage Products: all products with vendor info
        $allProducts = Commodity::with(['user', 'category'])->latest()->get();
        $allProducts->each(function ($commodity) {
            $latestPrice = Price::where('commodity_id', $commodity->commodity_id)->where('status', 'approved')->latest('date')->first();
            $commodity->price_amount = $latestPrice ? $latestPrice->price : 0;
        });

        // Manage Categories: with product counts
        $categories = Category::withCount('commodities')->get();

        // Manage Pending Prices
        $pendingPrices = Price::with(['commodity', 'user', 'market'])->where('status', 'pending')->latest('date')->get();

        return view('admin.dashboard', compact(
            'vendorCount', 'userCount', 'productCount', 'categoryCount', 
            'recentProducts', 'vendors', 'allProducts', 'categories', 'pendingPrices'
        ));
    }

    public function toggleVendorStatus($id)
    {
        $user = User::findOrFail($id);
        if ($user->type === 'vendor') {
            $user->is_active = !$user->is_active;
            $user->save();
            return response()->json(['success' => true, 'is_active' => $user->is_active]);
        }
        return response()->json(['success' => false, 'message' => 'Not a vendor'], 400);
    }

    public function deleteProduct($id)
    {
        $product = Commodity::findOrFail($id);
        $product->delete();
        return response()->json(['success' => true]);
    }

    public function updatePriceRange(Request $request, $id)
    {
        $request->validate([
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0|gte:min_price'
        ]);

        $product = Commodity::findOrFail($id);
        $product->min_price = $request->min_price;
        $product->max_price = $request->max_price;
        $product->save();

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'min_price' => $product->min_price, 'max_price' => $product->max_price]);
        }

        return redirect()->back()->with('success', 'Price range updated successfully.');
    }

    public function approvePrice($id)
    {
        $price = Price::findOrFail($id);
        $price->status = 'approved';
        $price->save();
        
        // Notify user about price alert? 
        $alerts = \App\Models\PriceAlert::with('user')
            ->where('commodity_id', $price->commodity_id)
            ->where('target_price', '>=', $price->price)
            ->get();

        foreach ($alerts as $alert) {
            if ($alert->user) {
                $alert->user->notify(new \App\Notifications\PriceDrop($price->commodity, $price->price));
            }
        }

        return response()->json(['success' => true]);
    }

    public function rejectPrice($id)
    {
        $price = Price::findOrFail($id);
        $price->status = 'rejected';
        $price->save();
        return response()->json(['success' => true]);
    }
}
