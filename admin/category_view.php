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

// Check if category ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: categories.php");
    exit;
}

$id = $_GET['id'];

// Get category details
$query = "SELECT * FROM category_list WHERE id = $id";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0) {
    header("Location: categories.php");
    exit;
}

$category = mysqli_fetch_assoc($result);

// Get items in this category
$items_query = "SELECT * FROM item_list WHERE category_id = $id ORDER BY created_at DESC";
$items_result = mysqli_query($conn, $items_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Category - <?= $system_info['name'] ?? 'Lost and Found Portal' ?></title>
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
        .status-badge {
            font-size: 0.8rem;
            padding: 0.25rem 0.5rem;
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
                            <a class="active" href="categories.php">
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
                    <h1 class="h2">Category Details</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="category_form.php?id=<?= $category['id'] ?>" class="btn btn-sm btn-primary me-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="categories.php" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Categories
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Category Information</h5>
                            </div>
                            <div class="card-body">
                                <table class="table">
                                    <tr>
                                        <th width="30%">Name</th>
                                        <td><?= $category['name'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            <?php if($category['status'] == 1): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Created At</th>
                                        <td><?= date('F j, Y, g:i a', strtotime($category['created_at'])) ?></td>
                                    </tr>
                                    <?php if($category['updated_at']): ?>
                                    <tr>
                                        <th>Last Updated</th>
                                        <td><?= date('F j, Y, g:i a', strtotime($category['updated_at'])) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Description</h5>
                            </div>
                            <div class="card-body">
                                <?= $category['description'] ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Items in this Category</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Found By</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(mysqli_num_rows($items_result) > 0): ?>
                                        <?php $i = 1; while($item = mysqli_fetch_assoc($items_result)): ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td><?= $item['title'] ?></td>
                                                <td><?= $item['fullname'] ?></td>
                                                <td>
                                                    <?php if($item['status'] == 0): ?>
                                                        <span class="badge bg-warning status-badge">Pending</span>
                                                    <?php elseif($item['status'] == 1): ?>
                                                        <span class="badge bg-success status-badge">Published</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger status-badge">Rejected</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= date('F j, Y', strtotime($item['created_at'])) ?></td>
                                                <td>
                                                    <a href="item_view.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="item_form.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center">No items found in this category</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
