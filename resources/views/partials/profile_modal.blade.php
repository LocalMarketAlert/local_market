<!-- Profile Modal -->
<div id="profileOverlay" class="modal-overlay">
  <div class="modal" style="border-radius: 20px; padding: 0; overflow: hidden; max-width: 400px; width: 100%;">
    
    <!-- Header -->
    <div class="modal-header" style="background: white; padding: 20px 24px 10px; border-bottom: none; display: flex; align-items: center; justify-content: space-between;">
      <div class="modal-title" style="font-size: 20px; font-weight: 800; color: #2c3e50;">My profile</div>
      <button class="modal-close" onclick="closeProfileModal()" style="background: #f1f2f6; width: 30px; height: 30px; border-radius: 50%; border: none; font-size: 18px; display: flex; align-items: center; justify-content: center; color: #7f8c8d; cursor: pointer;">×</button>
    </div>

    @php
        $user = Auth::user();
        $role = strtolower($user->role ?? 'user');
        
        // Colors
        $roleColor = match($role) {
            'admin' => '#e74c3c', // Red (or Black as requested? User said "Dark red or black") -> Dark Red
            'vendor' => '#2c3e50', // Dark
            default => '#3498db', // Blue for User (or Gray) -> Blue
        };
        $roleBg = match($role) {
            'admin' => '#fdedec',
            'vendor' => '#f1f2f6', 
            default => '#ebf5fb',
        };
        
        // Stats Calculation
        $stats = [];
        if ($role === 'admin') {
            $stats['Total Users'] = \App\Models\User::count();
            $stats['Total Vendors'] = \App\Models\User::where('role', 'vendor')->count();
            $stats['Total Products'] = \App\Models\Commodity::count();
            $stats['Total Bookings'] = 0; // Demo
        } elseif ($role === 'vendor') {
            $stats['Products Listed'] = $user->products()->count();
            $avg = $user->products()->avg('price_amount');
            $stats['Average Price'] = $avg ? number_format($avg, 0) . ' EGP' : 'N/A';
            
            $min = $user->products()->min('price_amount');
            $max = $user->products()->max('price_amount');
            $stats['Price Range'] = ($min && $max) ? number_format($min, 0) . ' - ' . number_format($max, 0) : 'N/A';
            
            $stats['Bookings (demo)'] = 0;
        } else {
            // User
            $stats['Role'] = 'User'; // Redundant with badge but requested in stats section? "Role -> User"
            $stats['My Bookings'] = 0;
            $stats['Favorite Items'] = \App\Models\Favorite::where('user_id', $user->id)->count();
            $stats['Member Since'] = $user->created_at->format('M d, Y');
        }
    @endphp

    <div class="modal-body" style="padding: 0 24px 24px;">
      
      <!-- Top Section: Avatar, Info, Edit -->
      <div style="display: flex; align-items: flex-start; gap: 15px; margin-bottom: 25px; position: relative;">
        <!-- Avatar -->
         @if($user->avatar)
          <img src="{{ asset('storage/' . $user->avatar) }}" class="avatar" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        @else
          <div class="avatar" style="width: 50px; height: 50px; border-radius: 50%; background: #e74c3c; color: white; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: bold; box-shadow: 0 4px 10px rgba(231, 76, 60, 0.3);">{{ substr($user->name ?? 'U', 0, 1) }}</div>
        @endif

        <div style="flex: 1;">
          <div style="font-weight: 700; font-size: 16px; color: #2c3e50; line-height: 1.2;">{{ $user->name }}</div>
          <div style="font-size: 13px; color: #7f8c8d; margin-bottom: 8px;">{{ $user->email }}</div>
          
          <!-- Role Badge -->
          <div style="display: inline-block; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 6px; background: {{ $roleBg }}; color: {{ $roleColor }}; text-transform: uppercase; letter-spacing: 0.5px;">
            {{ ucfirst($role) }}
          </div>
        </div>

        <!-- Edit Button -->
        <button id="profileEditBtn" onclick="enterProfileEditMode()" style="background: #f8f9fa; border: none; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 600; color: #2c3e50; cursor: pointer; display: flex; align-items: center; gap: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
          <span>✏️</span> Edit
        </button>
      </div>

      <!-- View Mode: Details List & Stats -->
      <div id="profileInfo">
        <div style="display: flex; flex-direction: column; gap: 15px;">
          <!-- Shared Personal Info -->
           @php
            function renderProfileRow($label, $value, $isBold = false) {
                 $valStyle = $isBold ? 'font-weight: 600; color: #2c3e50;' : 'color: #2c3e50;';
                 $displayValue = $value ?: 'Not set';
                 $finalValStyle = $value ? $valStyle : 'color: #95a5a6; font-style: italic;';
                 
                 echo '<div style="display: flex; justify-content: space-between; align-items: center; font-size: 14px; padding-bottom: 12px; border-bottom: 1px solid #f1f2f6;">
                        <div style="color: #95a5a6;">' . $label . '</div>
                        <div style="' . $finalValStyle . '">' . $displayValue . '</div>
                      </div>';
            }
          @endphp

          {{ renderProfileRow('Phone', $user->phone) }}
          {{ renderProfileRow('Company', $user->company) }}
          {{ renderProfileRow('Address', $user->address) }}
          {{ renderProfileRow('Bio', $user->bio) }}

          <!-- Role Specific Stats -->
          <div style="margin-top: 10px; padding-top: 10px; border-top: 2px solid #f1f2f6;">
              <div style="font-size: 12px; font-weight: 700; color: #95a5a6; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">Statistics</div>
              
              <div style="display: flex; justify-content: space-between; align-items: center; font-size: 14px; padding-bottom: 12px; border-bottom: 1px solid #f1f2f6;">
                 <div style="color: #95a5a6;">Role</div>
                 <div style="font-weight: 600; color: #2c3e50;">{{ ucfirst($role) }}</div>
              </div>

              @foreach($stats as $label => $value)
                  @if($label !== 'Role')
                      <div style="display: flex; justify-content: space-between; align-items: center; font-size: 14px; padding-bottom: 12px; border-bottom: 1px solid #f1f2f6;">
                         <div style="color: #95a5a6;">{{ $label }}</div>
                         <div style="font-weight: 600; color: #2c3e50;">{{ $value }}</div>
                      </div>
                  @endif
              @endforeach
          </div>

          <!-- Role Specific Actions -->
          <div style="margin-top: 10px; display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
              @if($role === 'admin')
                  <button onclick="window.location.href='{{ route('vendors') }}'" style="background: #eaf2f8; color: #3498db; border: none; padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer;">Manage Users</button>
                  <button onclick="window.location.href='{{ route('products') }}'" style="background: #eaf2f8; color: #3498db; border: none; padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer;">Manage Products</button>
              @elseif($role === 'vendor')
                  <button onclick="closeProfileModal(); openAddProductModal()" style="background: #eafaf1; color: #2ecc71; border: none; padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer;">Add Product</button>
                  <button style="background: #f4f6f7; color: #7f8c8d; border: none; padding: 12px; border-radius: 8px; font-weight: 600; cursor: not-allowed;">My Bookings</button>
              @else
                  <button style="background: #f4f6f7; color: #7f8c8d; border: none; padding: 12px; border-radius: 8px; font-weight: 600; cursor: not-allowed;">My Bookings</button>
                  <button onclick="window.location.href='{{ route('favorites') }}'" style="background: #fdedec; color: #e74c3c; border: none; padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer;">My Favorites</button>
              @endif
          </div>

        </div>
      </div>

      <!-- Edit Form (Hidden by default) -->
      <form id="profileEditForm" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" style="display:none; margin-top:10px;">
          @csrf
          <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            <div>
              <label style="font-size: 12px; color: #95a5a6; margin-bottom: 4px; display: block;">Phone</label>
              <input class="input" name="phone" value="{{ $user->phone }}" style="margin-bottom: 0;" placeholder="01xxxxxxxxx" />
            </div>
            <div>
              <label style="font-size: 12px; color: #95a5a6; margin-bottom: 4px; display: block;">Company</label>
              <input class="input" name="company" value="{{ $user->company }}" style="margin-bottom: 0;" placeholder="Company Name" />
            </div>
          </div>

          <div style="margin-bottom: 15px;">
             <label style="font-size: 12px; color: #95a5a6; margin-bottom: 4px; display: block;">Address</label>
             <input class="input" name="address" value="{{ $user->address }}" style="margin-bottom: 0;" placeholder="City, Area" />
          </div>

          <div style="margin-bottom: 15px;">
             <label style="font-size: 12px; color: #95a5a6; margin-bottom: 4px; display: block;">Bio</label>
             <textarea class="input" name="bio" rows="3" style="margin-bottom: 0;">{{ $user->bio }}</textarea>
          </div>

          <div style="margin-bottom: 5px;">
             <label style="font-size: 12px; color: #95a5a6; margin-bottom: 4px; display: block;">Profile Image</label>
             <input class="input" type="file" name="avatar" accept="image/*" style="padding: 10px;" />
          </div>
      </form>
      
      <!-- Footer Actions -->
      <div class="modal-actions" style="margin-top: 20px; display: flex; justify-content: flex-end; gap: 10px;">
        <button class="modal-btn" id="profileCancelBtn" onclick="cancelProfileEdit()" style="display:none; background: #f1f2f6; color: #7f8c8d; border-radius: 8px; padding: 10px 20px;">Cancel</button>
        <button class="modal-btn primary" id="profileSaveBtn" onclick="saveProfileEdits()" style="display:none; background: #e74c3c; color: white; border-radius: 8px; padding: 10px 20px; box-shadow: 0 4px 10px rgba(231, 76, 60, 0.2);">Save</button>
        <button class="modal-btn primary" id="profileOkBtn" onclick="closeProfileModal()" style="background: #e74c3c; color: white; border-radius: 8px; padding: 10px 25px; box-shadow: 0 4px 10px rgba(231, 76, 60, 0.2); font-weight: 700;">OK</button>
      </div>

    </div>
  </div>
</div>
