<?php
// =============================================
// public/contact.php - CONTACT PAGE
// =============================================

// Set page variables BEFORE including header
$current_page = 'contact';
$page_title = 'Contact Us';

require_once '../includes/header.php';
require_once '../includes/navbar.php';

// Process contact form submission
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validate
    $errors = [];
    if (empty($name)) $errors[] = 'Name is required';
    if (empty($email)) $errors[] = 'Email is required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if (empty($subject)) $errors[] = 'Subject is required';
    if (empty($message)) $errors[] = 'Message is required';
    
    if (empty($errors)) {
        // Save to database
        $query = "INSERT INTO contacts (name, email, phone, subject, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 'sssss', $name, $email, $phone, $subject, $message);
        
        if (mysqli_stmt_execute($stmt)) {
            $success_message = 'Thank you for your message. We will get back to you soon!';
            
            // Optional: Send email notification
            // mail(ADMIN_EMAIL, "New Contact Message: $subject", "Name: $name\nEmail: $email\nPhone: $phone\nMessage: $message");
        } else {
            $error_message = 'Something went wrong. Please try again.';
        }
        mysqli_stmt_close($stmt);
    } else {
        $error_message = implode('<br>', $errors);
    }
}
?>

<!-- Hero Section -->
<section class="page-hero position-relative text-white" style="min-height: 40vh; background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #0f3460 100%);">
    <div class="container h-100 py-5">
        <div class="row h-100 align-items-center text-center">
            <div class="col-lg-8 mx-auto">
                <h1 class="display-4 fw-bold mb-3">Contact <span class="text-warning">Us</span></h1>
                <div class="mx-auto bg-warning" style="width: 80px; height: 3px; border-radius: 2px;"></div>
                <p class="lead mt-4 text-white-50">Get in touch with us for bookings, inquiries, or just to say hello</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Information -->
            <div class="col-lg-5">
                <div class="bg-light rounded-4 p-4 h-100">
                    <h3 class="fw-bold mb-4">Get In Touch</h3>
                    <p class="text-muted mb-4">Have a question or want to work with us? Fill out the form and we'll get back to you within 24 hours.</p>
                    
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-map-marker-alt text-warning fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Our Location</h6>
                                <p class="text-muted mb-0">Dar es Salaam, Tanzania</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-envelope text-warning fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Email Us</h6>
                                <p class="text-muted mb-0"><?= SITE_EMAIL ?></p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-phone-alt text-warning fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Call Us</h6>
                                <p class="text-muted mb-0">+255 123 456 789</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-clock text-warning fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Working Hours</h6>
                                <p class="text-muted mb-0">Mon - Fri: 9:00 AM - 6:00 PM</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="border-top pt-4">
                        <h6 class="fw-bold mb-3">Follow Us</h6>
                        <div class="d-flex gap-3">
                            <a href="<?= FACEBOOK_URL ?>" class="btn btn-dark rounded-circle" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="<?= INSTAGRAM_URL ?>" class="btn btn-dark rounded-circle" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="<?= YOUTUBE_URL ?>" class="btn btn-dark rounded-circle" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="<?= TWITTER_URL ?>" class="btn btn-dark rounded-circle" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-lg-5">
                        <h3 class="fw-bold mb-4">Send Us a Message</h3>
                        
                        <?php if ($success_message): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i> <?= $success_message ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($error_message): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i> <?= $error_message ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Your Name *</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Email Address *</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Subject *</label>
                                    <input type="text" name="subject" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold small">Message *</label>
                                    <textarea name="message" class="form-control" rows="5" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-warning px-5 py-2 fw-bold rounded-pill">
                                        <i class="fas fa-paper-plane me-2"></i> Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm overflow-hidden rounded-4">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126916.74159662118!2d39.2015314743164!3d-6.792354199999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x185c4caf1234567%3A0x1234567890abcdef!2sDar%20es%20Salaam%2C%20Tanzania!5e0!3m2!1sen!2s!4v1700000000000!5m2!1sen!2s" 
                        width="100%" 
                        height="300" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Support/Business Section -->
<section class="py-5 bg-dark text-white">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <i class="fas fa-handshake text-warning display-6 mb-3"></i>
                <h3 class="fw-bold mb-3">Business Inquiries</h3>
                <p class="text-white-50 mb-4">For bookings, collaborations, and business opportunities</p>
                <div class="d-inline-block bg-white bg-opacity-10 rounded-3 p-3">
                    <small class="text-warning text-uppercase fw-bold">Email for Business</small>
                    <h4 class="fw-bold text-white mb-0">booking@blaqfalconz.com</h4>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?> 
