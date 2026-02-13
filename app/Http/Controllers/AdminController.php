<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Commodity;
use App\Models\Category;

class AdminController extends Controller
{
    public function index()
    {
        // Overview stats
        $vendorCount = User::where('type', 'vendor')->count();
        $userCount = User::count(); 
        $productCount = Commodity::count();
        $categoryCount = Category::count();
        $recentProducts = Commodity::with('user')->latest()->take(8)->get();

        // Manage Vendors: active/inactive status needed
        $vendors = User::where('type', 'vendor')->withCount('products')->get();

        // Manage Products: all products with vendor info
        $allProducts = Commodity::with('user', 'category')->latest()->get();

        // Manage Categories: with product counts
        $categories = Category::withCount('commodities')->get();

        return view('admin.dashboard', compact(
            'vendorCount', 'userCount', 'productCount', 'categoryCount', 
            'recentProducts', 'vendors', 'allProducts', 'categories'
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
}
