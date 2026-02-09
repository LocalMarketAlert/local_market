<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Commodity;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $query = Commodity::with(['category', 'prices.market']);

        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('commodity_name', 'like', '%' . $request->search . '%');
        }
        
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                default:
                     $query->orderBy('created_at', 'desc');
            }
        } else {
             $query->orderBy('created_at', 'desc');
        }

        $products = $query->get();

        return view('users.products', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'productName' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'productPrice' => 'required|numeric|min:0',
            'category' => 'required|exists:categories,category_id', 
        ]);

        $commodity = Commodity::create([
            'commodity_name' => $request->productName,
            'location' => $request->location,
            'category_id' => $request->category,
            'unit' => 'kg',
        ]);
        
        $commodity->prices()->create([
             'price' => $request->productPrice,
             'date' => now(),
             'price_type' => 'retail',
             'currency' => 'EGP',
        ]);

        return redirect()->back()->with('success', 'Product added successfully!');
    }
}
