<?php
include 'includes/db.php';
include 'includes/header.php';
?>

<!-- Hero Section -->
<header class="hero-section">
    <div class="container" data-aos="fade-up">
        <img src="assets/images/profile.jpg" alt="Profile Image" class="hero-img mb-4">
        <h1 class="display-4 fw-bold">I'm John Anderson</h1>
        <p class="lead">I'm a <span class="text-primary fw-bold" id="typing-text">Full Stack Web Developer</span></p>
        <div class="mt-4">
            <a href="contact.php" class="btn btn-primary btn-lg me-3">Hire Me</a>
            <a href="#" class="btn btn-outline-dark btn-lg">Download CV</a>
        </div>
    </div>
</header>

<!-- About Section -->
<section id="about" class="section-padding">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">About Me</h2>
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <img src="https://via.placeholder.com/600x400" alt="About Me" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-6 mt-4 mt-lg-0" data-aos="fade-left">
                <h3>Passionate Web Developer</h3>
                <p>Hello! I am John Anderson, a passionate Full Stack Web Developer based in New York. I have experience in building modern, responsive, and dynamic websites using the latest technologies.</p>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <ul>
                            <li><strong>Name:</strong> John Anderson</li>
                            <li><strong>Email:</strong> john@example.com</li>
                            <li><strong>Phone:</strong> +1 234 567 890</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul>
                            <li><strong>Age:</strong> 28</li>
                            <li><strong>Experience:</strong> 5 Years</li>
                            <li><strong>Freelance:</strong> Available</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section id="skills" class="section-padding bg-light">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">My Skills</h2>
        <div class="row">
            <?php
            $stmt = $pdo->query("SELECT * FROM skills ORDER BY percentage DESC");
            while ($skill = $stmt->fetch()) {
            ?>
            <div class="col-md-6 mb-4" data-aos="fade-up">
                <div class="d-flex justify-content-between">
                    <span class="fw-bold"><?php echo $skill['skill_name']; ?></span>
                    <span><?php echo $skill['percentage']; ?>%</span>
                </div>
                <div class="progress mt-2" style="height: 10px;">
                    <div class="progress-bar" role="progressbar" style="width: <?php echo $skill['percentage']; ?>%;" aria-valuenow="<?php echo $skill['percentage']; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="section-padding">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">My Services</h2>
        <div class="row">
            <?php
            $stmt = $pdo->query("SELECT * FROM services");
            while ($service = $stmt->fetch()) {
            ?>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 text-center p-4">
                    <div class="card-body">
                        <i class="<?php echo $service['icon']; ?> fa-3x text-primary mb-3"></i>
                        <h4 class="card-title"><?php echo $service['title']; ?></h4>
                        <p class="card-text text-muted"><?php echo $service['description']; ?></p>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="section-padding bg-light">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Recent Projects</h2>
        <div class="row">
            <?php
            $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 3");
            while ($project = $stmt->fetch()) {
            ?>
            <div class="col-md-4 mb-4" data-aos="fade-up">
                <div class="card h-100">
                    <img src="uploads/<?php echo $project['image']; ?>" class="card-img-top" alt="<?php echo $project['title']; ?>" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $project['title']; ?></h5>
                        <p class="card-text text-muted"><?php echo substr($project['description'], 0, 80); ?>...</p>
                        <a href="project-details.php?id=<?php echo $project['id']; ?>" class="btn btn-outline-primary btn-sm">View Details</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
        <div class="text-center mt-4">
            <a href="projects.php" class="btn btn-primary">View All Projects</a>
        </div>
    </div>
</section>

<!-- Contact CTA -->
<section class="section-padding text-white bg-dark text-center">
    <div class="container" data-aos="zoom-in">
        <h2>Have a Project in Mind?</h2>
        <p class="lead mb-4">Let's build something amazing together.</p>
        <a href="contact.php" class="btn btn-primary btn-lg">Contact Me</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
