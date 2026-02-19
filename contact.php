<?php
include 'includes/db.php';
include 'includes/header.php';

$msg = '';
$msgClass = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$name, $email, $subject, $message])) {
                $msg = "Message sent successfully!";
                $msgClass = "alert-success";
            } else {
                $msg = "Failed to send message.";
                $msgClass = "alert-danger";
            }
        } catch (PDOException $e) {
            $msg = "Error: " . $e->getMessage();
            $msgClass = "alert-danger";
        }
    } else {
        $msg = "Please fill in all fields.";
        $msgClass = "alert-danger";
    }
}
?>

<header class="py-5 bg-light text-center">
    <div class="container">
        <h1 class="display-4 fw-bold" data-aos="fade-down">Contact Me</h1>
        <p class="lead mb-0">Get in touch for opportunities or collaborations.</p>
    </div>
</header>

<section class="section-padding" id="hire">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 mb-5" data-aos="fade-right">
                <div class="contact-info">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary text-white rounded-circle p-3 me-3">
                            <i class="fas fa-map-marker-alt fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Location</h5>
                            <p class="text-muted mb-0">New York, USA</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary text-white rounded-circle p-3 me-3">
                            <i class="fas fa-envelope fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Email</h5>
                            <p class="text-muted mb-0">john@example.com</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary text-white rounded-circle p-3 me-3">
                            <i class="fas fa-phone fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Phone</h5>
                            <p class="text-muted mb-0">+1 234 567 890</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <?php if($msg): ?>
                    <div class="alert <?php echo $msgClass; ?>">
                        <?php echo $msg; ?>
                    </div>
                <?php endif; ?>
                <form method="POST" class="shadow p-4 rounded bg-white">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
