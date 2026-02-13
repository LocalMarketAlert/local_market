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

        // Filter by Price Range (using latest price)
        if ($request->has('min_price') || $request->has('max_price')) {
             $query->whereHas('prices', function($q) use ($request) {
                 if ($request->has('min_price')) {
                     $q->where('price', '>=', $request->min_price);
                 }
                 if ($request->has('max_price')) {
                     $q->where('price', '<=', $request->max_price);
                 }
             });
        }
        
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'price_asc':
                    $query->select('commodities.*')
                          ->join('prices', 'commodities.commodity_id', '=', 'prices.commodity_id')
                          ->orderBy('prices.price', 'asc');
                    break;
                case 'price_desc':
                    $query->select('commodities.*')
                          ->join('prices', 'commodities.commodity_id', '=', 'prices.commodity_id')
                          ->orderBy('prices.price', 'desc');
                    break;
                default:
                     $query->orderBy('created_at', 'desc');
            }
        } else {
             $query->orderBy('created_at', 'desc');
        }

        $products = $query->get();

        if ($request->wantsJson()) {
            $userId = \Illuminate\Support\Facades\Auth::id();
            $favorites = \App\Models\Favorite::where('user_id', $userId)->pluck('commodity_id')->toArray();

            $products->transform(function ($product) use ($favorites) {
                $latestPrice = $product->prices->sortByDesc('date')->first();
                $product->price_amount = $latestPrice ? $latestPrice->price : 'N/A';
                $product->market_name = $latestPrice && $latestPrice->market ? $latestPrice->market->market_name : $product->location;
                $product->category_name = $product->category->category_name ?? '';
                $product->is_favorited = in_array($product->commodity_id, $favorites);
                return $product;
            });
            return response()->json(['products' => $products]);
        }

        return view('users.products', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Commodity::with(['category', 'prices.market', 'user', 'reviews.user'])->findOrFail($id);
        
        $latestPrice = $product->prices->sortByDesc('date')->first();
        $product->price_amount = $latestPrice ? $latestPrice->price : 'N/A';
        $product->market_name = $latestPrice && $latestPrice->market ? $latestPrice->market->market_name : $product->location;
        $product->is_favorited = \App\Models\Favorite::where('user_id', \Illuminate\Support\Facades\Auth::id())
                                    ->where('commodity_id', $id)
                                    ->exists();
                                    
        $categories = Category::all();

        return view('users.productdetails', compact('product', 'categories'));
    }

    public function store(Request $request)
    {
        try {
            if (\Illuminate\Support\Facades\Auth::user()->type === 'vendor' && !\Illuminate\Support\Facades\Auth::user()->is_active) {
                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'Your account is inactive. You cannot add products.'], 403);
                }
                return redirect()->back()->with('error', 'Your account is inactive. You cannot add products.');
            }

            $request->validate([
                'productName' => 'required|string|max:255',
                'location' => 'required|string|max:255',
                'productPrice' => 'required|numeric|min:0',
                'category' => 'required|exists:categories,category_id',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 'public');
            }

            $commodity = Commodity::create([
                'commodity_name' => $request->productName,
                'location' => $request->location,
                'category_id' => $request->category,
                'unit' => 'kg',
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'image' => $imagePath
            ]);
            
            $market = \App\Models\Market::firstOrCreate(
                ['market_name' => 'Main Market'],
                ['market_name' => 'Main Market']
            );

            $commodity->prices()->create([
                 'price' => $request->productPrice,
                 'date' => now(),
                 'price_type' => 'retail',
                 'currency' => 'EGP',
                 'market_id' => $market->market_id,
                 'usd_price' => 0,
            ]);

            if ($request->wantsJson()) {
                // Return the complete product object for frontend rendering
                $commodity->load(['category', 'prices.market']);
                $latestPrice = $commodity->prices->first();
                $commodity->price_amount = $latestPrice ? $latestPrice->price : 'N/A';
                $commodity->market_name = 'Main Market'; // Since we just created it
                $commodity->category_name = $commodity->category->category_name ?? '';
                
                return response()->json(['success' => true, 'product' => $commodity, 'message' => 'Product added successfully!']);
            }

            return redirect()->back()->with('success', 'Product added successfully!');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Error adding product.');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            if (\Illuminate\Support\Facades\Auth::user()->type === 'vendor' && !\Illuminate\Support\Facades\Auth::user()->is_active) {
                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'Your account is inactive. You cannot edit products.'], 403);
                }
                return redirect()->back()->with('error', 'Your account is inactive. You cannot edit products.');
            }

            $commodity = Commodity::findOrFail($id);

            if ($commodity->user_id !== \Illuminate\Support\Facades\Auth::id()) {
                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
                }
                return redirect()->back()->with('error', 'Unauthorized action.');
            }

            $request->validate([
                'productName' => 'required|string|max:255',
                'location' => 'required|string|max:255',
                'productPrice' => 'required|numeric|min:0',
                'category' => 'required|exists:categories,category_id', 
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            $data = [
                'commodity_name' => $request->productName,
                'location' => $request->location,
                'category_id' => $request->category,
            ];

            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($commodity->image) {
                     \Illuminate\Support\Facades\Storage::disk('public')->delete($commodity->image);
                }
                $data['image'] = $request->file('image')->store('products', 'public');
            }

            $commodity->update($data);

            // Update latest price or create new price record if price history is important
            // For simplicity, updating the latest price here
            $latestPrice = $commodity->prices()->latest('date')->first();
            if ($latestPrice) {
                $latestPrice->update(['price' => $request->productPrice]);
            } else {
                 // Create if missing
                $market = \App\Models\Market::firstOrCreate(['market_name' => 'Main Market']);
                $commodity->prices()->create([
                     'price' => $request->productPrice,
                     'date' => now(),
                     'price_type' => 'retail',
                     'currency' => 'EGP',
                     'market_id' => $market->market_id,
                     'usd_price' => 0,
                ]);
            }

            // check for price alerts
            $alerts = \App\Models\PriceAlert::where('commodity_id', $id)
                        ->where('target_price', '>=', $request->productPrice)
                        ->get();

            foreach ($alerts as $alert) {
                $alert->user->notify(new \App\Notifications\PriceDrop($commodity, $request->productPrice));
                // Optional: Delete alert after notification? User requested "until I remove it", so keep it.
            }

            if ($request->wantsJson()) {
                $commodity->load(['category', 'prices.market']);
                // Re-fetch logic for prices/market
                $latestPrice = $commodity->prices->sortByDesc('date')->first();
                $commodity->price_amount = $latestPrice ? $latestPrice->price : 'N/A';
                $commodity->market_name = $latestPrice && $latestPrice->market ? $latestPrice->market->market_name : $commodity->location;
                $commodity->category_name = $commodity->category->category_name ?? '';

                return response()->json(['success' => true, 'product' => $commodity, 'message' => 'Product updated successfully!']);
            }

            return redirect()->back()->with('success', 'Product updated successfully!');
        } catch (\Exception $e) {
             if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Error updating product.');
        }
    }

    public function destroy($id, Request $request) // Request needed for wantsJson check
    {
        try {
            if (\Illuminate\Support\Facades\Auth::user()->type === 'vendor' && !\Illuminate\Support\Facades\Auth::user()->is_active) {
                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'Your account is inactive. You cannot delete products.'], 403);
                }
                return redirect()->back()->with('error', 'Your account is inactive. You cannot delete products.');
            }

            $commodity = Commodity::findOrFail($id);

            if ($commodity->user_id !== \Illuminate\Support\Facades\Auth::id()) {
                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
                }
                return redirect()->back()->with('error', 'Unauthorized action.');
            }

            $commodity->delete();

            if ($request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Product deleted successfully!']);
            }

            return redirect()->back()->with('success', 'Product deleted successfully!');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Error deleting product.');
        }
    }
}
