<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Commodity;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'sort' => 'nullable|in:relevance,price_asc,price_desc,newest'
        ]);

        $categories = Category::all();
        $user = \Illuminate\Support\Facades\Auth::user();
        $userId = $user ? $user->id : null;
        $isVendor = $user && $user->type === 'vendor';

        $groupByColumns = ['commodities.commodity_id', 'commodities.commodity_name', 'commodities.image', 'commodities.unit', 'commodities.category_id', 'commodities.created_at', 'commodities.updated_at', 'commodities.vendor_id'];

        if ($isVendor) {
            $query = Commodity::with(['category', 'prices' => function($q) use ($userId) {
                $q->where('user_id', $userId)->orderBy('date', 'desc');
            }, 'prices.market'])->where('vendor_id', $userId);

            $pricesSubquery = \Illuminate\Support\Facades\DB::table('prices')
                ->selectRaw('prices.commodity_id, MIN(prices.price) as min_price, MAX(prices.price) as max_price')
                ->where('user_id', $userId)
                ->groupBy('prices.commodity_id');

            $query->leftJoinSub($pricesSubquery, 'p', function ($join) {
                $join->on('commodities.commodity_id', '=', 'p.commodity_id');
            });
            $query->select('commodities.*', 'p.min_price', 'p.max_price');

            if ($request->has('category') && $request->category != '') {
                $query->where('category_id', $request->category);
            }

            if ($request->has('search') && $request->search != '') {
                $query->where('commodity_name', 'like', '%' . $request->search . '%');
            }

            if ($request->has('min_price') || $request->has('max_price')) {
                 $query->whereHas('prices', function($q) use ($request, $userId) {
                     $q->where('user_id', $userId);
                     if ($request->has('min_price')) $q->where('price', '>=', $request->min_price);
                     if ($request->has('max_price')) $q->where('price', '<=', $request->max_price);
                 });
            }
            
            if ($request->has('sort')) {
                if ($request->sort == 'newest') {
                    $query->orderBy('commodities.created_at', 'desc');
                } else if ($request->sort == 'price_asc') {
                    $query->orderBy(
                        \App\Models\Price::select('price')
                            ->whereColumn('commodity_id', 'commodities.commodity_id')
                            ->where('user_id', $userId)
                            ->orderBy('date', 'desc')
                            ->limit(1),
                        'asc'
                    );
                } else if ($request->sort == 'price_desc') {
                    $query->orderBy(
                        \App\Models\Price::select('price')
                            ->whereColumn('commodity_id', 'commodities.commodity_id')
                            ->where('user_id', $userId)
                            ->orderBy('date', 'desc')
                            ->limit(1),
                        'desc'
                    );
                }
            }
            
            $products = $query->paginate(20)->withQueryString();
        } else {
            // Admin logic: Show all products. 
            $query = Commodity::with(['category', 'prices' => function($q) {
                $q->orderBy('date', 'desc');
            }, 'prices.market', 'prices.user', 'vendor']);

            $pricesSubquery = \Illuminate\Support\Facades\DB::table('prices')
                ->selectRaw('prices.commodity_id, MIN(prices.price) as min_price, MAX(prices.price) as max_price')
                ->groupBy('prices.commodity_id');

            $query->leftJoinSub($pricesSubquery, 'p', function ($join) {
                $join->on('commodities.commodity_id', '=', 'p.commodity_id');
            });
            $query->select('commodities.*', 'p.min_price', 'p.max_price');

            if ($request->has('category') && $request->category != '') {
                $query->where('category_id', $request->category);
            }

            if ($request->has('search') && $request->search != '') {
                $query->where('commodity_name', 'like', '%' . $request->search . '%');
            }

            if ($request->has('min_price')) {
                 $query->whereHas('prices', function($q) use ($request) {
                     $q->where('price', '>=', $request->min_price);
                 });
            }
            if ($request->has('max_price')) {
                 $query->whereHas('prices', function($q) use ($request) {
                     $q->where('price', '<=', $request->max_price);
                 });
            }
            
            if ($request->has('sort')) {
                if ($request->sort == 'newest') {
                    $query->orderBy('commodities.created_at', 'desc');
                } else if ($request->sort == 'price_asc') {
                    // For global products, sort using the latest known price from the prices relationship.
                    // This aligns with how the frontend displays the latest price.
                    $query->orderBy(
                        \App\Models\Price::select('price')
                            ->whereColumn('commodity_id', 'commodities.commodity_id')
                            ->orderBy('date', 'desc')
                            ->limit(1),
                        'asc'
                    );
                } else if ($request->sort == 'price_desc') {
                    $query->orderBy(
                        \App\Models\Price::select('price')
                            ->whereColumn('commodity_id', 'commodities.commodity_id')
                            ->orderBy('date', 'desc')
                            ->limit(1),
                        'desc'
                    );
                }
            }
            
            $products = $query->paginate(20)->withQueryString();
        }

        if ($request->wantsJson()) {
            $favorites = $userId ? \App\Models\Favorite::where('user_id', $userId)->pluck('commodity_id')->toArray() : [];

            $transformed = $products->map(function ($product) use ($favorites, $isVendor) {
                $thePrice = $product->prices->first();

                $item = clone $product;
                $item->price_amount = $thePrice ? $thePrice->price : 'N/A';
                
                $marketName = 'N/A';
                $location = 'N/A';
                
                if ($thePrice && $thePrice->market) {
                    $marketName = $thePrice->market->market_name;
                    $location = $thePrice->market->location;
                }
                
                if (!$isVendor && $thePrice && $thePrice->user) {
                    $vendorName = $thePrice->user->company ?? $thePrice->user->name;
                    $location = $vendorName . ' - ' . $location;
                }

                $item->market_name = $marketName;
                $item->location = $location;
                $item->category_name = $product->category->category_name ?? '';
                $item->is_favorited = in_array($product->commodity_id, $favorites);
                
                return $item;
            });

            return response()->json(['products' => $transformed]);
        }

        return view('users.products', compact('products', 'categories'));
    }

    public function show($id)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $userId = $user ? $user->id : null;
        $isVendor = $user && $user->type === 'vendor';

        $product = Commodity::with(['category', 'prices' => function($q) use ($userId, $isVendor) {
            if ($isVendor) {
                $q->where('user_id', $userId);
            }
            $q->orderBy('date', 'desc');
        }, 'prices.market', 'prices.user', 'reviews.user'])->findOrFail($id);

        if ($isVendor && $product->vendor_id != $userId) {
            abort(403, 'Unauthorized action.');
        }
        
        $latestPrice = $product->prices->first();
        $product->price_amount = $latestPrice ? $latestPrice->price : 'N/A';
        $product->market_name = $latestPrice && $latestPrice->market ? $latestPrice->market->market_name : 'N/A';
        $product->location = $latestPrice && $latestPrice->market ? $latestPrice->market->location : 'N/A';
        $product->vendor_name = $latestPrice && $latestPrice->user ? ($latestPrice->user->company ?? $latestPrice->user->name) : 'N/A';
        $product->is_favorited = $userId ? \App\Models\Favorite::where('user_id', $userId)
                                    ->where('commodity_id', $id)
                                    ->exists() : false;
                                    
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
                'category_id' => $request->category,
                'vendor_id' => \Illuminate\Support\Facades\Auth::id(),
                'unit' => 'kg', 
                'image' => $imagePath
            ]);
            
            $market = \App\Models\Market::firstOrCreate(
                ['market_name' => 'Main Market'],
                ['market_name' => 'Main Market', 'location' => $request->location]
            );

            $today = now()->format('Y-m-d');
            $existingPrice = $commodity->prices()
                ->where('market_id', $market->market_id)
                ->where('user_id', \Illuminate\Support\Facades\Auth::id())
                ->whereDate('date', $today)
                ->first();

            if ($existingPrice) {
                $existingPrice->update([
                    'price' => $request->productPrice,
                ]);
            } else {
                $commodity->prices()->create([
                     'price' => $request->productPrice,
                     'date' => now(),
                     'price_type' => 'retail',
                     'currency' => 'EGP',
                     'market_id' => $market->market_id,
                     'user_id' => \Illuminate\Support\Facades\Auth::id(),
                     'usd_price' => 0,
                ]);
            }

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

            if (\Illuminate\Support\Facades\Auth::user()->type === 'vendor' && $commodity->vendor_id != \Illuminate\Support\Facades\Auth::id()) {
                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
                }
                abort(403, 'Unauthorized action.');
            }

            $commodity->update([
                'commodity_name' => $request->productName,
                'category_id' => $request->category,
            ]);

            // Update latest price for THIS user at the market
            $latestPrice = $commodity->prices()
                                    ->where('user_id', \Illuminate\Support\Facades\Auth::id())
                                    ->latest('date')->first();
            
            if ($latestPrice) {
                $latestPrice->update(['price' => $request->productPrice]);
                if ($latestPrice->market) {
                    $latestPrice->market->update(['location' => $request->location]);
                }
            } else {
                 // Create if missing
                $market = \App\Models\Market::firstOrCreate(
                    ['market_name' => 'Main Market'],
                    ['location' => $request->location]
                );
                $commodity->prices()->create([
                     'price' => $request->productPrice,
                     'date' => now(),
                     'price_type' => 'retail',
                     'currency' => 'EGP',
                     'market_id' => $market->market_id,
                     'user_id' => \Illuminate\Support\Facades\Auth::id(),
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
                $latestPrice = $commodity->prices->where('user_id', \Illuminate\Support\Facades\Auth::id())->sortByDesc('date')->first();
                $commodity->price_amount = $latestPrice ? $latestPrice->price : 'N/A';
                $commodity->market_name = $latestPrice && $latestPrice->market ? $latestPrice->market->market_name : 'N/A';
                $commodity->location = $latestPrice && $latestPrice->market ? $latestPrice->market->location : 'N/A';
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

            if (\Illuminate\Support\Facades\Auth::user()->type === 'vendor' && $commodity->vendor_id != \Illuminate\Support\Facades\Auth::id()) {
                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
                }
                abort(403, 'Unauthorized action.');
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
