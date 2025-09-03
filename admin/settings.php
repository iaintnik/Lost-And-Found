<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 1) {
    header("Location: index.php");
    exit;
}

// Get system information
$system_info = get_system_info($conn);

// Process form submission
$message = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Update system information
    $name = clean_input($_POST['name']);
    $short_name = clean_input($_POST['short_name']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $mobile = clean_input($_POST['mobile']);
    $address = clean_input($_POST['address']);
    
    // Validate input
    if(empty($name) || empty($short_name)) {
        $error = "System name and short name are required";
    } else {
        // Update system_info table
        $update_name = "UPDATE system_info SET meta_value = '$name' WHERE meta_field = 'name'";
        $update_short_name = "UPDATE system_info SET meta_value = '$short_name' WHERE meta_field = 'short_name'";
        $update_email = "UPDATE system_info SET meta_value = '$email' WHERE meta_field = 'email'";
        $update_phone = "UPDATE system_info SET meta_value = '$phone' WHERE meta_field = 'phone'";
        $update_mobile = "UPDATE system_info SET meta_value = '$mobile' WHERE meta_field = 'mobile'";
        $update_address = "UPDATE system_info SET meta_value = '$address' WHERE meta_field = 'address'";
        
        if(mysqli_query($conn, $update_name) && 
           mysqli_query($conn, $update_short_name) && 
           mysqli_query($conn, $update_email) && 
           mysqli_query($conn, $update_phone) && 
           mysqli_query($conn, $update_mobile) && 
           mysqli_query($conn, $update_address)) {
            $message = "System information updated successfully";
            
            // Refresh system_info
            $system_info = get_system_info($conn);
        } else {
            $error = "Error updating system information: " . mysqli_error($conn);
        }
    }
    
    // Handle logo upload
    if(isset($_FILES['logo']) && $_FILES['logo']['tmp_name'] != '') {
        $upload_dir = '../uploads/';
        
        // Create directory if it doesn't exist
        if(!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $new_filename = 'logo.' . $ext;
        
        // Upload file
        if(move_uploaded_file($_FILES['logo']['tmp_name'], $upload_dir . $new_filename)) {
            $logo_path = 'uploads/' . $new_filename . '?v=' . time();
            
            // Update logo in database
            $update_logo = "UPDATE system_info SET meta_value = '$logo_path' WHERE meta_field = 'logo'";
            if(mysqli_query($conn, $update_logo)) {
                $message .= " Logo updated successfully.";
                $system_info['logo'] = $logo_path;
            } else {
                $error .= " Error updating logo: " . mysqli_error($conn);
            }
        } else {
            $error .= " Error uploading logo";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - <?= $system_info['name'] ?? 'Lost and Found Portal' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            color: white;
        }
        .sidebar a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: block;
            padding: 10px 15px;
        }
        .sidebar a:hover {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
        }
        .sidebar .active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
        }
        .main-content {
            padding: 20px;
        }
        .logo-preview {
            max-height: 100px;
            max-width: 100%;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 5px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h4><?= $system_info['short_name'] ?? 'LFIS' ?></h4>
                        <p>Admin Panel</p>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="categories.php">
                                <i class="fas fa-list me-2"></i> Categories
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="items.php">
                                <i class="fas fa-box me-2"></i> Items
                            </a>
                        </li>
                        <?php if($_SESSION['user_type'] == 1): // Admin only ?>
                        <li class="nav-item">
                            <a href="users.php">
                                <i class="fas fa-users me-2"></i> Users
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a href="inquiries.php">
                                <i class="fas fa-envelope me-2"></i> Inquiries
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="active" href="settings.php">
                                <i class="fas fa-cog me-2"></i> Settings
                            </a>
                        </li>
                        <li class="nav-item mt-5">
                            <a href="logout.php" class="text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main content -->
            <div class="col-md-9 col-lg-10 ms-sm-auto main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">System Settings</h1>
                </div>

                <?php if(!empty($message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $message ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if(!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $error ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <form method="post" action="" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">System Name</label>
                                        <input type="text" class="form-control" id="name" name="name" value="<?= $system_info['name'] ?? '' ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="short_name" class="form-label">Short Name</label>
                                        <input type="text" class="form-control" id="short_name" name="short_name" value="<?= $system_info['short_name'] ?? '' ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" value="<?= $system_info['email'] ?? '' ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Phone</label>
                                        <input type="text" class="form-control" id="phone" name="phone" value="<?= $system_info['phone'] ?? '' ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="mobile" class="form-label">Mobile</label>
                                        <input type="text" class="form-control" id="mobile" name="mobile" value="<?= $system_info['mobile'] ?? '' ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="address" class="form-label">Address</label>
                                        <textarea class="form-control" id="address" name="address" rows="3"><?= $system_info['address'] ?? '' ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="logo" class="form-label">System Logo</label>
                                        <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                                        <small class="text-muted">Leave empty to keep current logo</small>
                                    </div>
                                    <?php if(!empty($system_info['logo'])): ?>
                                    <div class="mb-3">
                                        <label class="form-label">Current Logo</label>
                                        <div>
                                            <img src="../<?= $system_info['logo'] ?>" alt="System Logo" class="logo-preview">
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Settings</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
