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
        if (!$user) return; // Don't render if not logged in
        $role = strtolower($user->type ?? 'user'); // Changed from role to type to match User model
        
        // Colors
        $roleColor = match($role) {
            'admin' => '#e74c3c',
            'vendor' => '#2c3e50', 
            default => '#3498db',
        };
        $roleBg = match($role) {
            'admin' => '#fdedec',
            'vendor' => '#f1f2f6', 
            default => '#ebf5fb',
        };
        

    @endphp

    <div class="modal-body" style="padding: 0 24px 24px;">
      
      <!-- Top Section: Avatar, Info, Edit -->
      <div style="display: flex; align-items: flex-start; gap: 15px; margin-bottom: 25px; position: relative;">
        <!-- Avatar -->
         @if($user->avatar)
          <img src="{{ asset('storage/' . $user->avatar) }}" class="avatar" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        @else
          <div class="avatar" style="width: 80px; height: 80px; border-radius: 50%; background: #e74c3c; color: white; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: bold; box-shadow: 0 4px 10px rgba(231, 76, 60, 0.3);">{{ substr($user->name ?? 'U', 0, 1) }}</div>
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
        @if($role === 'vendor')
        <button id="profileEditBtn" onclick="enterProfileEditMode()" style="background: #f8f9fa; border: none; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 600; color: #2c3e50; cursor: pointer; display: flex; align-items: center; gap: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
          <span>✏️</span> Edit
        </button>
        @endif
      </div>

      <!-- View Mode: Details List & Stats -->
      <div id="profileInfo">
        <div style="display: flex; flex-direction: column; gap: 15px;">
          <!-- Shared Personal Info -->
           @php
            if (!function_exists('renderProfileRow')) {
                function renderProfileRow($label, $value, $isBold = false) {
                     $valStyle = $isBold ? 'font-weight: 600; color: #2c3e50;' : 'color: #2c3e50;';
                     $displayValue = $value ?: 'Not set';
                     $finalValStyle = $value ? $valStyle : 'color: #95a5a6; font-style: italic;';
                     
                     echo '<div style="display: flex; justify-content: space-between; align-items: center; font-size: 14px; padding-bottom: 12px; border-bottom: 1px solid #f1f2f6;">
                            <div style="color: #95a5a6;">' . $label . '</div>
                            <div style="' . $finalValStyle . '">' . $displayValue . '</div>
                          </div>';
                }
            }
          @endphp


          {{ renderProfileRow('Phone', $user->phone) }}
          {{ renderProfileRow('Location', $user->address) }}
          {{ renderProfileRow('Account type (vendor)', ucfirst($role)) }}
          {{ renderProfileRow('Bio', $user->bio) }}



        </div>
      </div>

      <!-- Edit Form (Hidden by default) -->
      <form id="profileEditForm" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" style="display:none; margin-top:10px;">
          @csrf
          <div style="display:grid; grid-template-columns: 1fr; gap: 15px; margin-bottom: 15px;">
            <div>
              <label style="font-size: 12px; color: #95a5a6; margin-bottom: 4px; display: block;">Phone</label>
              <input class="input" name="phone" value="{{ $user->phone }}" style="margin-bottom: 0;" placeholder="01xxxxxxxxx" />
            </div>
          </div>

          <div style="margin-bottom: 15px;">
             <label style="font-size: 12px; color: #95a5a6; margin-bottom: 4px; display: block;">Location</label>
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
        <button class="modal-btn primary" id="profileOkBtn" onclick="closeProfileModal()">OK</button>
      </div>

    </div>
  </div>
</div>

<style>
    /* Dark mode support for Profile Modal */
    body.dark-mode #profileOverlay .modal {
        background: #2c3e50 !important;
        color: #ecf0f1 !important;
    }
    body.dark-mode #profileOverlay .modal-header {
        background: #2c3e50 !important;
    }
    body.dark-mode #profileOverlay .modal-title {
        color: #ecf0f1 !important;
    }
    body.dark-mode #profileOverlay .modal-close {
        background: #34495e !important;
        color: #bdc3c7 !important;
    }
    body.dark-mode #profileOverlay #profileInfo > div > div {
        border-bottom-color: #34495e !important;
    }
    body.dark-mode #profileOverlay #profileInfo [style*="color: #2c3e50"] {
        color: #ecf0f1 !important;
    }
    body.dark-mode #profileOverlay #profileEditBtn {
        background: #34495e !important;
        color: #ecf0f1 !important;
    }
    body.dark-mode #profileOverlay .input {
        background: #34495e !important;
        border-color: #465d70 !important;
        color: #ecf0f1 !important;
    }
    body.dark-mode #profileOverlay .input::placeholder {
        color: #7f8c8d !important;
    }
    body.dark-mode #profileOverlay .modal-btn:not(.primary) {
        background: #34495e !important;
        color: #bdc3c7 !important;
    }
</style>

<script>
    // Define the global functions needed to open/close this specific modal
    window.openGlobalProfileModal = function() {
        const overlay = document.getElementById('profileOverlay');
        if (overlay) {
            overlay.classList.add('show');
        }
    };

    window.closeGlobalProfileModal = function() {
        const overlay = document.getElementById('profileOverlay');
        if (overlay) overlay.classList.remove('show');
        if (typeof cancelProfileEdit === 'function') cancelProfileEdit();
    };

    // Alias for main.js compatibility if needed
    window.closeProfileModal = window.closeGlobalProfileModal;
    window.openProfileModal = window.openGlobalProfileModal;
</script>
