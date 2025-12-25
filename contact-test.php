<?php
// Initialize variables
$success = false;
$error = false;
$message = '';

// Process form submission
if (isset($_POST['submitContact'])) {
    // Sanitize input data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $company = htmlspecialchars(trim($_POST['company']));
    $userMessage = htmlspecialchars(trim($_POST['message']));

    // Validate required fields
    if (empty($name) || empty($email) || empty($userMessage)) {
        $error = true;
        $message = "Please fill in all required fields.";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = true;
        $message = "Please enter a valid email address.";
    } else {
        // Create logs directory if it doesn't exist
        $logDir = __DIR__ . '/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        // Create log file with timestamp
        $logFile = $logDir . '/contact_submissions.log';

        // Prepare log entry
        $logEntry = "\n" . str_repeat("=", 80) . "\n";
        $logEntry .= "NEW CONTACT FORM SUBMISSION\n";
        $logEntry .= "Date & Time: " . date('F j, Y, g:i:s a') . "\n";
        $logEntry .= str_repeat("-", 80) . "\n";
        $logEntry .= "Name: " . $name . "\n";
        $logEntry .= "Email: " . $email . "\n";
        $logEntry .= "Company: " . ($company ? $company : 'Not provided') . "\n";
        $logEntry .= "Message:\n" . $userMessage . "\n";
        $logEntry .= str_repeat("=", 80) . "\n";

        // Write to log file
        if (file_put_contents($logFile, $logEntry, FILE_APPEND)) {
            $success = true;
            $message = "Thank you, " . $name . "! Your message has been recorded successfully. (TEST MODE - Check logs/contact_submissions.log)";

            // Also create a JSON file for easy reading
            $jsonFile = $logDir . '/submissions.json';
            $submissions = [];

            if (file_exists($jsonFile)) {
                $submissions = json_decode(file_get_contents($jsonFile), true) ?: [];
            }

            $submissions[] = [
                'timestamp' => date('Y-m-d H:i:s'),
                'name' => $name,
                'email' => $email,
                'company' => $company,
                'message' => $userMessage
            ];

            file_put_contents($jsonFile, json_encode($submissions, JSON_PRETTY_PRINT));

        } else {
            $error = true;
            $message = "Sorry, there was an error saving your message. Please check file permissions.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact Us (TEST MODE) - Arix Consultancy</title>
    <meta name="description"
        content="Get in touch with Arix Consultancy for effective engineering solutions and talents. Contact us today to discuss your needs.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="styles/style.css" rel="stylesheet">
    <style>
        .test-mode-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 0;
            text-align: center;
            font-weight: bold;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 9999;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        body {
            padding-top: 40px;
        }
    </style>
</head>

<body>
    <!-- Test Mode Banner -->
    <div class="test-mode-banner">
        <i class="fas fa-flask me-2"></i>TEST MODE - Submissions saved to logs/contact_submissions.log
    </div>

    <nav class="navbar navbar-expand-lg navbar-light fixed-top shadow-sm" style="top: 40px;">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <img src="img/logo.png" alt="ARIX Consultancy">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="overview.html">Overview</a></li>
                    <li class="nav-item"><a class="nav-link" href="core-values.html">Core Values</a></li>
                    <li class="nav-item"><a class="nav-link" href="services.html">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.html">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="expertise.html">Expertise</a></li>
                    <li class="nav-item"><a class="nav-link" href="leadership.html">Leadership</a></li>
                    <li class="nav-item"><a class="nav-link" href="future-growth.html">Future Growth</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-primary text-white rounded-pill px-4"
                            href="contact-test.php">Contact Us</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <section class="bg-light py-5" style="margin-top: 56px;">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">Get In Touch <span class="badge bg-warning text-dark">TEST MODE</span></h1>
            <p class="lead text-muted">Looking for effective engineering solutions and talents? Let's discuss your
                needs.</p>
        </div>
    </section>

    <!-- Contact Info Cards -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card border-0 shadow text-center">
                        <div class="card-body p-4">
                            <div class="bg-blue-100 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                style="width: 50px; height: 50px; background-color: #dbeafe;">
                                <i class="fas fa-envelope text-primary"></i>
                            </div>
                            <h5 class="fw-bold">Email</h5>
                            <p class="text-muted small">sales@arixconsult.com</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow text-center">
                        <div class="card-body p-4">
                            <div class="bg-blue-100 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                style="width: 50px; height: 50px; background-color: #dbeafe;">
                                <i class="fas fa-phone text-primary"></i>
                            </div>
                            <h5 class="fw-bold">Phone</h5>
                            <p class="text-muted small">+65 6931 7027</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow text-center">
                        <div class="card-body p-4">
                            <div class="bg-blue-100 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                style="width: 50px; height: 50px; background-color: #dbeafe;">
                                <i class="fas fa-map-marker-alt text-primary"></i>
                            </div>
                            <h5 class="fw-bold">Location</h5>
                            <p class="text-muted small">12 New Industrial Road, #02-01B Morningstar, Singapore 536202
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form & Map -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-lg border-0 mb-5">
                        <div class="card-body p-5">
                            <?php if ($success): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <strong>Success!</strong> <?php echo $message; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <?php if ($error): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <strong>Error!</strong> <?php echo $message; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="contact-test.php" id="contactForm">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-secondary">Name *</label>
                                        <input type="text" class="form-control" name="name" placeholder="Your name"
                                            required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-secondary">Email *</label>
                                        <input type="email" class="form-control" name="email"
                                            placeholder="your@email.com" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-secondary">Company</label>
                                        <input type="text" class="form-control" name="company"
                                            placeholder="Your company name">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-secondary">Message *</label>
                                        <textarea class="form-control" name="message" rows="5"
                                            placeholder="Tell us about your talent needs..." required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" name="submitContact"
                                            class="btn btn-primary w-100 py-3 fw-bold rounded">
                                            <i class="fas fa-paper-plane me-2"></i>Send Message (Test Mode)
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-12  bg-white">
                    <div class="text-center my-5">
                        <h3 class="fw-bold">Visit Our Office</h3>
                        <p class="text-muted">12 New Industrial Road, #02-01B Morningstar Center, Singapore 536202</p>
                    </div>
                    <div class="rounded-3 overflow-hidden shadow-lg">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.7644687994386!2d103.84442607584995!3d1.3139399986499738!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31da176f1d9f6b7b%3A0x7e3a6e5f5c8c5f7a!2s12%20New%20Industrial%20Rd%2C%20%2302-01B%20Morningstar%20Centre%2C%20Singapore%20536202!5e0!3m2!1sen!2ssg!4v1647890123456!5m2!1sen!2ssg"
                            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6">
                    <img src="img/Footerlogo.png" alt="Arix" class="mb-3 brightness-0 invert"
                        style="height: 40px; filter: brightness(0) invert(1);">
                    <p class="small text-secondary">Leading Semiconductor Engineering Solutions Provider, Connecting
                        Exceptional Professionals with Industry Pioneers.</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-3">Services</h5>
                    <ul class="list-unstyled text-secondary small">
                        <li class="mb-2"><a href="services.html">Project Consulting</a></li>
                        <li class="mb-2"><a href="services.html">Procurement & Sourcing</a></li>
                        <li class="mb-2"><a href="services.html">Contract Staffing</a></li>
                        <li class="mb-2"><a href="services.html">Full Turnkey Solutions</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-3">Expertise</h5>
                    <ul class="list-unstyled text-secondary small">
                        <li class="mb-2"><a href="expertise.html">Equipment Engineering</a></li>
                        <li class="mb-2"><a href="expertise.html">Spare & Consumable Parts</a></li>
                        <li class="mb-2"><a href="expertise.html">Retrofit & Modification</a></li>
                        <li class="mb-2"><a href="expertise.html">200mm & 300mm Fabs</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-white mb-3">Contact</h5>
                    <ul class="list-unstyled text-secondary small">
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i> sales@arixconsult.com</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> +65 6931 7027</li>
                    </ul>
                    <img src="img/SecurityCertificate.png" alt="Secured" class="mt-2" style="max-width: 100px;">
                </div>
            </div>
            <div class="border-top border-secondary mt-4 pt-4 text-center text-sm text-secondary">
                <p class="mb-0 small">© 2024 Arix Consultancy Pte Ltd. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>

    <script>
        // Auto-hide success/error messages after 8 seconds
        setTimeout(function () {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function (alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 8000);

        // Scroll to form area after submission to show the message
        <?php if ($success || $error): ?>
            setTimeout(function () {
                document.querySelector('.card.shadow-lg').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 100);
        <?php endif; ?>
    </script>
</body>

</html>