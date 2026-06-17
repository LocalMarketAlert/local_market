<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Commodity;
use App\Models\Price;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'sort' => 'nullable|in:relevance,price_asc,price_desc,newest'
        ]);

        $categories = Category::all();
        $markets = \App\Models\Market::all();
        $user = \Illuminate\Support\Facades\Auth::user();
        $userId = $user ? $user->id : null;
        $isVendor = $user && $user->type === 'vendor';

        $groupByColumns = ['commodities.commodity_id', 'commodities.commodity_name', 'commodities.image', 'commodities.unit', 'commodities.category_id', 'commodities.created_at', 'commodities.updated_at'];

        if ($isVendor) {
            $query = Commodity::with([
                'category',
                'prices' => function ($q) use ($userId, $request) {
                    $q->where('user_id', $userId);
                    if ($request->filled('market')) {
                        $q->where('market_id', $request->market);
                    }
                    $q->orderBy('date', 'desc');
                },
                'prices.market'
            ])->whereHas('prices', function ($q) use ($userId, $request) {
                $q->where('user_id', $userId);
                if ($request->filled('market')) {
                    $q->where('market_id', $request->market);
                }
            });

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
                $query->whereHas('prices', function ($q) use ($request, $userId) {
                    $q->where('user_id', $userId);
                    if ($request->has('min_price'))
                        $q->where('price', '>=', $request->min_price);
                    if ($request->has('max_price'))
                        $q->where('price', '<=', $request->max_price);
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
            $query = Commodity::with([
                'category',
                'prices' => function ($q) use ($request) {
                    if ($request->filled('market')) {
                        $q->where('market_id', $request->market);
                    }
                    $q->orderBy('date', 'desc');
                },
                'prices.market',
                'prices.user'
            ]);

            if ($request->filled('market')) {
                $query->whereHas('prices', function ($q) use ($request) {
                    $q->where('market_id', $request->market);
                });
            }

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
                $query->whereHas('prices', function ($q) use ($request) {
                    $q->where('price', '>=', $request->min_price);
                });
            }
            if ($request->has('max_price')) {
                $query->whereHas('prices', function ($q) use ($request) {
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

        if ($request->wantsJson() && !$request->has('no_js')) {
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

        // Add extra data for No-JS enhancement
        $allProductNames = Commodity::distinct()->pluck('commodity_name');
        $allMarketNames = \App\Models\Market::distinct()->pluck('market_name');

        // Transform products for Blade view consistency
        $transformedProducts = $products->getCollection()->map(function ($product) use ($userId, $request) {

            // sort prices depending on request
            if ($request->sort == 'price_asc') {
                $product->prices = $product->prices->sortBy('price')->values();
            } elseif ($request->sort == 'price_desc') {
                $product->prices = $product->prices->sortByDesc('price')->values();
            }

            $product->category_name = $product->category->category_name ?? 'N/A';

            if ($userId) {
                $product->is_favorited = \App\Models\Favorite::where('user_id', $userId)
                    ->where('commodity_id', $product->commodity_id)
                    ->exists();
            } else {
                $product->is_favorited = false;
            }

            return $product;
        });

        $products->setCollection($transformedProducts);

        return view('users.products', compact('products', 'categories', 'markets', 'allProductNames', 'allMarketNames'));
    }

    public function show(\Illuminate\Http\Request $request, $id)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $userId = $user ? $user->id : null;
        $isVendor = $user && $user->type === 'vendor';

        // Load commodity with prices (filtered by model logic) and other relations
        $product = Commodity::with(['category', 'prices.market', 'prices.user', 'reviews.user', 'reviews.price.market'])->findOrFail($id);

        if ($isVendor) {
            // Check if vendor has access to this product (if they have at least one price entry or it's approved)
            // The model's prices() relationship already handles the 'approved or mine' logic.
            if ($product->prices->isEmpty()) {
                abort(403, 'Unauthorized action or product has no approved prices.');
            }
        }

        $priceIdParam = $request->query('price_id');
        $latestPrice = null;

        if ($priceIdParam && is_numeric($priceIdParam)) {
            $selectedPrice = Price::find($priceIdParam);
            if ($selectedPrice) {
                $latestPrice = $product->prices->where('price_id', $selectedPrice->price_id)->first();
            }
        }

        if (!$latestPrice) {
            $latestPrice = $product->prices->sortByDesc('date')->first();
        }

        $priceId = $latestPrice;

        // Flatten attributes for view compatibility
        $product->price_amount = $latestPrice ? $latestPrice->price : 'N/A';
        $product->price_status = $latestPrice ? $latestPrice->status : 'approved';
        $product->market_name = $latestPrice && $latestPrice->market ? $latestPrice->market->market_name : 'N/A';
        $product->location = $latestPrice && $latestPrice->market ? $latestPrice->market->location : 'N/A';
        $product->vendor_name = $latestPrice && $latestPrice->user ? ($latestPrice->user->company ?? $latestPrice->user->name) : 'N/A';
        $product->is_favorited = $userId ? \App\Models\Favorite::where('user_id', $userId)
            ->where('commodity_id', $id)
            ->exists() : false;

        $categories = Category::all();

        // Price details for the new UI
        $marketComparison = $product->prices
            ->where('status', 'approved')
            ->groupBy('market_id')
            ->map(function ($items) {
                return $items->sortByDesc('date')->first(); // Latest price for each market
            })->values();

        $priceHistory = $product->prices
            ->where('status', 'approved')
            ->sortByDesc('date')
            ->take(10)
            ->values();

        return view('users.productdetails', compact('product', 'categories', 'marketComparison', 'priceHistory', 'priceId'));
    }


    public function searchProductNames(Request $request)
    {
        $search = $request->query('q');
        $names = Commodity::where('commodity_name', 'like', "%{$search}%")
            ->distinct()
            ->pluck('commodity_name');
        return response()->json($names);
    }

    public function searchMarketNames(Request $request)
    {
        $search = $request->query('q');
        $names = \App\Models\Market::where('market_name', 'like', "%{$search}%")
            ->distinct()
            ->pluck('market_name');
        return response()->json($names);
    }

    public function store(Request $request)
    {
        $request->validate([
            'productName' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'productPrice' => 'required|numeric|min:0',
            'category' => 'required|exists:categories,category_id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            if (\Illuminate\Support\Facades\Auth::user()->type === 'vendor' && !\Illuminate\Support\Facades\Auth::user()->is_active) {
                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'Your account is inactive. You cannot add products.'], 403);
                }
                return redirect()->back()->with('error', 'Your account is inactive. You cannot add products.');
            }

            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 'public');
            }

            $commodity = Commodity::where('commodity_name', $request->productName)
                ->first();

            if (!$commodity) {
                $commodity = Commodity::create([
                    'commodity_name' => $request->productName,
                    'category_id' => $request->category,
                    'unit' => 'kg',
                    'image' => $imagePath
                ]);
            } else if ($imagePath) {
                $commodity->update(['image' => $imagePath, 'category_id' => $request->category]);
            }

            $marketName = $request->marketName ?? 'Main Market';
            $market = \App\Models\Market::firstOrCreate(
                ['market_name' => $marketName],
                ['location' => $request->location]
            );

            if ($market->location !== $request->location) {
                $market->update(['location' => $request->location]);
            }

            $today = now()->format('Y-m-d');
            $existingPrice = $commodity->prices()
                ->where('market_id', $market->market_id)
                ->where('user_id', \Illuminate\Support\Facades\Auth::id())
                ->whereDate('date', $today)
                ->first();

            $status = 'pending';
            if ($commodity->min_price !== null && $commodity->max_price !== null) {
                if ($request->productPrice >= $commodity->min_price && $request->productPrice <= $commodity->max_price) {
                    $status = 'approved';
                }
            }

            if ($existingPrice) {
                $existingPrice->update([
                    'price' => $request->productPrice,
                    'status' => $status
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
                    'status' => $status
                ]);
            }

            try {
                Http::post('http://localhost:5678/webhook/b8ae1017-d1c2-4979-ad26-f0450364dac9', [
                    'product_name' => $commodity->commodity_name,
                    'pending_reason' => 'new_product',
                    'action_type' => 'إضافة منتج جديد',
                    'price' => $request->productPrice,
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error($e->getMessage());
            }

            $msg = $status === 'approved'
                ? 'Product added successfully!'
                : 'Product added successfully! Price is pending admin approval.';

            if ($request->wantsJson()) {
                // Return the complete product object for frontend rendering
                $commodity->load(['category', 'prices.market']);
                $latestPrice = $commodity->prices->first();
                $commodity->price_amount = $latestPrice ? $latestPrice->price : 'N/A';
                $commodity->market_name = $market->market_name;
                $commodity->location = $market->location;
                $commodity->category_name = $commodity->category->category_name ?? '';

                return response()->json(['success' => true, 'product' => $commodity, 'message' => $msg]);
            }

            if ($request->has('redirect_to')) {
                return redirect($request->input('redirect_to'))->with('success', $msg);
            }

            return redirect()->back()->with('success', $msg);
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            \Illuminate\Support\Facades\Log::error("Store error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Error adding product: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'productName' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'productPrice' => 'required|numeric|min:0',
            'category' => 'required|exists:categories,category_id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            if (\Illuminate\Support\Facades\Auth::user()->type === 'vendor' && !\Illuminate\Support\Facades\Auth::user()->is_active) {
                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'Your account is inactive. You cannot edit products.'], 403);
                }
                return redirect()->back()->with('error', 'Your account is inactive. You cannot edit products.');
            }

            $commodity = Commodity::findOrFail($id);

            if (\Illuminate\Support\Facades\Auth::user()->type === 'vendor' && !$commodity->prices()->where('user_id', \Illuminate\Support\Facades\Auth::id())->exists()) {
                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
                }
                abort(403, 'Unauthorized action.');
            }

            $commodity->update([
                'commodity_name' => $request->productName,
                'category_id' => $request->category,
            ]);

            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 'public');
                $commodity->update(['image' => $imagePath]);
            }

            $marketName = $request->marketName ?? 'Main Market';
            $market = \App\Models\Market::firstOrCreate(
                ['market_name' => $marketName],
                ['location' => $request->location]
            );

            if ($market->location !== $request->location) {
                $market->update(['location' => $request->location]);
            }

            // Update latest price for THIS user at the market

            $price = $commodity->prices()
                ->where('price_id', $request->price_id)
                ->where('user_id', \Illuminate\Support\Facades\Auth::id())
                ->first();

            $status = 'pending';
            if ($commodity->min_price !== null && $commodity->max_price !== null) {
                if ($request->productPrice >= $commodity->min_price && $request->productPrice <= $commodity->max_price) {
                    $status = 'approved';
                }
            }

            if ($price) {
                $price->update([
                    'price' => $request->productPrice,
                    'market_id' => $market->market_id,
                    'status' => $status
                ]);

                if ($price->market) {
                    $price->market->update(['location' => $request->location]);
                }
            } else {
                // If price_id missing or not found, create a new price
                $market = \App\Models\Market::firstOrCreate(
                    ['market_name' => $request->marketName ?? 'Main Market'],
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
                    'status' => $status
                ]);
            }

            // check for price alerts
            if ($status === 'approved') {
                $alerts = \App\Models\PriceAlert::where('commodity_id', $id)
                    ->where('target_price', '>=', $request->productPrice)
                    ->get();

                foreach ($alerts as $alert) {
                    $alert->user->notify(new \App\Notifications\PriceDrop($commodity, $request->productPrice));
                }
            }

            try {
                $payload = [
                    'item_id' => $commodity->commodity_id,
                    'product_name' => $commodity->commodity_name,
                    'price' => $request->productPrice,
                    'action_type' => 'تعديل سعر المنتج'
                ];

                // 1. Send data to the AI Agent Workflow
                \Illuminate\Support\Facades\Http::post('http://localhost:5678/webhook/b8ae1017-d1c2-4979-ad26-f0450364dac9', $payload);

                // 2. Send data to the Favorites/Email Alerts Workflow
                \Illuminate\Support\Facades\Http::post(env('N8N_PRICE_ALERT_WEBHOOK'), $payload);

            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Automation Webhook failed: ' . $e->getMessage());
            }

            $msg = $status === 'approved'
                ? 'Product updated successfully!'
                : 'Product updated! Price is pending admin approval.';

            if ($request->wantsJson()) {
                $commodity->load(['category', 'prices.market']);
                // Re-fetch logic for prices/market
                $latestPrice = $commodity->prices->where('user_id', \Illuminate\Support\Facades\Auth::id())->sortByDesc('date')->first();
                $commodity->price_amount = $latestPrice ? $latestPrice->price : 'N/A';
                $commodity->market_name = $latestPrice && $latestPrice->market ? $latestPrice->market->market_name : 'N/A';
                $commodity->location = $latestPrice && $latestPrice->market ? $latestPrice->market->location : 'N/A';
                $commodity->category_name = $commodity->category->category_name ?? '';

                return response()->json(['success' => true, 'product' => $commodity, 'message' => $msg]);
            }

            if ($request->has('redirect_to')) {
                return redirect($request->input('redirect_to'))->with('success', $msg);
            }

            return redirect()->back()->with('success', $msg);
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Error updating product.');
        }
    }

    public function destroy($id, Request $request) // Request needed for wantsJson check
    {
        \Illuminate\Support\Facades\Log::info('Destroy called with id: ' . $id . ', price_id: ' . $request->price_id . ' | All: ' . json_encode($request->all()));
        try {
            if (\Illuminate\Support\Facades\Auth::user()->type === 'vendor' && !\Illuminate\Support\Facades\Auth::user()->is_active) {
                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'Your account is inactive. You cannot delete products.'], 403);
                }
                return redirect()->back()->with('error', 'Your account is inactive. You cannot delete products.');
            }

            $commodity = Commodity::findOrFail($id);

            if (\Illuminate\Support\Facades\Auth::user()->type === 'vendor') {
                if (!$request->filled('price_id')) {
                    if ($request->wantsJson()) {
                        return response()->json(['success' => false, 'message' => 'Price ID is required to delete. Please refresh the page.'], 400);
                    }
                    return redirect()->back()->with('error', 'Price ID is required. Please refresh your page to ensure you have the latest version, then try again.');
                }

                $price = $commodity->prices()->where('user_id', \Illuminate\Support\Facades\Auth::id())->where('price_id', $request->price_id)->first();

                if (!$price) {
                    if ($request->wantsJson()) {
                        return response()->json(['success' => false, 'message' => 'Unauthorized action or price not found.'], 403);
                    }
                    abort(403, 'Unauthorized action or price not found.');
                }
                
                $price->delete();
            } else {
                $commodity->delete();
            }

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
