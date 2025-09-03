<?php
require_once '../includes/config.php';
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Get system information
$system_info = get_system_info($conn);

// Get category filter if set
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';

// Build query based on filter
$query = "SELECT i.*, c.name as category FROM item_list i 
          LEFT JOIN category_list c ON i.category_id = c.id 
          WHERE i.status = 1";

if(!empty($category_filter)) {
    $query .= " AND i.category_id = $category_filter";
}

$query .= " ORDER BY i.created_at DESC";
$items_result = mysqli_query($conn, $query);

// Get all active categories for filter
$categories_query = "SELECT * FROM category_list WHERE status = 1 ORDER BY name ASC";
$categories_result = mysqli_query($conn, $categories_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost and Found Items - <?= $system_info['name'] ?? 'Lost and Found Portal' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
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
                    <li class="nav-item"><a class="nav-link text-white active" href="items.php">Lost and Found Items</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="report.php">Report an Item</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="py-5">
        <div class="container">
            <h2 class="mb-4">Lost and Found Items</h2>
            
            <!-- Category Filter -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <form action="" method="get" class="d-flex">
                        <select name="category" class="form-select me-2">
                            <option value="">All Categories</option>
                            <?php while($category = mysqli_fetch_assoc($categories_result)): ?>
                                <option value="<?= $category['id'] ?>" <?= $category_filter == $category['id'] ? 'selected' : '' ?>>
                                    <?= $category['name'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </form>
                </div>
                <div class="col-md-6 text-end">
                    <a href="report.php" class="btn btn-success">
                        <i class="fas fa-plus"></i> Report Found Item
                    </a>
                </div>
            </div>
            
            <!-- Items Grid -->
            <div class="row">
                <?php if(mysqli_num_rows($items_result) > 0): ?>
                    <?php while($item = mysqli_fetch_assoc($items_result)): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <?php if(!empty($item['image_path'])): ?>
                                    <img src="../<?= $item['image_path'] ?>" class="card-img-top" alt="<?= $item['title'] ?>" style="height: 200px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="card-img-top bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="fas fa-image fa-3x"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="card-body">
                                    <h5 class="card-title"><?= $item['title'] ?></h5>
                                    <p class="card-text"><small class="text-muted">Category: <?= $item['category'] ?></small></p>
                                    <p class="card-text"><small class="text-muted">Found by: <?= $item['fullname'] ?></small></p>
                                    <p class="card-text"><small class="text-muted">Date: <?= date('F j, Y', strtotime($item['created_at'])) ?></small></p>
                                    <a href="item_details.php?id=<?= $item['id'] ?>" class="btn btn-primary">View Details</a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info">No items found. Please check back later or try a different category.</div>
                    </div>
                <?php endif; ?>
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
</body>
</html>
