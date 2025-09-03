<?php
require_once '../includes/config.php';
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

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
          WHERE i.id = $id AND i.status = 1";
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
    <title><?= $item['title'] ?> - <?= $system_info['name'] ?? 'Lost and Found Portal' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .item-image {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
        }
    </style>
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
            <div class="mb-4">
                <a href="items.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Items
                </a>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <?php if(!empty($item['image_path'])): ?>
                        <img src="../<?= $item['image_path'] ?>" alt="<?= $item['title'] ?>" class="item-image mb-4">
                    <?php else: ?>
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="height: 300px;">
                            <i class="fas fa-image fa-5x"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <h2><?= $item['title'] ?></h2>
                    <p class="badge bg-primary"><?= $item['category'] ?></p>
                    <p><strong>Found by:</strong> <?= $item['fullname'] ?></p>
                    <p><strong>Date Found:</strong> <?= date('F j, Y', strtotime($item['created_at'])) ?></p>
                    <hr>
                    <h4>Description</h4>
                    <div class="mb-4">
                        <?= $item['description'] ?>
                    </div>
                    <h4>Contact Information</h4>
                    <p><?= $item['contact'] ?></p>
                    <div class="mt-4">
                        <a href="contact.php?subject=Regarding Item: <?= $item['title'] ?>" class="btn btn-success">
                            <i class="fas fa-envelope"></i> Contact Us About This Item
                        </a>
                    </div>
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
</body>
</html>
