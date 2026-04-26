<?php
// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {

}

// Include database connection
require_once __DIR__ . '/connection.php';

// Check if user is logged in
if (!isset($_SESSION['user_name']) || !isset($_SESSION['user_id'])) {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit;
}

$message = '';
$error = '';

// Handle form submission for updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    
    try {
        // Handle text field updates
        if (isset($_POST['user_name']) && !empty($_POST['user_name'])) {
            $new_name = trim($_POST['user_name']);
            $sql = "UPDATE citycare_users SET full_name = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $new_name, $user_id);
            
            if ($stmt->execute()) {
                $_SESSION['user_name'] = $new_name;
                $message = "Name updated successfully!";
            } else {
                $error = "Failed to update name.";
            }
        }
        
        if (isset($_POST['user_address']) && !empty($_POST['user_address'])) {
            $new_address = trim($_POST['user_address']);
            $sql = "UPDATE citycare_users SET address = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $new_address, $user_id);
            
            if ($stmt->execute()) {
                $_SESSION['user_address'] = $new_address;
                $message = "Address updated successfully!";
            } else {
                $error = "Failed to update address.";
            }
        }
        
        if (isset($_POST['user_email']) && !empty($_POST['user_email'])) {
            $new_email = trim($_POST['user_email']);
            
            // Validate email format
            if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
                $error = "Invalid email format.";
            } else {
                // Check if email already exists for other users
                $check_sql = "SELECT id FROM citycare_users WHERE email = ? AND id != ?";
                $check_stmt = $conn->prepare($check_sql);
                $check_stmt->bind_param("si", $new_email, $user_id);
                $check_stmt->execute();
                $check_result = $check_stmt->get_result();
                
                if ($check_result->num_rows > 0) {
                    $error = "Email already exists for another user.";
                } else {
                    $sql = "UPDATE citycare_users SET email = ? WHERE id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("si", $new_email, $user_id);
                    
                    if ($stmt->execute()) {
                        $_SESSION['user_email'] = $new_email;
                        $message = "Email updated successfully!";
                    } else {
                        $error = "Failed to update email.";
                    }
                }
            }
        }
        
        if (isset($_POST['user_password']) && !empty($_POST['user_password'])) {
            $new_password = $_POST['user_password'];
            
            // Validate password length
            if (strlen($new_password) < 6) {
                $error = "Password must be at least 6 characters long.";
            } else {
                // You can hash the password here if needed
                // $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                
                $sql = "UPDATE citycare_users SET password = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("si", $new_password, $user_id);
                
                if ($stmt->execute()) {
                    $_SESSION['user_password'] = $new_password;
                    $message = "Password updated successfully!";
                } else {
                    $error = "Failed to update password.";
                }
            }
        }
        
        // Handle image upload
        if (isset($_FILES['user_image']) && $_FILES['user_image']['error'] === 0) {
            $upload_dir = 'uploads/';
            
            // Create uploads directory if it doesn't exist
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES['user_image']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($file_extension, $allowed_extensions)) {
                $file_name = time() . '_' . uniqid() . '.' . $file_extension;
                $upload_path = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['user_image']['tmp_name'], $upload_path)) {
                    // Update database
                    $sql = "UPDATE citycare_users SET image = ? WHERE id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("si", $upload_path, $user_id);
                    
                    if ($stmt->execute()) {
                        // Delete old image if exists and different from default
                        if (isset($_SESSION['user_image']) && 
                            $_SESSION['user_image'] !== $upload_path && 
                            file_exists($_SESSION['user_image'])) {
                            unlink($_SESSION['user_image']);
                        }
                        
                        $_SESSION['user_image'] = $upload_path;
                        $message = "Profile image updated successfully!";
                    } else {
                        $error = "Failed to update image in database.";
                        unlink($upload_path); // Delete uploaded file if database update failed
                    }
                } else {
                    $error = "Failed to upload image.";
                }
            } else {
                $error = "Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
            }
        }
        
    } catch (Exception $e) {
        $error = "An error occurred: " . $e->getMessage();
    }
    
    // Redirect to prevent form resubmission
    if (!empty($message)) {
        $_SESSION['success_message'] = $message;
    }
    if (!empty($error)) {
        $_SESSION['error_message'] = $error;
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Get messages from session
if (isset($_SESSION['success_message'])) {
    $message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    $error = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}

// Get user data from database to ensure we have the password
$user_id = $_SESSION['user_id'];
$sql = "SELECT full_name, email, password, address, phone, image, is_user_active FROM citycare_users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user_data = $result->fetch_assoc();
    // Update session with current database values
    $_SESSION['user_name'] = $user_data['full_name'];
    $_SESSION['user_email'] = $user_data['email'];
    $_SESSION['user_password'] = $user_data['password'];
    $_SESSION['user_address'] = $user_data['address'];
    $_SESSION['user_phone'] = $user_data['phone'];
    $_SESSION['user_image'] = $user_data['image'];
    $_SESSION['is_user_active'] = $user_data['is_user_active'];
}

