<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Market Pro - Add New Price</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="page-container active">
        <div class="layout" style="display:flex; justify-content:center; align-items:center; min-height:80vh;">
            <div class="modal" style="display:block; position:static; transform:none; max-width:600px; width:100%; border:1px solid #eee; box-shadow:0 10px 30px rgba(0,0,0,0.1);">
                <div class="modal-header">
                    <div class="modal-title">Add New Price</div>
                    <a href="{{ route('products') }}" class="modal-close" style="text-decoration:none;">x</a>
                </div>
                <div class="modal-body" style="padding:20px;">
                    @if(session('error'))
                        <div style="background:#fdedec; border:1px solid #e74c3c; color:#c0392b; padding:10px; border-radius:8px; margin-bottom:15px;">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('prices.store') }}" method="POST">
                        @csrf
                        <div class="form-grid" style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:15px;">
                            <div class="form-group" style="grid-column: 1 / -1;">
                                <label class="form-label" style="display:block; margin-bottom:5px; color:#2c3e50; font-size:14px; font-weight:600;">Select Product</label>
                                <select name="commodity_id" class="input" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
                                    <option value="" disabled selected>Choose a product...</option>
                                    @foreach($categories as $category)
                                        @if($category->commodities->count() > 0)
                                            <optgroup label="{{ $category->category_name }}">
                                                @foreach($category->commodities as $product)
                                                    <option value="{{ $product->commodity_id }}">{{ $product->commodity_name }}</option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    @endforeach
                                </select>
                                <p style="font-size:12px; color:#7f8c8d; margin-top:5px;">Only products owned by you are shown.</p>
                            </div>
                            <div class="form-group">
                                <label class="form-label" style="display:block; margin-bottom:5px; color:#2c3e50; font-size:14px; font-weight:600;">Price (EGP)</label>
                                <input type="number" name="price" class="input" required min="0" step="0.01" placeholder="0.00" value="{{ old('price') }}" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
                            </div>
                            <div class="form-group">
                                <label class="form-label" style="display:block; margin-bottom:5px; color:#2c3e50; font-size:14px; font-weight:600;">Market Name</label>
                                <input type="text" name="market_name" list="market-list" class="input" placeholder="e.g. Main Market" value="{{ old('market_name', 'Main Market') }}" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
                                <datalist id="market-list">
                                    @foreach($markets as $market)
                                        <option value="{{ $market->market_name }}">
                                    @endforeach
                                </datalist>
                            </div>
                        </div>

                        <div class="modal-actions" style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                            <a href="{{ route('products') }}" class="modal-btn" style="padding:10px 20px; border:1px solid #ddd; background:white; border-radius:8px; cursor:pointer; text-decoration:none; color:inherit; display:flex; align-items:center;">Cancel</a>
                            <button type="submit" class="modal-btn primary" style="padding:10px 20px; background:#f39c12; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:600;">Save Price</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
