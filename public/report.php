<?php
require_once '../includes/config.php';
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Get system information
$system_info = get_system_info($conn);

// Get categories for dropdown
$categories_query = "SELECT * FROM category_list WHERE status = 1 ORDER BY name ASC";
$categories_result = mysqli_query($conn, $categories_query);

$message = '';
$error = '';

// Process form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_id = clean_input($_POST['category_id']);
    $fullname = clean_input($_POST['fullname']);
    $title = clean_input($_POST['title']);
    $description = $_POST['description'];
    $contact = clean_input($_POST['contact']);
    
    // Validate input
    if(empty($category_id) || empty($fullname) || empty($title) || empty($description) || empty($contact)) {
        $error = "All fields are required";
    } else {
        // Handle file upload
        $image_path = '';
        if(isset($_FILES['image']) && $_FILES['image']['tmp_name'] != '') {
            $upload_dir = '../uploads/items/';
            
            // Create directory if it doesn't exist
            if(!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $new_filename = time() . '.' . $ext;
            
            // Upload file
            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_filename)) {
                $image_path = 'uploads/items/' . $new_filename . '?v=' . time();
            } else {
                $error = "Error uploading image";
            }
        }
        
        if(empty($error)) {
            // Insert new item (status = 0 for pending approval)
            $insert_query = "INSERT INTO item_list (category_id, fullname, title, description, contact, image_path, status) 
                             VALUES ('$category_id', '$fullname', '$title', '$description', '$contact', '$image_path', 0)";
            if(mysqli_query($conn, $insert_query)) {
                $message = "Thank you for reporting a found item. Your submission will be reviewed by our administrators before being published.";
                // Clear form fields
                $category_id = '';
                $fullname = '';
                $title = '';
                $description = '';
                $contact = '';
            } else {
                $error = "Error submitting your report: " . mysqli_error($conn);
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
    <title>Report Found Item - <?= $system_info['name'] ?? 'Lost and Found Portal' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- Include CKEditor -->
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
</head>
<body>
    <header class="bg-dark text-white py-3">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1><?= $system_info['short_name'] ?? 'Lost and Found Portal' ?></h1>
                </div>
                <div class="col-md-6 text-end">
                    <a href="../admin/index.php" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Login</a>
                </div>
            </div>
            <nav class="mt-3">
                <ul class="nav">
                    <li class="nav-item"><a class="nav-link text-white" href="../index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="items.php">Lost and Found Items</a></li>
                    <li class="nav-item"><a class="nav-link text-white active" href="report.php">Report an Item</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="py-5">
        <div class="container">
            <h2 class="mb-4">Report a Found Item</h2>
            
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
                                            <option value="<?= $category['id'] ?>">
                                                <?= $category['name'] ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="fullname" class="form-label">Your Name</label>
                                    <input type="text" class="form-control" id="fullname" name="fullname" required>
                                </div>
                                <div class="mb-3">
                                    <label for="title" class="form-label">Item Title</label>
                                    <input type="text" class="form-control" id="title" name="title" required>
                                </div>
                                <div class="mb-3">
                                    <label for="contact" class="form-label">Contact Information</label>
                                    <input type="text" class="form-control" id="contact" name="contact" required>
                                    <small class="text-muted">Phone number or email where you can be reached</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="description" class="form-label">Item Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                                    <small class="text-muted">Please provide detailed information about the item and where it was found</small>
                                </div>
                                <div class="mb-3">
                                    <label for="image" class="form-label">Item Image (Optional)</label>
                                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Your report will be reviewed by administrators before being published. Please ensure all information is accurate.
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Report</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white py-1">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><?= $system_info['short_name'] ?? 'Lost and Found Portal' ?></h5>
                    <p>Helping people find their lost items since 2023.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; <?= date('Y') ?> <?= $system_info['name'] ?? 'Lost and Found Portal' ?>. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize CKEditor
        CKEDITOR.replace('description');
    </script>
</body>
</html>
