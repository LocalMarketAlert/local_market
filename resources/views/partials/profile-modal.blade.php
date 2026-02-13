<!-- Global Profile Modal -->
<div class="modal-overlay" id="globalProfileModalOverlay">
    <div class="modal" id="globalProfileModal">
        <div class="modal-header">
            <h3>My profile</h3>
            <button class="close-modal-btn" onclick="closeGlobalProfileModal()">×</button>
        </div>
        
        <div class="modal-body">
            <!-- Loading State -->
            <div id="profileLoading" style="text-align:center; padding:20px;">
                <div class="spinner"></div> Loading...
            </div>

            <!-- Profile Content -->
            <div id="profileContent" style="display:none;">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <span id="profileAvatarInitial">U</span>
                        <img id="profileAvatarImg" src="" style="display:none; width:100%; height:100%; object-fit:cover; border-radius:50%;">
                    </div>
                    <div class="profile-info-text">
                        <div class="profile-name" id="displayProfileName">User Name</div>
                        <div class="profile-email" id="displayProfileEmail">email@example.com</div>
                        <span class="profile-role" id="displayProfileRole">USER</span>
                    </div>
                    <button class="edit-profile-btn" id="editProfileBtn" onclick="toggleProfileEditMode()">
                        ✏️ Edit
                    </button>
                </div>

                <!-- View Mode -->
                <div id="profileViewMode">
                    <div class="profile-details-list">
                        <div class="detail-row">
                            <span class="label">Phone</span>
                            <span class="value" id="viewPhone">Not set</span>
                        </div>
                        <div class="detail-row">
                            <span class="label">Company</span>
                            <span class="value" id="viewCompany">Not set</span>
                        </div>
                        <div class="detail-row">
                            <span class="label">Address</span>
                            <span class="value" id="viewAddress">Not set</span>
                        </div>
                        <div class="detail-row">
                            <span class="label">Bio</span>
                            <span class="value" id="viewBio">Not set</span>
                        </div>
                    </div>

                    <div class="profile-stats">
                        <div class="detail-row">
                            <span class="label">Role</span>
                            <span class="value" id="viewRole">User</span>
                        </div>
                        <div class="detail-row">
                            <span class="label">Products Listed</span>
                            <span class="value" id="statProductsCount">0</span>
                        </div>
                        <div class="detail-row">
                            <span class="label">Average Price</span>
                            <span class="value" id="statAvgPrice">0 EGP</span>
                        </div>
                         <div class="detail-row">
                            <span class="label">Price Range</span>
                            <span class="value" id="statPriceRange">0 EGP - 0 EGP</span>
                        </div>
                    </div>
                </div>

                <!-- Edit Mode Form -->
                <form id="profileEditForm" style="display:none;" onsubmit="submitProfileUpdate(event)">
                    @csrf
                    <div class="form-group">
                        <label>Avatar</label>
                        <input type="file" name="avatar" accept="image/*" class="form-input">
                    </div>
                     <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" id="editPhone" class="form-input" placeholder="01xxxxxxxxx">
                    </div>
                    <div class="form-group">
                        <label>Company</label>
                        <input type="text" name="company" id="editCompany" class="form-input" placeholder="Company Name">
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" id="editAddress" class="form-input" placeholder="Full Address">
                    </div>
                    <div class="form-group">
                        <label>Bio</label>
                        <textarea name="bio" id="editBio" class="form-input" rows="3" placeholder="Short bio..."></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn-cancel" onclick="toggleProfileEditMode()">Cancel</button>
                        <button type="submit" class="btn-save">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="modal-footer" id="profileFooter">
            <button class="btn-ok" onclick="closeGlobalProfileModal()">OK</button>
        </div>
    </div>
</div>

