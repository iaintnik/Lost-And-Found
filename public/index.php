<?php
require_once 'includes/config.php';
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

// Get system information
$system_info = get_system_info($conn);

// Get recent found items (limit to 4)
$recent_items_query = "SELECT i.*, c.name as category FROM item_list i INNER JOIN category_list c ON i.category_id = c.id WHERE i.status = 1 ORDER BY i.created_at DESC LIMIT 4";
$recent_items_result = mysqli_query($conn, $recent_items_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $system_info['name'] ?? 'Lost and Found Portal' ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Add Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Add Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<header class="bg-dark text-white py-3">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 d-flex align-items-center">
                <img src="<?= $system_info['logo'] ?? 'uploads/logo.png' ?>" alt="Logo" height="50" class="me-3">
                <h1><?= $system_info['short_name'] ?? 'Lost and Found Portal' ?></h1>
            </div>
            <div class="col-md-6 text-end">
                <a href="admin/index.php" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Login</a>
            </div>
        </div>
        <nav class="mt-3">
            <ul class="nav">
                <li class="nav-item"><a class="nav-link text-white" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="public/items.php">Lost and Found Items</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="public/report.php">Report an Item</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="public/about.php">About Us</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="public/contact.php">Contact</a></li>
            </ul>
        </nav>
    </div>
</header>


    <main>
        <!-- Hero Section -->
        <section class="py-5 bg-light">
            <div class="container text-center">
                <h2>Welcome to the <?= $system_info['name'] ?? 'Lost and Found Portal' ?></h2>
                <p class="lead">Find your lost items or report what you've found.</p>
                <div class="mt-4">
                    <a href="public/items.php" class="btn btn-primary me-2">Browse Lost Items</a>
                    <a href="public/report.php" class="btn btn-success">Report Found Item</a>
                </div>
            </div>
        </section>

        <!-- Recent Items Section -->
        <section class="py-5">
            <div class="container">
                <h3 class="mb-4">Recently Found Items</h3>
                <div class="row">
                    <?php if(mysqli_num_rows($recent_items_result) > 0): ?>
                        <?php while($item = mysqli_fetch_assoc($recent_items_result)): ?>
                            <div class="col-md-3 mb-4">
                                <div class="card h-100">
                                    <?php if(!empty($item['image_path'])): ?>
                                        <img src="<?= $item['image_path'] ?>" class="card-img-top" alt="<?= $item['title'] ?>" style="height: 200px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="card-img-top bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                                            <i class="fas fa-image fa-3x"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="card-body">
                                        <h5 class="card-title"><?= $item['title'] ?></h5>
                                        <p class="card-text"><small class="text-muted">Category: <?= $item['category'] ?></small></p>
                                        <a href="public/item_details.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-primary">View Details</a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-info">No items found.</div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="text-center mt-3">
                    <a href="public/items.php" class="btn btn-outline-primary">View All Items</a>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section class="py-5 bg-light">
            <div class="container">
                <h3 class="text-center mb-4">How It Works</h3>
                <div class="row">
                    <div class="col-md-4 text-center mb-3">
                        <div class="p-3">
                            <i class="fas fa-search fa-3x mb-3 text-primary"></i>
                            <h4>Find Items</h4>
                            <p>Browse through our database of lost and found items to see if your lost item has been found.</p>
                        </div>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="p-3">
                            <i class="fas fa-upload fa-3x mb-3 text-success"></i>
                            <h4>Report Found Items</h4>
                            <p>Found something? Report it here to help it find its way back to its owner.</p>
                        </div>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="p-3">
                            <i class="fas fa-handshake fa-3x mb-3 text-info"></i>
                            <h4>Claim Your Item</h4>
                            <p>Contact the finder through our secure platform to arrange for item retrieval.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Info Section -->
        <section class="py-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h3>Contact Information</h3>
                        <p><i class="fas fa-map-marker-alt me-2"></i> <?= $system_info['address'] ?? 'Address not available' ?></p>
                        <p><i class="fas fa-phone me-2"></i> <?= $system_info['phone'] ?? 'Phone not available' ?></p>
                        <p><i class="fas fa-mobile-alt me-2"></i> <?= $system_info['mobile'] ?? 'Mobile not available' ?></p>
                        <p><i class="fas fa-envelope me-2"></i> <?= $system_info['email'] ?? 'Email not available' ?></p>
                    </div>
                    <div class="col-md-6">
                        <h3>Quick Contact</h3>
                        <form action="public/send_inquiry.php" method="post">
                            <div class="mb-3">
                                <input type="text" class="form-control" name="fullname" placeholder="Your Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="contact" placeholder="Your Contact Number" required>
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" name="message" rows="3" placeholder="Your Message" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-dark text-white py-1">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><?= $system_info['short_name'] ?? 'Lost and Found Portal' ?></h5>
                    <p>Helping people find their lost items.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; <?= date('Y') ?> <?= $system_info['name'] ?? 'Lost and Found Portal' ?>. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