// Access session variables
$user_name = $_SESSION['user_name'] ?? '';
$user_image = $_SESSION['user_image'] ?? 'img/default-avatar.png';
$user_address = $_SESSION['user_address'] ?? '';
$user_phone = $_SESSION['user_phone'] ?? '';
$user_email = $_SESSION['user_email'] ?? '';
$user_password = $_SESSION['user_password'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="img/logo.png">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Medipro CSS -->
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="css/profile.css">
    <link rel="stylesheet" href="css/responsive.css">
    <title>Profile</title>
    <style>
        .edit-icon {
            cursor: pointer;
            color: #007bff;
            margin-left: 10px;
            font-size: 14px;
            transition: color 0.3s ease;
        }
        .edit-icon:hover {
            color: #0056b3;
        }
        .edit-form {
            display: none;
        }
        .edit-form input {
            width: 100%;
            padding: 8px 12px;
            border: 2px solid #007bff;
            border-radius: 5px;
            font-size: 14px;
            margin-top: 5px;
        }
        .edit-actions {
            margin-top: 10px;
        }
        .btn-save, .btn-cancel {
            padding: 5px 15px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
            margin-right: 5px;
        }
        .btn-save {
            background-color: #28a745;
            color: white;
        }
        .btn-cancel {
            background-color: #6c757d;
            color: white;
        }
        .profile-avatar {
            position: relative;
        }
        .avatar-edit {
            position: absolute;
            bottom: 0;
            right: 0;
            background: #007bff;
            color: white;
            border-radius: 50%;
            margin-right: 50px;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
        }
        .avatar-edit:hover {
            background: #0056b3;
        }
        #imageUpload {
            display: none;
        }
        .contact-value-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .profile-name-container {
            display: flex;
            align-items: center;
        }
        .non-editable {
            color: #6c757d;
            font-style: italic;
        }
        .alert {
            margin: 10px 0;
            padding: 10px;
            border-radius: 5px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .password-container {
            position: relative;
            display: flex;
            align-items: center;
        }
        .password-toggle {
            position: absolute;
            right: -40px;
            cursor: pointer;
            color: #6c757d;
            font-size: 14px;
        }
        .password-toggle:hover {
            color: #007bff;
        }
        .password-input {
            padding-right: 35px !important;
        }
        .contact-value.editable {
            color: #333;
            font-style: normal;
        }
        .editable-icon {
            color: #28a745;
            margin-left: 5px;
            font-size: 12px;
        }
    </style>
</head>
<body>
<?php include __DIR__ . '/includes/city_switcher_icon.php'; ?>

    <div class="profile-area">
        <div class="profile-card">
            <!-- Success/Error Messages -->
            <?php if (!empty($message)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <!-- Profile Background -->
            <div class="profile-background">
                <div class="bg-pattern"></div>
                <div class="bg-overlay"></div>
            </div>
            
            <!-- Profile Header -->
            <div class="profile-header">
                <div class="profile-avatar">
                    <img src="<?php echo htmlspecialchars($user_image); ?>" alt="Profile Image" id="profileImage">
                    <div class="avatar-edit" onclick="document.getElementById('imageUpload').click();">
                        <i class="fas fa-camera" style="font-size: 18px;"></i>
                    </div>
                    <form id="imageForm" method="POST" enctype="multipart/form-data" style="display: none;">
                        <input type="file" id="imageUpload" name="user_image" accept="image/*" onchange="submitImageForm()">
                    </form>
                </div>
                
                <div class="profile-name">
                    <div class="profile-name-container">
                        <h2 id="nameDisplay"><?php echo htmlspecialchars($user_name); ?></h2>
                        <span class="verified-badge">
                            <img src="img/verified.png" alt="verified" width="25px">
                        </span>
                        <i class="fas fa-edit edit-icon" onclick="editField('name')"></i>
                    </div>
                    <form class="edit-form" id="nameForm" method="POST">
                        <input type="text" name="user_name" value="<?php echo htmlspecialchars($user_name); ?>" id="nameInput" required>
                        <div class="edit-actions">
                            <button type="submit" class="btn-save">Save</button>
                            <button type="button" class="btn-cancel" onclick="cancelEdit('name')">Cancel</button>
                        </div>
                    </form>
                </div>
                
                <div class="profile-location">
                    <i class="fas fa-map-marker-alt"></i>
                    <span id="locationDisplay"><?php echo htmlspecialchars($user_address); ?></span>
                    <i class="fas fa-edit edit-icon" onclick="editField('location')"></i>
                    <form class="edit-form" id="locationForm" method="POST">
                        <input type="text" name="user_address" value="<?php echo htmlspecialchars($user_address); ?>" id="locationInput" required>
                        <div class="edit-actions">
                            <button type="submit" class="btn-save">Save</button>
                            <button type="button" class="btn-cancel" onclick="cancelEdit('location')">Cancel</button>
                        </div>
                    </form>
                </div>
                
                <div class="profile-stats" style="display:none;">
                    <div class="stat-item">
                        <div class="stat-value">5</div>
                        <div class="stat-label">Posts</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">2</div>
                        <div class="stat-label">Total Order</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">1</div>
                        <div class="stat-label">Card</div>
                    </div>
                </div>
                
                <div class="profile-tabs">
                    <div class="profile-tab active" id="profile">Information</div>
                    <a href="<?= htmlspecialchars(city_url('order.php','IsOrder=1')) ?>" target="_blank"><div class="profile-tab" id="order">Orders</div></a>
                    <a href="<?= htmlspecialchars(city_url('RideRequestList.php')) ?>" target="_blank"><div class="profile-tab" id="ride">Ride Request</div></a>
                </div>
            </div>
            
            <!-- Profile Content -->
            <div class="profile-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fa-solid fa-phone-volume"></i>
                        </div>
                        <div class="contact-details">
                            <div class="contact-label">Phone Number</div>
                            <div class="contact-value-container">
                                <div class="contact-value non-editable"><?php echo htmlspecialchars($user_phone); ?></div>
                                <small class="text-muted">(Not editable)</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <div class="contact-label">Email Address</div>
                            <div class="contact-value-container">
                                <div>
                                    <div class="contact-value editable" id="emailDisplay"><?php echo htmlspecialchars($user_email); ?></div>
                                    <form class="edit-form" id="emailForm" method="POST">
                                        <input type="email" name="user_email" value="<?php echo htmlspecialchars($user_email); ?>" id="emailInput" required>
                                        <div class="edit-actions">
                                            <button type="submit" class="btn-save">Save</button>
                                            <button type="button" class="btn-cancel" onclick="cancelEdit('email')">Cancel</button>
                                        </div>
                                    </form>
                                    <small class="text-muted">
                                        <i class="fas fa-edit editable-icon"></i> Editable
                                    </small>
                                </div>
                                <i class="fas fa-edit edit-icon" onclick="editField('email')"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div class="contact-details">
                            <div class="contact-label">Password</div>
                            <div class="contact-value-container">
                                <div>
                                    <div class="contact-value editable password-container" id="passwordDisplay">
                                        <span id="passwordText">��������</span>
                                        <i class="fas fa-eye password-toggle" id="passwordToggle" onclick="togglePassword()"></i>
                                    </div>
                                    <form class="edit-form" id="passwordForm" method="POST">
                                        <div class="password-container">
                                            <input type="password" name="user_password" value="" id="passwordInput" class="password-input" required minlength="6" placeholder="Enter new password">
                                            <i class="fas fa-eye password-toggle" onclick="togglePasswordInput()"></i>
                                        </div>
                                        <div class="edit-actions">
                                            <button type="submit" class="btn-save">Save</button>
                                            <button type="button" class="btn-cancel" onclick="cancelEdit('password')">Cancel</button>
                                        </div>
                                    </form>
                                    <small class="text-muted">
                                        <i class="fas fa-edit editable-icon"></i> Editable
                                    </small>
                                </div>
                                <i class="fas fa-edit edit-icon" onclick="editField('password')"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <div class="contact-details">
                            <div class="contact-label">Location</div>
                            <div class="contact-value-container">
                                <div>
                                    <div class="contact-value" id="addressDisplay"><?php echo htmlspecialchars($user_address); ?></div>
                                    <form class="edit-form" id="addressForm" method="POST">
                                        <input type="text" name="user_address" value="<?php echo htmlspecialchars($user_address); ?>" id="addressInput" required>
                                        <div class="edit-actions">
                                            <button type="submit" class="btn-save">Save</button>
                                            <button type="button" class="btn-cancel" onclick="cancelEdit('address')">Cancel</button>
                                        </div>
                                    </form>
                                    <span class="user-tag">
                                        <i class="fas fa-star"></i> Verified Location
                                    </span>
                                </div>
                                <i class="fas fa-edit edit-icon" onclick="editField('address')"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="contact-details">
                            <div class="contact-label">Account Status</div>
                            <div class="contact-value non-editable">Verified Member</div>
                            <span class="user-tag">
                                <i class="fas fa-shield-alt"></i> Security Verified
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <br><br><br>
    <!-- Bottom Navigation -->
    <?php $active_page = "home"; include __DIR__ . "/includes/bottom_nav.php"; ?>

    <!-- Scripts -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    
    <script>
        function editField(fieldType) {
            // Hide display elements and show edit forms
            if (fieldType === 'name') {
                document.getElementById('nameDisplay').style.display = 'none';
                document.getElementById('nameForm').style.display = 'block';
                document.getElementById('nameInput').focus();
            } else if (fieldType === 'location') {
                document.getElementById('locationDisplay').style.display = 'none';
                document.getElementById('locationForm').style.display = 'block';
                document.getElementById('locationInput').focus();
            } else if (fieldType === 'address') {
                document.getElementById('addressDisplay').style.display = 'none';
                document.getElementById('addressForm').style.display = 'block';
                document.getElementById('addressInput').focus();
            } else if (fieldType === 'email') {
                document.getElementById('emailDisplay').style.display = 'none';
                document.getElementById('emailForm').style.display = 'block';
                document.getElementById('emailInput').focus();
            } else if (fieldType === 'password') {
                document.getElementById('passwordDisplay').style.display = 'none';
                document.getElementById('passwordForm').style.display = 'block';
                document.getElementById('passwordInput').focus();
            }
        }
        
        function cancelEdit(fieldType) {
            // Show display elements and hide edit forms
            if (fieldType === 'name') {
                document.getElementById('nameDisplay').style.display = 'block';
                document.getElementById('nameForm').style.display = 'none';
                // Reset input value to original
                document.getElementById('nameInput').value = "<?php echo htmlspecialchars($user_name); ?>";
            } else if (fieldType === 'location') {
                document.getElementById('locationDisplay').style.display = 'inline';
                document.getElementById('locationForm').style.display = 'none';
                // Reset input value to original
                document.getElementById('locationInput').value = "<?php echo htmlspecialchars($user_address); ?>";
            } else if (fieldType === 'address') {
                document.getElementById('addressDisplay').style.display = 'block';
                document.getElementById('addressForm').style.display = 'none';
                // Reset input value to original
                document.getElementById('addressInput').value = "<?php echo htmlspecialchars($user_address); ?>";
            } else if (fieldType === 'email') {
                document.getElementById('emailDisplay').style.display = 'block';
                document.getElementById('emailForm').style.display = 'none';
                // Reset input value to original
                document.getElementById('emailInput').value = "<?php echo htmlspecialchars($user_email); ?>";
            } else if (fieldType === 'password') {
                document.getElementById('passwordDisplay').style.display = 'block';
                document.getElementById('passwordForm').style.display = 'none';
                // Clear password input
                document.getElementById('passwordInput').value = "";
                document.getElementById('passwordInput').type = "password";
            }
        }
        
        function togglePassword() {
            const passwordText = document.getElementById('passwordText');
            const passwordToggle = document.getElementById('passwordToggle');
            
            if (passwordText.textContent === '��������') {
                passwordText.textContent = '<?php echo htmlspecialchars($user_password); ?>';
                passwordToggle.classList.remove('fa-eye');
                passwordToggle.classList.add('fa-eye-slash');
            } else {
                passwordText.textContent = '��������';
                passwordToggle.classList.remove('fa-eye-slash');
                passwordToggle.classList.add('fa-eye');
            }
        }
        
        function togglePasswordInput() {
            const passwordInput = document.getElementById('passwordInput');
            const toggleIcon = document.querySelector('#passwordForm .password-toggle');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
        
        function submitImageForm() {
            const fileInput = document.getElementById('imageUpload');
            if (fileInput.files && fileInput.files[0]) {
                // Validate file size (optional)
                const maxSize = 5 * 1024 * 1024; // 5MB
                if (fileInput.files[0].size > maxSize) {
                    alert('File size should not exceed 5MB');
                    return;
                }
                
                // Validate file type
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(fileInput.files[0].type)) {
                    alert('Please select a valid image file (JPEG, JPG, PNG, or GIF)');
                    return;
                }
                
                // Submit the form
                document.getElementById('imageForm').submit();
            }
        }
        
        // Handle Enter key press in edit forms
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const activeForm = document.querySelector('.edit-form[style*="block"]');
                if (activeForm) {
                    e.preventDefault();
                    activeForm.querySelector('.btn-save').click();
                }
            }
        });
        
        // Handle Escape key press to cancel editing
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const activeForm = document.querySelector('.edit-form[style*="block"]');
                if (activeForm) {
                    activeForm.querySelector('.btn-cancel').click();
                }
            }
        });
        
        // Auto-hide messages after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.display = 'none';
            });
        }, 5000);
    </script>
</body>
</html>