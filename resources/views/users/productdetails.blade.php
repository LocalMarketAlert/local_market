<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Market Pro - Product Details</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #e74c3c, #c0392b);
            --accent-gradient: linear-gradient(135deg, #3498db, #2980b9);
            --glass-bg: rgba(255, 255, 255, 0.95);
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        body.dark-mode {
            --glass-bg: rgba(30, 41, 59, 0.95);
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .main {
            padding: 30px;
        }

        .details-grid-premium {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 30px;
            margin-top: 20px;
        }

        @media (max-width: 1100px) {
            .details-grid-premium {
                grid-template-columns: 1fr;
            }
        }

        .premium-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 30px;
            box-shadow: var(--card-shadow);
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 30px;
        }

        .price-badge-range {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #f8fafc;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 700;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
        }

        body.dark-mode .price-badge-range {
            background: #1e293b;
            border-color: #334155;
        }

        .insight-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            display: block;
            margin-bottom: 4px;
        }

        .market-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
        }

        .market-table th {
            text-align: left;
            padding: 10px 15px;
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .market-row {
            background: #fff;
            transition: transform 0.2s;
            cursor: default;
        }

        body.dark-mode .market-row {
            background: #1e293b;
        }

        .market-row td {
            padding: 15px;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }

        body.dark-mode .market-row td {
            border-color: #334155;
        }

        .market-row td:first-child {
            border-left: 1px solid #f1f5f9;
            border-top-left-radius: 12px;
            border-bottom-left-radius: 12px;
        }

        .market-row td:last-child {
            border-right: 1px solid #f1f5f9;
            border-top-right-radius: 12px;
            border-bottom-right-radius: 12px;
        }

        body.dark-mode .market-row td:first-child,
        body.dark-mode .market-row td:last-child {
            border-color: #334155;
        }

        .history-timeline {
            position: relative;
            padding-left: 20px;
        }

        .history-timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e2e8f0;
        }

        body.dark-mode .history-timeline::before {
            background: #334155;
        }

        .history-item {
            position: relative;
            margin-bottom: 25px;
            padding-left: 20px;
        }

        .history-item::before {
            content: '';
            position: absolute;
            left: -25px;
            top: 5px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #e74c3c;
            border: 2px solid #fff;
            z-index: 2;
        }

        body.dark-mode .history-item::before {
            border-color: #1e293b;
        }

        .history-date {
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 4px;
        }

        .history-price {
            font-weight: 700;
            color: #1e293b;
        }

        body.dark-mode .history-price {
            color: #f1f5f9;
        }

        .official-range-box {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            color: white;
            padding: 25px;
            border-radius: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .range-value {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-approved {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }
    </style>
</head>

<body>

    <div class="progress-bar" id="progressBar"></div>

    <div id="productDetailsPage" class="page-container active">
        <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>

        <div class="top-bar"></div>

        <div class="layout">
            @include('partials.sidebar')

            <main class="main">
                <div class="top-row">
                    <div class="search-area">
                        <div style="font-size:14px; color:#94a3b8; display:flex; align-items:center; gap:8px;">
                            <a href="{{ route('products') }}" style="color:inherit; text-decoration:none;">Products</a>
                            <span>/</span>
                            <span style="color:#e74c3c; font-weight:600;">{{ $product->commodity_name }}</span>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 20px; justify-content: flex-end;">
                        @include('partials.notification-bell')
                        <div class="user-card">
                            <div class="user-header">
                                <div class="user-info">
                                    @if(Auth::user()->avatar)
                                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="avatar"
                                            style="object-fit:cover;">
                                    @else
                                        <div class="avatar">{{ substr(Auth::user()->name ?? 'U', 0, 1) }}</div>
                                    @endif
                                    <div class="user-text">
                                        <div class="name">{{ Auth::user()->name }}</div>
                                        <div class="email">{{ Auth::user()->email }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="products-header" style="margin-bottom:20px;">
                    <div class="section-title">Product Insights</div>
                    <button class="view-all-btn" onclick="window.location.href='{{ route('products') }}'"
                        style="cursor:pointer; background:#f1f5f9; border:none; padding:10px 20px; border-radius:30px; font-weight:600; color:#475569;">←
                        Back to Marketplace</button>
                </div>

                <div class="details-grid-premium">
                    <!-- Left Column -->
                    <div class="left-col">
                        <!-- Main Info Card -->
                        <div class="premium-card" style="display:flex; gap:30px; align-items:flex-start;">
                            <div class="product-image-wrap" style="width:300px; flex-shrink:0;">
                                <div class="unified-product-image-container"
                                    style="height: 300px; border-radius: 20px; overflow:hidden; box-shadow:0 10px 20px rgba(0,0,0,0.05);">
                                    @if($product->image)
                                        @php $imgSrc = Str::startsWith($product->image, 'http') ? $product->image : asset('storage/' . $product->image); @endphp
                                        <img src="{{ $imgSrc }}" alt="{{ $product->commodity_name }}"
                                            style="width:100%; height:100%; object-fit:cover;">
                                    @else
                                        <div class="unified-product-image-placeholder">
                                            <svg class="icon" viewBox="0 0 24 24" style="width:64px; height:64px;">
                                                <path
                                                    d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z">
                                                </path>
                                                <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                                <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="product-info-wrap" style="flex-grow:1;">
                                <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                                    <div>
                                        <span
                                            class="insight-label">{{ $product->category->category_name ?? 'Uncategorized' }}</span>
                                        <h1
                                            style="font-size:36px; font-weight:900; color:#1e293b; margin-bottom:10px; line-height:1;">
                                            {{ $product->commodity_name }}
                                        </h1>
                                    </div>
                                    <button onclick="toggleFavorite({{ $product->commodity_id }}, this)"
                                        style="background:white; border:1px solid #e2e8f0; border-radius:12px; width:48px; height:48px; display:flex; align-items:center; justify-content:center; cursor:pointer; transition:0.2s;">
                                        <svg class="icon" viewBox="0 0 24 24"
                                            style="width:24px; height:24px; fill:{{ $product->is_favorited ? '#e74c3c' : 'none' }}; stroke:{{ $product->is_favorited ? 'none' : '#94a3b8' }};">
                                            <path
                                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                            </path>
                                        </svg>
                                    </button>
                                </div>

                                <div class="price-badge-range">
                                    <div style="text-align:center;">
                                        @if($priceId)
                                            <span class="insight-label">{{ $priceId->market->market_name ?? 'N/A' }}</span>
                                            <span style="font-size:24px; font-weight:900; color:#e74c3c;">{{ $priceId->price }}
                                                <small style="font-size:14px;">EGP</small></span>
                                        @else
                                            <span class="insight-label">Price Info</span>
                                            <span style="font-size:24px; font-weight:900; color:#e74c3c;">N/A</span>
                                        @endif
                                    </div>
                                </div>

                                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px; margin-top:20px;">
                                    <div style="background:#f8fafc; padding:15px; border-radius:16px;"
                                        class="dark-card">
                                        <span class="insight-label">Latest Vendor</span>
                                        <div style="font-weight:700; color:#1e293b;">{{ $product->vendor_name }}</div>
                                    </div>
                                    <div style="background:#f8fafc; padding:15px; border-radius:16px;"
                                        class="dark-card">
                                        <span class="insight-label">Primary Market</span>
                                        <div style="font-weight:700; color:#1e293b;">{{ $product->market_name }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Market Analysis Table -->
                        <div class="premium-card">
                            <div
                                style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                                <h2 style="font-size:20px; font-weight:800; color:#1e293b;">Market Comparison</h2>
                                <span style="font-size:12px; color:#94a3b8; font-weight:600;">LATEST PRICES PER
                                    MARKET</span>
                            </div>
                            <table class="market-table">
                                <thead>
                                    <tr>
                                        <th>Market</th>
                                        <th>Location</th>
                                        <th>Vendor</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($marketComparison as $item)
                                        <tr class="market-row">
                                            <td style="font-weight:700; color:#1e293b;">{{ $item->market->market_name }}
                                            </td>
                                            <td style="color:#64748b; font-size:14px;">{{ $item->market->location }}</td>
                                            <td style="color:#1e293b; font-weight:600;">
                                                {{ $item->user->company ?? $item->user->name }}
                                            </td>
                                            <td style="font-weight:900; color:#e74c3c; font-size:18px;">{{ $item->price }}
                                                <small>EGP</small>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" style="text-align:center; padding:40px; color:#94a3b8;">No
                                                market data available</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="right-col">

                        <!-- Price History -->
                        <div class="premium-card">
                            <h2 style="font-size:20px; font-weight:800; color:#1e293b; margin-bottom:25px;">Price
                                Timeline</h2>
                            <div class="history-timeline">
                                @forelse($priceHistory as $history)
                                    <div class="history-item">
                                        <div class="history-date">
                                            {{ \Carbon\Carbon::parse($history->date)->format('M d, Y') }}
                                        </div>
                                        <div style="display:flex; justify-content:space-between; align-items:center;">
                                            <div class="history-price">{{ $history->price }} EGP</div>
                                            <div style="font-size:11px; color:#94a3b8;">{{ $history->market->market_name }}
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <p style="color:#94a3b8; text-align:center; padding:20px;">No historical data</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Reviews Quick View -->
                        <div class="premium-card">
                            <h2 style="font-size:20px; font-weight:800; color:#1e293b; margin-bottom:20px;">Community
                                Feed</h2>
                            <div id="reviewsList" style="max-height:400px; overflow-y:auto; padding-right:10px;">
                                @forelse($product->reviews as $review)
                                    <div style="margin-bottom:20px; background:#f8fafc; padding:15px; border-radius:16px;"
                                        class="dark-card">
                                        <div style="display:flex; justify-content:space-between; margin-bottom:5px;">
                                            <div>
                                                <span style="font-weight:700; font-size:14px; color:#1e293b;">{{ $review->user->name }}</span>
                                                @if($review->price && $review->price->market)
                                                    <span style="font-size:11px; color:#94a3b8; margin-left:8px;">• for {{ $review->price->market->market_name }}</span>
                                                @else
                                                    <span style="font-size:11px; color:#94a3b8; margin-left:8px;">• general</span>
                                                @endif
                                            </div>
                                            <div style="color:#f1c40f; font-size:12px;">
                                                @for($i = 1; $i <= 5; $i++)
                                                    {{ $i <= $review->rating ? '★' : '☆' }}
                                                @endfor
                                            </div>
                                        </div>
                                        <p style="font-size:13px; color:#64748b; line-height:1.5; margin:0;">
                                            {{ $review->comment }}
                                        </p>
                                    </div>
                                @empty
                                    <div style="text-align:center; padding:20px; color:#94a3b8; font-size:14px;">No reviews
                                        yet. Be the first to share!</div>
                                @endforelse
                            </div>

                            @auth
                                <form id="reviewForm" onsubmit="handleReviewSubmit(event)" style="margin-top:20px;">
                                    <select id="reviewPriceId" style="width:100%; padding:12px; border-radius:12px; border:1px solid #e2e8f0; margin-bottom:10px;">
                                        <option value="">General Product Review</option>
                                        @foreach($marketComparison as $offer)
                                            <option value="{{ $offer->price_id }}" {{ (isset($priceId) && $priceId && $priceId->price_id == $offer->price_id) ? 'selected' : '' }}>
                                                Review for: {{ $offer->market->market_name }} ({{ $offer->price }} EGP)
                                            </option>
                                        @endforeach
                                    </select>

                                    <select id="reviewRating"
                                        style="width:100%; padding:12px; border-radius:12px; border:1px solid #e2e8f0; margin-bottom:10px;"
                                        required>
                                        <option value="">Rate this product...</option>
                                        <option value="5">5 - Excellent</option>
                                        <option value="4">4 - Good</option>
                                        <option value="3">3 - OK</option>
                                        <option value="2">2 - Bad</option>
                                        <option value="1">1 - Poor</option>
                                    </select>
                                    <textarea id="reviewComment" placeholder="Share your experience..."
                                        style="width:100%; padding:12px; border-radius:12px; border:1px solid #e2e8f0; margin-bottom:10px; resize:none;"
                                        rows="3" required></textarea>
                                    <button type="submit" id="reviewSubmitBtn"
                                        style="width:100%; padding:12px; background:#1e293b; color:white; border:none; border-radius:12px; font-weight:700; cursor:pointer; transition:0.2s;">Submit
                                        Feedback</button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        async function handleReviewSubmit(e) {
            e.preventDefault();
            const rating = document.getElementById('reviewRating').value;
            const comment = document.getElementById('reviewComment').value;
            const price_id = document.getElementById('reviewPriceId').value;
            const btn = document.getElementById('reviewSubmitBtn');
            const originalText = btn.innerText;

            btn.disabled = true;
            btn.innerText = 'Submitting...';

            try {
                const response = await fetch("{{ route('reviews.store', $product->commodity_id) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ rating, comment, price_id })
                });

                const result = await response.json();

                if (result.success) {
                    window.location.reload();
                } else {
                    alert(result.message || 'Failed to submit review');
                    btn.disabled = false;
                    btn.innerText = originalText;
                }
            } catch (error) {
                console.error('Error submitting review:', error);
                btn.disabled = false;
                btn.innerText = originalText;
            }
        }

        async function toggleFavorite(id, btn) {
            try {
                const response = await fetch("{{ route('favorites.toggle') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ commodity_id: id })
                });
                const data = await response.json();
                if (data.success) {
                    const svg = btn.querySelector('svg');
                    if (data.is_favorite) {
                        svg.style.fill = '#e74c3c';
                        svg.style.stroke = 'none';
                    } else {
                        svg.style.fill = 'none';
                        svg.style.stroke = '#94a3b8';
                    }
                }
            } catch (e) { console.error(e); }
        }
    </script>

    <style>
        body.dark-mode .dark-card {
            background: #0f172a !important;
            color: #f1f5f9;
        }

        body.dark-mode h1,
        body.dark-mode h2,
        body.dark-mode td,
        body.dark-mode th {
            color: #f1f5f9 !important;
        }

        body.dark-mode input,
        body.dark-mode select,
        body.dark-mode textarea {
            background: #1e293b;
            border-color: #334155;
            color: white;
        }
    </style>

    @include('partials.profile-modal')
</body>

</html>