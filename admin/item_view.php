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

// Check if item ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: items.php");
    exit;
}

$id = $_GET['id'];

// Get item details
$query = "SELECT i.*, c.name as category FROM item_list i 
          LEFT JOIN category_list c ON i.category_id = c.id 
          WHERE i.id = $id";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0) {
    header("Location: items.php");
    exit;
}

$item = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Item - <?= $system_info['name'] ?? 'Lost and Found Portal' ?></title>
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
        .item-image {
            max-width: 100%;
            height: auto;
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
                    <h1 class="h2">Item Details</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="item_form.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-primary me-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="items.php" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Items
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Item Information</h5>
                            </div>
                            <div class="card-body">
                                <table class="table">
                                    <tr>
                                        <th width="30%">Title</th>
                                        <td><?= $item['title'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>Category</th>
                                        <td><?= $item['category'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>Found By</th>
                                        <td><?= $item['fullname'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>Contact</th>
                                        <td><?= $item['contact'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            <?php if($item['status'] == 0): ?>
                                                <span class="badge bg-warning">Pending</span>
                                            <?php elseif($item['status'] == 1): ?>
                                                <span class="badge bg-success">Published</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Rejected</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Created At</th>
                                        <td><?= date('F j, Y, g:i a', strtotime($item['created_at'])) ?></td>
                                    </tr>
                                    <?php if($item['updated']): ?>
                                    <tr>
                                        <th>Last Updated</th>
                                        <td><?= date('F j, Y, g:i a', strtotime($item['updated'])) ?></td>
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
                                <?= $item['description'] ?>
                            </div>
                        </div>
                        <?php if(!empty($item['image_path'])): ?>
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Item Image</h5>
                            </div>
                            <div class="card-body">
                                <img src="../<?= $item['image_path'] ?>" alt="<?= $item['title'] ?>" class="item-image">
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
