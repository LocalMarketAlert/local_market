<?php

namespace App\Http\Controllers;

use App\Models\Price;
use App\Models\Commodity;
use App\Models\Category;
use App\Models\Market;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PriceController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Auth::user()->type === 'vendor' && !Auth::user()->is_active) {
            return redirect()->route('products')->with('error', 'Your account is inactive.');
        }

        $categories = Category::with('commodities')->get();

        $markets = Market::all();

        return view('users.add-price', compact('categories', 'markets'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            if (Auth::user()->type === 'vendor' && !Auth::user()->is_active) {
                return redirect()->route('products')->with('error', 'Your account is inactive.');
            }

            $request->validate([
                'commodity_id' => 'required|exists:commodities,commodity_id',
                'price' => 'required|numeric|min:0',
                'market_name' => 'nullable|string|max:255',
            ]);

            $commodity = Commodity::findOrFail($request->commodity_id);

            $market = Market::firstOrCreate(
                ['market_name' => $request->market_name ?? 'Main Market'],
                ['market_name' => $request->market_name ?? 'Main Market']
            );

            // Prevention: Check if the submitted price is identical to the vendor's last entry
            $lastPrice = Price::where('commodity_id', $request->commodity_id)
                ->where('user_id', Auth::id())
                ->where('market_id', $market->market_id)
                ->orderBy('date', 'desc')
                ->first();

            if ($lastPrice && (float) $lastPrice->price === (float) $request->price) {
                return redirect()->route('products')->with('info', 'This price is already recorded for this product and market.');
            }

            $status = 'pending';
            if ($commodity->min_price !== null && $commodity->max_price !== null) {
                if ($request->price >= $commodity->min_price && $request->price <= $commodity->max_price) {
                    $status = 'approved';
                }
            }

            $price = Price::create([
                'price' => $request->price,
                'date' => now(),
                'commodity_id' => $request->commodity_id,
                'market_id' => $market->market_id,
                'user_id' => Auth::id(),
                'price_type' => 'retail',
                'currency' => 'EGP',
                'usd_price' => 0,
                'status' => $status,
            ]);

            // Check for price alerts
            if ($status === 'approved') {
                $alerts = \App\Models\PriceAlert::with('user')
                    ->where('commodity_id', $request->commodity_id)
                    ->where('target_price', '>=', $request->price)
                    ->get();

                foreach ($alerts as $alert) {
                    if ($alert->user) {
                        $alert->user->notify(new \App\Notifications\PriceDrop($commodity, $request->price));
                    }
                }
            }

            try {
                $payload = [
                    'item_id' => $commodity->commodity_id,
                    'item_name' => $commodity->commodity_name,
                    'price' => $request->price
                ];

                // 1. Send data to the AI Agent Workflow
                \Illuminate\Support\Facades\Http::post('http://localhost:5678/webhook-test/e6f4df70-aed1-4785-b2f2-63f25f3bc9e7', $payload);

                // 2. Send data to the Favorites/Email Alerts Workflow
                \Illuminate\Support\Facades\Http::post(env('N8N_PRICE_ALERT_WEBHOOK'), $payload);

            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Automation Webhook failed: ' . $e->getMessage());
            }

            $msg = $status === 'approved'
                ? 'Price updated successfully!'
                : 'Price submitted and is pending admin approval.';
            return redirect()->route('products')->with('success', $msg);

        } catch (\Exception $e) {

            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}
