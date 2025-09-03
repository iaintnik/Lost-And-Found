<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Get system information
$system_info = get_system_info($conn);

// Initialize variables
$id = '';
$category_id = '';
$fullname = '';
$title = '';
$description = '';
$contact = '';
$status = 0;
$image_path = '';
$page_title = 'Add New Item';
$submit_button = 'Create Item';
$message = '';
$error = '';

// Get categories for dropdown
$categories_query = "SELECT * FROM category_list WHERE status = 1 ORDER BY name ASC";
$categories_result = mysqli_query($conn, $categories_query);

// Check if editing existing item
if(isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    $page_title = 'Edit Item';
    $submit_button = 'Update Item';
    
    // Get item data
    $query = "SELECT * FROM item_list WHERE id = $id";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) == 1) {
        $item = mysqli_fetch_assoc($result);
        $category_id = $item['category_id'];
        $fullname = $item['fullname'];
        $title = $item['title'];
        $description = $item['description'];
        $contact = $item['contact'];
        $status = $item['status'];
        $image_path = $item['image_path'];
    } else {
        header("Location: items.php");
        exit;
    }
}

// Process form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_id = clean_input($_POST['category_id']);
    $fullname = clean_input($_POST['fullname']);
    $title = clean_input($_POST['title']);
    $description = $_POST['description'];
    $contact = clean_input($_POST['contact']);
    $status = isset($_POST['status']) ? $_POST['status'] : 0;
    
    // Validate input
    if(empty($category_id) || empty($fullname) || empty($title) || empty($description) || empty($contact)) {
        $error = "All fields are required";
    } else {
        // Handle file upload
        if(isset($_FILES['image']) && $_FILES['image']['tmp_name'] != '') {
            $upload_dir = '../uploads/items/';
            
            // Create directory if it doesn't exist
            if(!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $new_filename = empty($id) ? time() : $id;
            $new_filename .= '.' . $ext;
            
            // Upload file
            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_filename)) {
                $image_path = 'uploads/items/' . $new_filename . '?v=' . time();
            } else {
                $error = "Error uploading image";
            }
        }
        
        if(empty($error)) {
            if(empty($id)) {
                // Insert new item
                $insert_query = "INSERT INTO item_list (category_id, fullname, title, description, contact, image_path, status) 
                                VALUES ('$category_id', '$fullname', '$title', '$description', '$contact', '$image_path', $status)";
                if(mysqli_query($conn, $insert_query)) {
                    $message = "Item created successfully";
                    $category_id = '';
                    $fullname = '';
                    $title = '';
                    $description = '';
                    $contact = '';
                    $status = 0;
                    $image_path = '';
                } else {
                    $error = "Error creating item: " . mysqli_error($conn);
                }
            } else {
                // Update existing item
                $update_query = "UPDATE item_list SET 
                                category_id = '$category_id', 
                                fullname = '$fullname', 
                                title = '$title', 
                                description = '$description', 
                                contact = '$contact', 
                                status = $status";
                
                // Add image path to update query if a new image was uploaded
                if(!empty($image_path)) {
                    $update_query .= ", image_path = '$image_path'";
                }
                
                $update_query .= " WHERE id = $id";
                
                if(mysqli_query($conn, $update_query)) {
                    $message = "Item updated successfully";
                } else {
                    $error = "Error updating item: " . mysqli_error($conn);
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
    <!-- Include CKEditor -->
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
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
            max-height: 200px;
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
                            <a class="active" href="items.php">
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
                        <a href="items.php" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Items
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
                                        <label for="category_id" class="form-label">Category</label>
                                        <select class="form-select" id="category_id" name="category_id" required>
                                            <option value="">Select Category</option>
                                            <?php while($category = mysqli_fetch_assoc($categories_result)): ?>
                                                <option value="<?= $category['id'] ?>" <?= $category_id == $category['id'] ? 'selected' : '' ?>>
                                                    <?= $category['name'] ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="fullname" class="form-label">Found By</label>
                                        <input type="text" class="form-control" id="fullname" name="fullname" value="<?= $fullname ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Item Title</label>
                                        <input type="text" class="form-control" id="title" name="title" value="<?= $title ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="contact" class="form-label">Contact Information</label>
                                        <input type="text" class="form-control" id="contact" name="contact" value="<?= $contact ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="0" <?= $status == 0 ? 'selected' : '' ?>>Pending</option>
                                            <option value="1" <?= $status == 1 ? 'selected' : '' ?>>Published</option>
                                            <option value="2" <?= $status == 2 ? 'selected' : '' ?>>Rejected</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="4"><?= $description ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="image" class="form-label">Item Image</label>
                                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                        <small class="text-muted">Leave empty to keep current image</small>
                                    </div>
                                    <?php if(!empty($image_path)): ?>
                                    <div class="mb-3">
                                        <label class="form-label">Current Image</label>
                                        <div>
                                            <img src="../<?= $image_path ?>" alt="Item Image" class="preview-image">
                                        </div>
                                    </div>
                                    <?php endif; ?>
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
    <script>
        // Initialize CKEditor
        CKEDITOR.replace('description');
    </script>
</body>
</html>
