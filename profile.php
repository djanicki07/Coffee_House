<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Require login to access profile
requireLogin();

// Get current user data
$user = getCurrentUser($conn);

// Get total orders count
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM `Order` WHERE CustomerID = ?");
$stmt->bind_param("i", $_SESSION['customer_id']);
$stmt->execute();
$result = $stmt->get_result();
$total_orders = $result->fetch_assoc()['total'];
$stmt->close();

// Get member since date
$member_since = date('M Y', strtotime($user['created_at'] ?? 'now'));

// Get flash message if any
$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - Coffee House</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <!-- MAIN CONTENT -->
    <div class="container my-4">
        
        <?php if ($flash): ?>
            <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($flash['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- PAGE HEADER -->
        <div class="text-center mb-3">
            <h1 class="page-title" style="font-size: 2.5rem; margin-bottom: 0.25rem;">My Profile</h1>
            <p class="lead" style="color: #481f01; font-size: 1rem;">Manage your account settings and preferences</p>
        </div>

        <div class="row">
            <!-- LEFT SIDEBAR -->
            <div class="col-lg-4 mb-3">
                <!-- Profile Card -->
                <div class="card profile-card mb-3">
                    <div class="card-body text-center">
                        <div class="profile-avatar mb-3" id="profileAvatarContainer" style="position: relative; cursor: pointer;" onclick="document.getElementById('profilePictureInput').click();">
                            <?php if (isset($user['ProfilePicture']) && !empty($user['ProfilePicture'])): ?>
                                <img src="uploads/profiles/<?php echo htmlspecialchars($user['ProfilePicture']); ?>" alt="Profile" id="profileAvatarImage" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                            <?php else: ?>
                                <i class="bi bi-person-circle" id="profileAvatarIcon"></i>
                            <?php endif; ?>
                            <div style="position: absolute; bottom: 0; right: 0; background: #cfa45a; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-camera" style="color: #481f01; font-size: 0.9rem;"></i>
                            </div>
                        </div>
                        <input type="file" id="profilePictureInput" accept="image/*" style="display: none;">
                        <h4 class="profile-name"><?php echo htmlspecialchars($user['Username']); ?></h4>
                        <p class="profile-email"><?php echo htmlspecialchars($user['Email']); ?></p>
                        <p class="profile-member-since">
                            <i class="bi bi-calendar-check"></i> Member since <?php echo $member_since; ?>
                        </p>
                        <a href="dashboard.php" class="btn btn-dashboard w-100 mb-2">
                            <i class="bi bi-speedometer2"></i> View Dashboard
                        </a>
                        <a href="logout.php" class="btn btn-logout w-100">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="card profile-card mb-3">
                    <div class="card-body">
                        <h5 class="profile-section-title"><i class="bi bi-graph-up"></i> Quick Stats</h5>
                        <div class="stat-item">
                            <span>Total Orders</span>
                            <strong><?php echo $total_orders; ?></strong>
                        </div>
                        <div class="stat-item">
                            <span>Customer ID</span>
                            <strong>#<?php echo $user['CustomerID']; ?></strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT CONTENT - Tabbed Interface -->
            <div class="col-lg-8">
                <!-- Tab Navigation -->
                <ul class="nav nav-tabs profile-tabs mb-3" id="profileTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab">
                            <i class="bi bi-person-vcard"></i> Personal Info
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab">
                            <i class="bi bi-shield-lock"></i> Security
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="preferences-tab" data-bs-toggle="tab" data-bs-target="#preferences" type="button" role="tab">
                            <i class="bi bi-sliders"></i> Preferences
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content" id="profileTabContent">
                    <!-- Personal Information Tab -->
                    <div class="tab-pane fade show active" id="personal" role="tabpanel">
                        <div class="card profile-card mb-3">
                            <div class="card-body">
                                <h5 class="profile-section-title"><i class="bi bi-person-vcard"></i> Personal Information</h5>
                                
                                <form id="personalInfoForm">
                                    <input type="hidden" name="action" value="update_personal">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label profile-label">Username</label>
                                            <input type="text" class="form-control profile-input" value="<?php echo htmlspecialchars($user['Username']); ?>" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label profile-label">Customer ID</label>
                                            <input type="text" class="form-control profile-input" value="#<?php echo $user['CustomerID']; ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label profile-label">Email Address</label>
                                        <input type="email" name="email" class="form-control profile-input" value="<?php echo htmlspecialchars($user['Email']); ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label profile-label">Phone Number</label>
                                        <input type="tel" name="phone" class="form-control profile-input" value="<?php echo htmlspecialchars($user['PhoneNumber'] ?? ''); ?>" placeholder="Enter phone number">
                                    </div>

                                    <button type="submit" class="btn btn-save">
                                        <i class="bi bi-check-circle"></i> Save Changes
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Delivery Addresses -->
                        <div class="card profile-card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="profile-section-title mb-0"><i class="bi bi-geo-alt"></i> Delivery Addresses</h5>
                                    <button class="btn btn-add-small" onclick="showAddAddressModal()"><i class="bi bi-plus"></i> Add New</button>
                                </div>

                                <div id="addressesList">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i> Loading addresses...
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Methods -->
                        <div class="card profile-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="profile-section-title mb-0"><i class="bi bi-credit-card"></i> Payment Methods</h5>
                                    <button class="btn btn-add-small" onclick="showAddPaymentModal()"><i class="bi bi-plus"></i> Add Card</button>
                                </div>

                                <div id="paymentsList">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i> Loading payment methods...
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Security Tab -->
                    <div class="tab-pane fade" id="security" role="tabpanel">
                        <div class="card profile-card mb-3">
                            <div class="card-body">
                                <h5 class="profile-section-title"><i class="bi bi-shield-lock"></i> Change Password</h5>
                                <form id="changePasswordForm">
                                    <input type="hidden" name="action" value="change_password">
                                    <div class="mb-3">
                                        <label class="form-label profile-label">Current Password</label>
                                        <input type="password" name="current_password" class="form-control profile-input" placeholder="Enter current password" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label profile-label">New Password</label>
                                        <input type="password" name="new_password" class="form-control profile-input" placeholder="Enter new password" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label profile-label">Confirm New Password</label>
                                        <input type="password" name="confirm_password" class="form-control profile-input" placeholder="Confirm new password" required>
                                    </div>

                                    <button type="submit" class="btn btn-save">
                                        <i class="bi bi-key"></i> Update Password
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Account Actions -->
                        <div class="card profile-card">
                            <div class="card-body">
                                <h5 class="profile-section-title"><i class="bi bi-gear"></i> Account Actions</h5>
                                
                                <div class="d-flex gap-2 flex-wrap">
                                    <button class="btn btn-action">
                                        <i class="bi bi-download"></i> Download My Data
                                    </button>
                                    <button class="btn btn-action">
                                        <i class="bi bi-file-text"></i> Privacy Policy
                                    </button>
                                    <button class="btn btn-delete-account">
                                        <i class="bi bi-x-circle"></i> Delete Account
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Preferences Tab -->
                    <div class="tab-pane fade" id="preferences" role="tabpanel">
                        <div class="card profile-card">
                            <div class="card-body">
                                <h5 class="profile-section-title"><i class="bi bi-sliders"></i> Notification Preferences</h5>
                                <form id="preferencesForm">
                                    <input type="hidden" name="action" value="update_preferences">
                                    <div class="preference-item">
                                        <div>
                                            <strong>Email Notifications</strong>
                                            <p class="preference-desc">Receive order updates and promotions</p>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input preference-switch" name="email_notifications" type="checkbox" checked>
                                        </div>
                                    </div>

                                    <div class="preference-item">
                                        <div>
                                            <strong>SMS Notifications</strong>
                                            <p class="preference-desc">Get text messages for order status</p>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input preference-switch" name="sms_notifications" type="checkbox">
                                        </div>
                                    </div>

                                    <div class="preference-item">
                                        <div>
                                            <strong>Marketing Communications</strong>
                                            <p class="preference-desc">Receive special offers and deals</p>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input preference-switch" name="marketing" type="checkbox" checked>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-save mt-3">
                                        <i class="bi bi-check-circle"></i> Save Preferences</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <?php include 'includes/footer.php'; ?>

    <!-- Toast Notification -->
    <div id="toast" class="toast-notification">
        <i class="bi bi-check-circle-fill"></i>
        <span id="toast-message"></span>
    </div>

    <!-- Add Address Modal -->
    <div id="addAddressModal" class="confirm-modal" style="display: none;">
        <div class="confirm-modal-content">
            <div class="confirm-modal-header">
                <i class="bi bi-geo-alt-fill"></i>
                <h3>Add Delivery Address</h3>
            </div>
            <div class="confirm-modal-body">
                <form id="addAddressForm">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label profile-label">Address Label</label>
                        <input type="text" name="label" class="form-control profile-input" placeholder="e.g. Home, Work" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label profile-label">Full Address</label>
                        <textarea name="address" class="form-control profile-input" rows="3" placeholder="Enter full address" required></textarea>
                    </div>
                </form>
            </div>
            <div class="confirm-modal-footer">
                <button type="button" class="btn-confirm-cancel" onclick="closeAddAddressModal()">
                    <i class="bi bi-x-circle"></i> Cancel
                </button>
                <button type="button" class="btn-confirm-yes" onclick="submitAddAddress()">
                    <i class="bi bi-check-circle"></i> Add Address
                </button>
            </div>
        </div>
    </div>

    <!-- Add Payment Modal -->
    <div id="addPaymentModal" class="confirm-modal" style="display: none;">
        <div class="confirm-modal-content">
            <div class="confirm-modal-header">
                <i class="bi bi-credit-card-fill"></i>
                <h3>Add Payment Method</h3>
            </div>
            <div class="confirm-modal-body">
                <form id="addPaymentForm">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label profile-label">Card Type</label>
                        <select name="card_type" class="form-control profile-input" required>
                            <option value="">Select card type</option>
                            <option value="Visa">Visa</option>
                            <option value="Mastercard">Mastercard</option>
                            <option value="Amex">American Express</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label profile-label">Last 4 Digits</label>
                        <input type="text" name="last_four" class="form-control profile-input" placeholder="1234" maxlength="4" pattern="\d{4}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label profile-label">Expiry Date</label>
                        <input type="text" name="expiry" class="form-control profile-input" placeholder="MM/YY" maxlength="5" pattern="\d{2}/\d{2}" required>
                    </div>
                </form>
            </div>
            <div class="confirm-modal-footer">
                <button type="button" class="btn-confirm-cancel" onclick="closeAddPaymentModal()">
                    <i class="bi bi-x-circle"></i> Cancel
                </button>
                <button type="button" class="btn-confirm-yes" onclick="submitAddPayment()">
                    <i class="bi bi-check-circle"></i> Add Card
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toast notification function
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toast-message');
            
            toastMessage.textContent = message;
            toast.className = 'toast-notification show ' + (type === 'error' ? 'toast-error' : '');
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Profile picture upload
        document.getElementById('profilePictureInput')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            // Show confirmation dialog
            if (!confirm('Do you want to upload "' + file.name + '" as your profile picture?')) {
                e.target.value = ''; // Clear the input
                return;
            }

            // Validate file type
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                alert('Please select a valid image file (JPG, PNG, or WEBP)');
                e.target.value = '';
                return;
            }

            // Validate file size (5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('File size must be less than 5MB');
                e.target.value = '';
                return;
            }

            // Show uploading feedback
            showToast('Uploading profile picture...', 'info');

            const formData = new FormData();
            formData.append('action', 'upload_profile_picture');
            formData.append('profile_picture', file);

            console.log('Uploading file:', file.name, 'Size:', file.size, 'Type:', file.type);

            fetch('update_profile.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    showToast(data.message);
                    // Update the avatar image
                    const avatarContainer = document.getElementById('profileAvatarContainer');
                    const icon = document.getElementById('profileAvatarIcon');
                    if (icon) icon.remove();
                    
                    let img = document.getElementById('profileAvatarImage');
                    if (!img) {
                        img = document.createElement('img');
                        img.id = 'profileAvatarImage';
                        img.style.cssText = 'width: 100%; height: 100%; border-radius: 50%; object-fit: cover;';
                        avatarContainer.insertBefore(img, avatarContainer.firstChild);
                    }
                    img.src = 'uploads/profiles/' + data.filename + '?' + new Date().getTime();
                    
                    // Show success alert
                    alert('Profile picture updated successfully! The page will refresh.');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showToast(data.message, 'error');
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                showToast('Failed to upload profile picture', 'error');
                alert('Failed to upload profile picture. Please check the console for details.');
            });
        });

        // Personal info form submission
        document.getElementById('personalInfoForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch('update_profile.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message);
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => {
                showToast('Failed to update information', 'error');
            });
        });

        // Change password form submission
        document.getElementById('changePasswordForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch('update_profile.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message);
                    this.reset();
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => {
                showToast('Failed to change password', 'error');
            });
        });

        // Preferences form submission
        document.getElementById('preferencesForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch('update_profile.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message);
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => {
                showToast('Failed to save preferences', 'error');
            });
        });

        // Load addresses
        function loadAddresses() {
            fetch('manage_address.php')
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('addressesList');
                if (data.success && data.addresses.length > 0) {
                    container.innerHTML = data.addresses.map(addr => `
                        <div class="address-item-profile">
                            <div class="address-badge-profile">${addr.label}</div>
                            <p class="address-text-profile">${addr.address}</p>
                            <button class="btn btn-delete-small" onclick="deleteAddress('${addr.id}')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </div>
                    `).join('');
                } else {
                    container.innerHTML = '<div class="alert alert-info"><i class="bi bi-info-circle"></i> No delivery addresses saved yet.</div>';
                }
            });
        }

        // Load payment methods
        function loadPaymentMethods() {
            fetch('manage_payment.php')
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('paymentsList');
                if (data.success && data.methods.length > 0) {
                    container.innerHTML = data.methods.map(method => `
                        <div class="payment-method-item-profile">
                            <div class="payment-icon-profile">
                                <i class="bi bi-credit-card-2-front"></i>
                            </div>
                            <div class="payment-details-profile">
                                <strong>${method.card_type} ending in ${method.last_four}</strong>
                                <small>Expires ${method.expiry}</small>
                            </div>
                            ${method.is_default ? '<span class="badge bg-success">Default</span>' : ''}
                            <button class="btn btn-delete-small" onclick="deletePayment('${method.id}')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    `).join('');
                } else {
                    container.innerHTML = '<div class="alert alert-info"><i class="bi bi-info-circle"></i> No saved payment methods.</div>';
                }
            });
        }

        // Address modal functions
        function showAddAddressModal() {
            document.getElementById('addAddressModal').style.display = 'flex';
        }

        function closeAddAddressModal() {
            document.getElementById('addAddressModal').style.display = 'none';
            document.getElementById('addAddressForm').reset();
        }

        function submitAddAddress() {
            const form = document.getElementById('addAddressForm');
            const formData = new FormData(form);
            
            fetch('manage_address.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message);
                    closeAddAddressModal();
                    loadAddresses();
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => {
                showToast('Failed to add address', 'error');
            });
        }

        function deleteAddress(id) {
            if (!confirm('Are you sure you want to delete this address?')) return;
            
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('address_id', id);
            
            fetch('manage_address.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message);
                    loadAddresses();
                } else {
                    showToast(data.message, 'error');
                }
            });
        }

        // Payment modal functions
        function showAddPaymentModal() {
            document.getElementById('addPaymentModal').style.display = 'flex';
        }

        function closeAddPaymentModal() {
            document.getElementById('addPaymentModal').style.display = 'none';
            document.getElementById('addPaymentForm').reset();
        }

        function submitAddPayment() {
            const form = document.getElementById('addPaymentForm');
            const formData = new FormData(form);
            
            fetch('manage_payment.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message);
                    closeAddPaymentModal();
                    loadPaymentMethods();
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => {
                showToast('Failed to add payment method', 'error');
            });
        }

        function deletePayment(id) {
            if (!confirm('Are you sure you want to delete this payment method?')) return;
            
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('payment_id', id);
            
            fetch('manage_payment.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message);
                    loadPaymentMethods();
                } else {
                    showToast(data.message, 'error');
                }
            });
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('confirm-modal')) {
                event.target.style.display = 'none';
            }
        }

        // Load addresses and payment methods on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadAddresses();
            loadPaymentMethods();
        });
    </script>
</body>
</html>
