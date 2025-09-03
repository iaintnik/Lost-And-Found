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

// Initialize variables
$id = '';
$firstname = '';
$middlename = '';
$lastname = '';
$username = '';
$type = 0;
$page_title = 'Add New User';
$submit_button = 'Create User';
$message = '';
$error = '';

// Check if editing existing user
if(isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    $page_title = 'Edit User';
    $submit_button = 'Update User';
    
    // Get user data
    $query = "SELECT * FROM users WHERE id = $id";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $firstname = $user['firstname'];
        $middlename = $user['middlename'];
        $lastname = $user['lastname'];
        $username = $user['username'];
        $type = $user['type'];
    } else {
        header("Location: users.php");
        exit;
    }
}

// Process form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstname = clean_input($_POST['firstname']);
    $middlename = clean_input($_POST['middlename']);
    $lastname = clean_input($_POST['lastname']);
    $username = clean_input($_POST['username']);
    $type = $_POST['type'];
    $password = '';
    
    if(empty($id)) {
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
    } else {
        if(!empty($_POST['password'])) {
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
        }
    }
    
    // Validate input
    if(empty($firstname) || empty($lastname) || empty($username)) {
        $error = "First name, last name, and username are required";
    } else if(empty($id) && empty($password)) {
        $error = "Password is required for new users";
    } else if(!empty($password) && $password != $confirm_password) {
        $error = "Passwords do not match";
    } else {
        // Check if username already exists
        $check_query = "SELECT * FROM users WHERE username = '$username'";
        if(!empty($id)) {
            $check_query .= " AND id != $id";
        }
        $check_result = mysqli_query($conn, $check_query);
        
        if(mysqli_num_rows($check_result) > 0) {
            $error = "Username already exists";
        } else {
            if(empty($id)) {
                // Insert new user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $insert_query = "INSERT INTO users (firstname, middlename, lastname, username, password, type) 
                                VALUES ('$firstname', '$middlename', '$lastname', '$username', '$hashed_password', $type)";
                if(mysqli_query($conn, $insert_query)) {
                    $message = "User created successfully";
                    $firstname = '';
                    $middlename = '';
                    $lastname = '';
                    $username = '';
                    $type = 0;
                } else {
                    $error = "Error creating user: " . mysqli_error($conn);
                }
            } else {
                // Update existing user
                $update_query = "UPDATE users SET 
                                firstname = '$firstname', 
                                middlename = '$middlename', 
                                lastname = '$lastname', 
                                username = '$username', 
                                type = $type";
                
                // Add password to update query if a new one was provided
                if(!empty($password)) {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $update_query .= ", password = '$hashed_password'";
                }
                
                $update_query .= " WHERE id = $id";
                
                if(mysqli_query($conn, $update_query)) {
                    $message = "User updated successfully";
                } else {
                    $error = "Error updating user: " . mysqli_error($conn);
                }
            }
            
            // Handle avatar upload
            if(isset($_FILES['avatar']) && $_FILES['avatar']['tmp_name'] != '') {
                $upload_dir = '../uploads/avatars/';
                
                // Create directory if it doesn't exist
                if(!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $user_id = empty($id) ? mysqli_insert_id($conn) : $id;
                $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
                $new_filename = $user_id . '.' . $ext;
                
                // Upload file
                if(move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_dir . $new_filename)) {
                    $avatar_path = 'uploads/avatars/' . $new_filename . '?v=' . time();
                    
                    // Update avatar in database
                    $update_avatar = "UPDATE users SET avatar = '$avatar_path' WHERE id = $user_id";
                    if(!mysqli_query($conn, $update_avatar)) {
                        $error .= " Error updating avatar: " . mysqli_error($conn);
                    }
                } else {
                    $error .= " Error uploading avatar";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?> - <?= $system_info['name'] ?? 'Lost and Found Portal' ?></title>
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
        .preview-image {
            max-height: 150px;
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
                        <li class="nav-item">
                            <a class="active" href="users.php">
                                <i class="fas fa-users me-2"></i> Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="inquiries.php">
                                <i class="fas fa-envelope me-2"></i> Inquiries
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="settings.php">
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
                    <h1 class="h2"><?= $page_title ?></h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="users.php" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Users
                        </a>
                    </div>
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
                                        <label for="firstname" class="form-label">First Name</label>
                                        <input type="text" class="form-control" id="firstname" name="firstname" value="<?= $firstname ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="middlename" class="form-label">Middle Name (Optional)</label>
                                        <input type="text" class="form-control" id="middlename" name="middlename" value="<?= $middlename ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="lastname" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="lastname" name="lastname" value="<?= $lastname ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" class="form-control" id="username" name="username" value="<?= $username ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="type" class="form-label">User Type</label>
                                        <select class="form-select" id="type" name="type" required>
                                            <option value="0" <?= $type == 0 ? 'selected' : '' ?>>Regular User</option>
                                            <option value="2" <?= $type == 2 ? 'selected' : '' ?>>Staff</option>
                                            <option value="1" <?= $type == 1 ? 'selected' : '' ?>>Administrator</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="password" class="form-label"><?= empty($id) ? 'Password' : 'New Password (Leave blank to keep current)' ?></label>
                                        <input type="password" class="form-control" id="password" name="password" <?= empty($id) ? 'required' : '' ?>>
                                    </div>
                                    <div class="mb-3">
                                        <label for="confirm_password" class="form-label">Confirm Password</label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" <?= empty($id) ? 'required' : '' ?>>
                                    </div>
                                    <div class="mb-3">
                                        <label for="avatar" class="form-label">Avatar</label>
                                        <input type="file" class="form-control" id="avatar" name="avatar" accept="image/*">
                                        <?php if(!empty($id) && !empty($user['avatar'])): ?>
                                        <div class="mt-2">
                                            <img src="../<?= $user['avatar'] ?>" alt="User Avatar" class="preview-image">
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary"><?= $submit_button ?></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
