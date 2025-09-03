<?php
require_once '../includes/config.php';
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Get system information
$system_info = get_system_info($conn);

$message = '';
$error = '';

// Process form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = clean_input($_POST['fullname']);
    $email = clean_input($_POST['email']);
    $contact = clean_input($_POST['contact']);
    $inquiry = $_POST['message'];
    
    // Validate input
    if(empty($fullname) || empty($email) || empty($contact) || empty($inquiry)) {
        $error = "All fields are required";
    } else if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } else {
        // Insert inquiry into database
        $insert_query = "INSERT INTO inquiry_list (fullname, contact, email, message) 
                         VALUES ('$fullname', '$contact', '$email', '$inquiry')";
        if(mysqli_query($conn, $insert_query)) {
            $message = "Thank you for your inquiry. We will get back to you soon.";
            // Clear form fields
            $fullname = '';
            $email = '';
            $contact = '';
            $inquiry = '';
        } else {
            $error = "Error submitting your inquiry: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - <?= $system_info['name'] ?? 'Lost and Found Portal' ?></title>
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
                    <li class="nav-item"><a class="nav-link text-white" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link text-white active" href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="py-5">
        <div class="container">
            <h2 class="mb-4">Contact Us</h2>
            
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
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h3 class="card-title mb-4">Send us a message</h3>
                            <form method="post" action="">
                                <div class="mb-3">
                                    <label for="fullname" class="form-label">Your Name</label>
                                    <input type="text" class="form-control" id="fullname" name="fullname" value="<?= $fullname ?? '' ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?= $email ?? '' ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="contact" class="form-label">Contact Number</label>
                                    <input type="text" class="form-control" id="contact" name="contact" value="<?= $contact ?? '' ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">Your Message</label>
                                    <textarea class="form-control" id="message" name="message" rows="5" required><?= $inquiry ?? '' ?></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h3 class="card-title mb-4">Contact Information</h3>
                            <p><i class="fas fa-map-marker-alt me-2"></i> <strong>Address:</strong> <?= $system_info['address'] ?? 'Address not available' ?></p>
                            <p><i class="fas fa-phone me-2"></i> <strong>Phone:</strong> <?= $system_info['phone'] ?? 'Phone not available' ?></p>
                            <p><i class="fas fa-mobile-alt me-2"></i> <strong>Mobile:</strong> <?= $system_info['mobile'] ?? 'Mobile not available' ?></p>
                            <p><i class="fas fa-envelope me-2"></i> <strong>Email:</strong> <?= $system_info['email'] ?? 'Email not available' ?></p>
                            
                            <div class="mt-4">
                                <h4>Office Hours</h4>
                                <p>Monday - Friday: 9:00 AM - 5:00 PM</p>
                                <p>Saturday: 10:00 AM - 2:00 PM</p>
                                <p>Sunday: Closed</p>
                            </div>
                        </div>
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
