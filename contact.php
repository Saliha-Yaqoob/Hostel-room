<?php 
include 'db.php'; // Database connection file
session_start();

$status_msg = "";
$status_type = ""; // 'success' ya 'danger'

// Jab user "Send Message" button dabaye
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_message'])) {
    
    // Form se data lena
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Data ko array mein pack karna
    $contactData = [
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'message' => $message,
        'submitted_at' => new MongoDB\BSON\UTCDateTime() // Current time save karne ke liye
    ];

    try {
        // MongoDB mein save karna
        $messagesCollection->insertOne($contactData);
        $status_msg = "Thank you! Your message has been sent and saved successfully.";
        $status_type = "success";
    } catch (Exception $e) {
        $status_msg = "Error: Could not save message. " . $e->getMessage();
        $status_type = "danger";
    }
}
?>
<?php include 'header.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="container py-5">
    <h1 class="text-center mb-5 fw-bold" style="color: #c0392b;">Contact Information</h1>

    <?php if ($status_msg != ""): ?>
        <div class="alert alert-<?php echo $status_type; ?> alert-dismissible fade show" role="alert">
            <?php echo $status_msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-envelope me-2"></i>Send Message</h5>
                </div>
                <div class="card-body">
                    <form action="contact.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter your full name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" placeholder="email@example.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" class="form-control" name="subject" placeholder="What is this about?" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" name="message" rows="5" placeholder="Write your message here..." required></textarea>
                        </div>
                        <button type="submit" name="submit_message" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Chief Warden</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="assets/images/warden1.jpg" class="rounded-circle border" width="120" height="120" alt="Chief Warden" style="object-fit: cover;">
                    </div>
                    <h4 class="text-center">Mam warda</h4>
                    <p class="text-center text-muted">Chief Warden</p>
                    
                    <div class="contact-info ps-3">
                        <p><i class="fas fa-phone me-2 text-primary"></i> +92 300 1234567</p>
                        <p><i class="fas fa-envelope me-2 text-primary"></i> chiefwarden@tuf.edu.pk</p>
                        <p><i class="fas fa-clock me-2 text-primary"></i> Office Hours: 9:00 AM - 5:00 PM</p>
                        <p><i class="fas fa-map-marker-alt me-2 text-primary"></i> Office: Admin Block, Ground Floor</p>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Deputy Warden (Female Hostels)</h5>
                </div>
                <div class="card-body">
                    <h5>Mam samia</h5>
                    <p class="text-muted">Deputy Warden</p>
                    
                    <div class="contact-info ps-3">
                        <p><i class="fas fa-phone me-2 text-primary"></i> +92 300 7654321</p>
                        <p><i class="fas fa-envelope me-2 text-primary"></i> sarah.ahmed@tuf.edu.pk</p>
                        <p><i class="fas fa-map-marker-alt me-2 text-primary"></i> Office: Maryam Hall, Room 101</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-warning">
                    <h5 class="mb-0 text-white">Hall Wardens Contact Information</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 border-end">
                            <i class="fas fa-female fa-2x text-primary mb-2"></i>
                            <h6>Maryam Hall</h6>
                            <p class="mb-0">Ms. Fatima Ali</p>
                            <small class="text-muted">+92 321 1234567</small>
                        </div>
                        <div class="col-md-3 border-end">
                            <i class="fas fa-building fa-2x text-success mb-2"></i>
                            <h6>Fatima Hall</h6>
                            <p class="mb-0">Mr. Hassan Raza</p>
                            <small class="text-muted">+92 321 2345678</small>
                        </div>
                        <div class="col-md-3 border-end">
                            <i class="fas fa-building fa-2x text-danger mb-2"></i>
                            <h6>Ayesha Hall</h6>
                            <p class="mb-0">Ms. Ayesha Malik</p>
                            <small class="text-muted">+92 321 3456789</small>
                        </div>
                        <div class="col-md-3">
                            <i class="fas fa-building fa-2x text-info mb-2"></i>
                            <h6>Ruquiya Hall</h6>
                            <p class="mb-0">Mam warda</p>
                            <small class="text-muted">+92 321 4567890</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card bg-danger text-white shadow-sm">
                <div class="card-body">
                    <h5 class="text-center mb-4"><i class="fas fa-exclamation-triangle me-2"></i>Emergency Contacts (24/7)</h5>
                    <div class="row text-center">
                        <div class="col-md-4">
                            <i class="fas fa-ambulance fa-2x mb-2"></i>
                            <h6>Medical</h6>
                            <p class="mb-0">+92 300 1122334</p>
                        </div>
                        <div class="col-md-4">
                            <i class="fas fa-shield-alt fa-2x mb-2"></i>
                            <h6>Security</h6>
                            <p class="mb-0">+92 300 2233445</p>
                        </div>
                        <div class="col-md-4">
                            <i class="fas fa-fire-extinguisher fa-2x mb-2"></i>
                            <h6>Fire</h6>
                            <p class="mb-0">+92 300 3344556</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>