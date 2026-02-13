<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Market Pro - Product Details</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <!-- Progress Bar -->
  <div class="progress-bar" id="progressBar"></div>

  <div id="productDetailsPage" class="page-container active">
    <!-- Inline logout form for Laravel style logout if needed -->
    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
      @csrf
    </form>
    
    <div class="top-bar"></div>

    <div class="layout">
      <aside class="sidebar">
        <div class="logo">
          <span class="dots">•••</span>
          <span class="red">Market</span>
          <span>Pro</span>
        </div>

        <div class="menu-title">Home</div>
        <div>
          <div class="menu-item active" id="menuProducts" onclick="window.location.href='{{ route('products') }}'">
            <div class="icon-box">
                <svg class="icon" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
            </div>
            <span>Products</span>
          </div>
          <div class="menu-item" onclick="window.location.href='{{ route('commodities') }}'">
            <div class="icon-box">
                <svg class="icon" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
            </div>
            <span>Commoditis</span>
          </div>
          <div class="menu-item" onclick="window.location.href='{{ route('vendors') }}'">
            <div class="icon-box">
                <svg class="icon" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <span>Vendors</span>
          </div>
          <div class="menu-item" id="menuFavorites" onclick="window.location.href='{{ route('favorites') }}'">
            <div class="icon-box">
                <svg class="icon" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
            </div>
            <span>Favorites</span>
          </div>
        </div>
      </aside>

      <main class="main">
        <div class="top-row">
          <div class="search-area">
             <!-- Simplified search since we are on details page -->
             <div style="font-size:14px; color:#7f8c8d;">Market Pro > Products > {{ $product->commodity_name }}</div>
          </div>

          <div class="user-card">
            <div class="user-header">
              <div class="user-info">
                @if(Auth::user()->avatar)
                  <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="avatar" style="object-fit:cover;">
                @else
                  <div class="avatar">{{ substr(Auth::user()->name ?? 'U', 0, 1) }}</div>
                @endif
                <div class="user-text">
                  <div class="name">{{ Auth::user()->name }}</div>
                  <div class="email">{{ Auth::user()->email }}</div>
                </div>
              </div>
              <div class="arrow"></div>
            </div>
             <!-- keeping user links simple here -->
          </div>
        </div>

        <div class="products-header" style="align-items:center; justify-content:space-between;">
          <div class="section-title">Product Details</div>
          <button class="view-all-btn" onclick="window.history.back()" style="cursor:pointer; background:#ecf0f1; border:none; padding:8px 16px; border-radius:20px;">← Back</button>
        </div>

        <div class="details-grid" style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
          <div class="details-card" style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
            <div class="details-image" id="detailsImage" style="width:100%; height:300px; background:#f9f9f9; border-radius:8px; overflow:hidden; margin-bottom:20px;">
                 @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->commodity_name }}" style="width:100%; height:100%; object-fit:cover;">
                 @else
                    <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:#bdc3c7;">
                       <svg class="icon" viewBox="0 0 24 24" style="width:64px; height:64px;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    </div>
                 @endif
            </div>
            <div class="details-body">
              <div class="details-title" style="font-size:24px; font-weight:bold; color:#2c3e50; margin-bottom:5px;">{{ $product->commodity_name }}</div>
              
              @php
                $avgRating = $product->reviews->avg('rating') ?: 0;
                $ratingCount = $product->reviews->count();
              @endphp
              <div id="detailsRating" style="color:#f1c40f; margin-bottom:15px;">
                @for($i=1; $i<=5; $i++)
                    {{ $i <= round($avgRating) ? '★' : '☆' }}
                @endfor
                <span style="color:#bdc3c7; font-size:12px;">({{ number_format($avgRating, 1) }}) - {{ $ratingCount }} reviews</span>
              </div>
              
              <div class="details-meta" style="display:flex; flex-direction:column; gap:8px; margin-bottom:20px; color:#7f8c8d;">
                <div><strong>Vendor:</strong> <span style="color:#2c3e50;">{{ $product->user->company ?? $product->user->name }}</span></div>
                <div><strong>Category:</strong> <span style="color:#2c3e50;">{{ $product->category->category_name ?? 'N/A' }}</span></div>
                <div><strong>Location:</strong> <span style="color:#2c3e50;">{{ $product->location }}</span></div>
                <div><strong>Market:</strong> <span style="color:#2c3e50;">{{ $product->market_name }}</span></div>
              </div>
              
              <div class="details-price" style="font-size:28px; font-weight:bold; color:#e74c3c; margin-bottom:20px;">{{ $product->price_amount }} EGP</div>
              
              <div class="details-actions" style="display:flex; gap:10px;">
                  <button style="flex:1; background:#2ecc71; color:white; border:none; padding:12px; border-radius:8px; font-weight:bold; cursor:pointer;">Add to Cart</button>
                  <button onclick="toggleFavorite({{ $product->commodity_id }}, this)" style="width:50px; background:#ecf0f1; border:none; border-radius:8px; display:flex; align-items:center; justify-content:center; cursor:pointer;">
                      <svg class="icon" viewBox="0 0 24 24" style="width:24px; height:24px; fill:{{ $product->is_favorited ? '#e74c3c' : 'none' }}; stroke:{{ $product->is_favorited ? 'none' : '#7f8c8d' }};"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                  </button>
              </div>
            </div>
          </div>

          <div class="details-card">
            <div class="details-title" style="font-size:18px; font-weight:bold; margin-bottom:15px;">Reviews</div>
            
            <div id="reviewsList" class="reviews-list" style="margin-bottom:20px; max-height:300px; overflow-y:auto;">
                @forelse($product->reviews as $review)
                    <div style="margin-bottom:15px; border-bottom:1px solid #eee; padding-bottom:10px;">
                        <div style="font-weight:bold; font-size:14px;">{{ $review->user->name }}</div>
                        <div style="color:#f1c40f; font-size:12px;">
                            @for($i=1; $i<=5; $i++)
                                {{ $i <= $review->rating ? '★' : '☆' }}
                            @endfor
                        </div>
                        <div style="font-size:13px; color:#7f8c8d; margin-top:4px;">{{ $review->comment }}</div>
                    </div>
                @empty
                    <p style="color:#bdc3c7; font-size:14px; text-align:center;">No reviews yet. Be the first!</p>
                @endforelse
            </div>

            @auth
            <div id="reviewFormWrap" class="review-form-wrap" style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
              <div class="details-title" style="font-size:16px; margin-bottom:15px; font-weight:bold;">Write a review</div>
              <form id="reviewForm" class="review-form" onsubmit="handleReviewSubmit(event)">
                <div style="margin-bottom:10px;">
                    <label style="display:block; font-size:12px; color:#7f8c8d; margin-bottom:5px;">Rating</label>
                    <select id="reviewRating" class="input" required style="width:100%; padding:8px; border:1px solid #ddd; border-radius:6px;">
                      <option value="">Choose</option>
                      <option value="5">5 - Excellent</option>
                      <option value="4">4 - Good</option>
                      <option value="3">3 - OK</option>
                      <option value="2">2 - Bad</option>
                      <option value="1">1 - Very bad</option>
                    </select>
                </div>

                <div style="margin-bottom:10px;">
                    <label style="display:block; font-size:12px; color:#7f8c8d; margin-bottom:5px;">Comment</label>
                    <textarea id="reviewComment" class="input" rows="3" placeholder="Share your experience..." required style="width:100%; padding:8px; border:1px solid #ddd; border-radius:6px; resize:vertical;"></textarea>
                </div>

                <div class="modal-actions" style="margin-top:12px;">
                  <button type="submit" class="modal-btn primary" id="reviewSubmitBtn" style="background:#3498db; color:white; border:none; padding:8px 16px; border-radius:6px; cursor:pointer;">Submit Review</button>
                </div>
              </form>
            </div>
            @else
            <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05); text-align:center;">
                <p style="color:#7f8c8d; margin-bottom:10px;">Please login to write a review.</p>
                <a href="{{ route('login') }}" style="display:inline-block; background:#3498db; color:white; text-decoration:none; padding:8px 16px; border-radius:6px; font-weight:bold;">Login</a>
            </div>
            @endauth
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
                  body: JSON.stringify({ rating, comment })
              });

              const result = await response.json();

              if (result.success) {
                  // Reload page to show new review and updated rating
                  window.location.reload();
              } else {
                  console.error('Review submission failed:', result);
                  let msg = result.message || 'Failed to submit review';
                  if (result.errors) {
                      msg += '\n' + Object.values(result.errors).flat().join('\n');
                  }
                  alert(msg);
                  btn.disabled = false;
                  btn.innerText = originalText;
              }
          } catch (error) {
              console.error('Error submitting review:', error);
              alert('Failed to submit review. See console for details.');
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
                      svg.style.stroke = '#7f8c8d';
                  }
              }
          } catch (e) { console.error(e); }
      }
  </script>

  @include('partials.profile_modal')
</body>
</html>
