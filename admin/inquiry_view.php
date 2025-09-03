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

// Check if inquiry ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: inquiries.php");
    exit;
}

$id = $_GET['id'];

// Get inquiry details
$query = "SELECT * FROM inquiry_list WHERE id = $id";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0) {
    header("Location: inquiries.php");
    exit;
}

$inquiry = mysqli_fetch_assoc($result);

// Mark as read if unread
if($inquiry['status'] == 0) {
    $read_query = "UPDATE inquiry_list SET status = 1 WHERE id = $id";
    mysqli_query($conn, $read_query);
    $inquiry['status'] = 1;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Inquiry - <?= $system_info['name'] ?? 'Lost and Found Portal' ?></title>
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
                            <a class="active" href="inquiries.php">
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
                    <h1 class="h2">Inquiry Details</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="inquiries.php" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Inquiries
                        </a>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Sender Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table">
                                    <tr>
                                        <th width="30%">Name</th>
                                        <td><?= $inquiry['fullname'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td><?= $inquiry['email'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>Contact</th>
                                        <td><?= $inquiry['contact'] ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table">
                                    <tr>
                                        <th width="30%">Status</th>
                                        <td>
                                            <?php if($inquiry['status'] == 0): ?>
                                                <span class="badge bg-warning">Unread</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">Read</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Date Sent</th>
                                        <td><?= date('F j, Y, g:i a', strtotime($inquiry['created_at'])) ?></td>
                                    </tr>
                                    <?php if($inquiry['updated_at']): ?>
                                    <tr>
                                        <th>Last Updated</th>
                                        <td><?= date('F j, Y, g:i a', strtotime($inquiry['updated_at'])) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Message</h5>
                    </div>
                    <div class="card-body">
                        <div class="p-3 bg-light rounded">
                            <?= nl2br($inquiry['message']) ?>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <a href="mailto:<?= $inquiry['email'] ?>" class="btn btn-primary">
                                <i class="fas fa-reply"></i> Reply via Email
                            </a>
                            <a href="inquiries.php?delete=<?= $inquiry['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this inquiry?')">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