<style>
    /* Scoped styles for the profile modal to match design */
    #globalProfileModalOverlay { z-index: 9999; }
    #globalProfileModal { max-width: 400px; width: 90%; border-radius: 20px; padding: 0; overflow: hidden; }
    
    .profile-header { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; padding: 20px 20px 0; }
    .profile-avatar { width: 60px; height: 60px; background: #e74c3c; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; font-weight: bold; flex-shrink: 0; }
    .profile-info-text { flex: 1; }
    .profile-name { font-weight: 700; font-size: 16px; color: #2c3e50; }
    .profile-email { font-size: 13px; color: #7f8c8d; margin-bottom: 5px; }
    .profile-role { display: inline-block; background: #f1f2f6; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 700; color: #2c3e50; text-transform: uppercase; letter-spacing: 0.5px; }
    
    .edit-profile-btn { border: none; background: #ecf0f1; padding: 8px 16px; border-radius: 20px; cursor: pointer; font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 5px; transition: 0.2s; }
    .edit-profile-btn:hover { background: #dfe6e9; }

    .modal-body { padding: 0 20px; max-height: 70vh; overflow-y: auto; }
    
    .detail-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f1f1f1; font-size: 14px; }
    .detail-row:last-child { border-bottom: none; }
    .detail-row .label { color: #95a5a6; }
    .detail-row .value { font-weight: 600; color: #2c3e50; text-align: right; }

    .profile-stats { margin-top: 20px; border-top: 1px solid #eee; padding-top: 10px; }

    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; font-size: 12px; color: #7f8c8d; margin-bottom: 5px; }
    .form-input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; box-sizing: border-box; }
    .form-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
    
    .btn-save { background: #e74c3c; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; }
    .btn-cancel { background: transparent; color: #7f8c8d; border: 1px solid #ddd; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; }

    .modal-footer { padding: 20px; justify-content: flex-end; border-top: none; }
    .btn-ok { background: #e74c3c; color: white; border: none; padding: 10px 30px; border-radius: 25px; font-weight: 700; cursor: pointer; width: 100%; }

    /* Dark mode support */
    body.dark-mode #globalProfileModal { background: #2c3e50; color: #ecf0f1; }
    body.dark-mode .profile-name { color: #ecf0f1; }
    body.dark-mode .detail-row { border-bottom-color: #34495e; }
    body.dark-mode .detail-row .value { color: #ecf0f1; }
    body.dark-mode .edit-profile-btn { background: #34495e; color: #ecf0f1; }
    body.dark-mode .form-input { background: #34495e; border-color: #465d70; color: white; }
    body.dark-mode .profile-role { background: #34495e; color: #ecf0f1; }
</style>

<script>
    const globalProfileModalOverlay = document.getElementById('globalProfileModalOverlay');
    const profileContent = document.getElementById('profileContent');
    const profileLoading = document.getElementById('profileLoading');
    const profileViewMode = document.getElementById('profileViewMode');
    const profileEditForm = document.getElementById('profileEditForm');
    const profileFooter = document.getElementById('profileFooter');
    let isProfileEditMode = false;

    function openGlobalProfileModal() {
        globalProfileModalOverlay.classList.add('show');
        loadProfileData();
    }

    function closeGlobalProfileModal() {
        globalProfileModalOverlay.classList.remove('show');
        resetProfileModal();
    }

    function resetProfileModal() {
        isProfileEditMode = false;
        profileEditForm.style.display = 'none';
        profileViewMode.style.display = 'block';
        profileFooter.style.display = 'flex';
        document.getElementById('editProfileBtn').style.display = 'flex';
    }

    function toggleProfileEditMode() {
        isProfileEditMode = !isProfileEditMode;
        if (isProfileEditMode) {
            profileViewMode.style.display = 'none';
            profileEditForm.style.display = 'block';
            profileFooter.style.display = 'none'; // Hide OK button in edit mode
            document.getElementById('editProfileBtn').style.display = 'none';
            
            // Populate form with current values
            document.getElementById('editPhone').value = document.getElementById('viewPhone').innerText !== 'Not set' ? document.getElementById('viewPhone').innerText : '';
            document.getElementById('editCompany').value = document.getElementById('viewCompany').innerText !== 'Not set' ? document.getElementById('viewCompany').innerText : '';
            document.getElementById('editAddress').value = document.getElementById('viewAddress').innerText !== 'Not set' ? document.getElementById('viewAddress').innerText : '';
            document.getElementById('editBio').value = document.getElementById('viewBio').innerText !== 'Not set' ? document.getElementById('viewBio').innerText : '';
        } else {
            resetProfileModal();
        }
    }

    function loadProfileData() {
        profileLoading.style.display = 'block';
        profileContent.style.display = 'none';

        fetch('{{ route("profile.data") }}')
            .then(response => response.json())
            .then(data => {
                const user = data.user;
                const stats = data.stats;

                // Header
                document.getElementById('displayProfileName').innerText = user.name;
                document.getElementById('displayProfileEmail').innerText = user.email;
                document.getElementById('displayProfileRole').innerText = user.type.toUpperCase();
                
                if (user.avatar) {
                    document.getElementById('profileAvatarInitial').style.display = 'none';
                    const img = document.getElementById('profileAvatarImg');
                    img.src = '{{ asset("storage") }}/' + user.avatar;
                    img.style.display = 'block';
                } else {
                     document.getElementById('profileAvatarInitial').style.display = 'block';
                     document.getElementById('profileAvatarInitial').innerText = user.name.charAt(0).toUpperCase();
                     document.getElementById('profileAvatarImg').style.display = 'none';
                }

                // Details
                setTextOrNotSet('viewPhone', user.phone);
                setTextOrNotSet('viewCompany', user.company);
                setTextOrNotSet('viewAddress', user.address);
                setTextOrNotSet('viewBio', user.bio);
                
                // Stats
                document.getElementById('viewRole').innerText = user.type.charAt(0).toUpperCase() + user.type.slice(1);
                document.getElementById('statProductsCount').innerText = stats.products_count;
                document.getElementById('statAvgPrice').innerText = Math.round(stats.average_price) + ' EGP';
                document.getElementById('statPriceRange').innerText = stats.price_range_min + ' EGP - ' + stats.price_range_max + ' EGP';

                profileLoading.style.display = 'none';
                profileContent.style.display = 'block';
            })
            .catch(err => {
                console.error(err);
                profileLoading.innerHTML = '<span style="color:red">Failed to load profile</span>';
            });
    }

    function setTextOrNotSet(elementId, value) {
        document.getElementById(elementId).innerText = value ? value : 'Not set';
    }

    function submitProfileUpdate(event) {
        event.preventDefault();
        const formData = new FormData(event.target);

        fetch('{{ route("profile.update") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}' // Ensure this token is available
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Refresh data to show updates
                loadProfileData();
                toggleProfileEditMode();
                // Optional: Update avatar in navbar if it changed
                if (data.avatar_url) {
                    const navAvatar = document.querySelector('.user-info .avatar'); // Assuming this selector
                    if (navAvatar) {
                        if (navAvatar.tagName === 'IMG') {
                            navAvatar.src = data.avatar_url;
                        } else {
                            // Convert div avatar to img avatar if needed, logic might be complex so simplest is reload page
                            // But for now, let's just rely on profile modal update
                        }
                    }
                }
            } else {
                alert('Update failed');
            }
        })
        .catch(err => console.error('Error updating profile:', err));
    }
</script>
