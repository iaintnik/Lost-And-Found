<?php
require_once '../includes/config.php';
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Get system information
$system_info = get_system_info($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - <?= $system_info['name'] ?? 'Lost and Found Portal' ?></title>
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
                    <li class="nav-item"><a class="nav-link text-white" href="items.php">Lost and Found Items</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="report.php">Report an Item</a></li>
                    <li class="nav-item"><a class="nav-link text-white active" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="py-5">
        <div class="container">
            <div class="about-section p-5 bg-light rounded mb-4">
                <h2 class="text-center mb-4">About Us</h2>
                <p>The Lost and Found Information System comprises two modules: Public and Management sites.</p>
                <p>Our mission is to help people find their lost items and to assist those who have found items in returning them to their rightful owners.</p>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Public Site</h3>
                            <p class="card-text">Visitors can explore published unclaimed items, view various page content, and send inquiries or concerns. The posted item list can be filtered by category for easy navigation. This web application simplifies lost and found item management, enhancing user experience and efficiency.</p>
                            <ul>
                                <li>Browse lost and found items</li>
                                <li>Filter items by category</li>
                                <li>Report found items</li>
                                <li>Contact administrators</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Management Site</h3>
                            <p class="card-text">Accessible only to system administrators and staff, it requires valid credentials for access. Administrators manage system data, including user lists, categories, items, and system information. Staff members have limited permissions. Additionally, the management site enables dynamic updates to select public site content.</p>
                            <ul>
                                <li>Manage lost and found items</li>
                                <li>Organize items by categories</li>
                                <li>Handle user inquiries</li>
                                <li>Update system information</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-12">
                    <h3 class="text-center mb-4">How It Works</h3>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="p-3">
                        <i class="fas fa-search fa-3x mb-3 text-primary"></i>
                        <h4>Find Items</h4>
                        <p>Browse through our database of lost and found items to see if your lost item has been found.</p>
                    </div>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="p-3">
                        <i class="fas fa-upload fa-3x mb-3 text-success"></i>
                        <h4>Report Found Items</h4>
                        <p>Found something? Report it here to help it find its way back to its owner.</p>
                    </div>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="p-3">
                        <i class="fas fa-handshake fa-3x mb-3 text-info"></i>
                        <h4>Claim Your Item</h4>
                        <p>Contact the finder through our secure platform to arrange for item retrieval.</p>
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
