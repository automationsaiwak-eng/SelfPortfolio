<?php
include 'includes/header.php';
?>

<header class="py-5 bg-dark text-white text-center">
    <div class="container">
        <h1 class="display-4 fw-bold" data-aos="fade-down">About Me</h1>
        <p class="lead mb-0">Learn more about my journey and experience.</p>
    </div>
</header>

<section class="section-padding">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-5" data-aos="fade-right">
                <img src="assets/images/profile.jpg" alt="Profile" class="img-fluid rounded shadow-lg">
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <h3 class="mb-3">Who am I?</h3>
                <p class="lead">I'm John Anderson, a dedicated Full Stack Web Developer based in New York, USA.</p>
                <p>With over 5 years of experience in the tech industry, I specialize in building high-quality, scalable web applications. My journey started with simple HTML pages and has evolved into complex system architectures using modern frameworks.</p>
                <div class="row mt-4">
                    <div class="col-6 mb-3">
                        <i class="fas fa-check-circle text-primary me-2"></i> Clean Code
                    </div>
                    <div class="col-6 mb-3">
                        <i class="fas fa-check-circle text-primary me-2"></i> Modern Design
                    </div>
                    <div class="col-6 mb-3">
                        <i class="fas fa-check-circle text-primary me-2"></i> SEO Optimized
                    </div>
                    <div class="col-6 mb-3">
                        <i class="fas fa-check-circle text-primary me-2"></i> Fast Support
                    </div>
                </div>
                <a href="contact.php" class="btn btn-primary mt-3">Hire Me</a>
            </div>
        </div>

        <!-- Experience Timeline -->
        <div class="row mt-5">
            <div class="col-12 text-center mb-4">
                <h2 data-aos="fade-up">My Experience</h2>
            </div>
            <div class="col-md-6 offset-md-3" data-aos="fade-up">
                <ul class="list-group list-group-flush border-start border-3 border-primary ps-4">
                    <li class="list-group-item bg-transparent border-0 mb-4 p-0">
                        <h5 class="fw-bold">Senior Developer</h5>
                        <p class="text-muted mb-1">Tech Solutions Inc. | 2023 - Present</p>
                        <p>Leading a team of developers to build enterprise-level applications.</p>
                    </li>
                    <li class="list-group-item bg-transparent border-0 mb-4 p-0">
                        <h5 class="fw-bold">Web Developer</h5>
                        <p class="text-muted mb-1">Creative Agency | 2021 - 2023</p>
                        <p>Developed dynamic websites for various clients using PHP and WordPress.</p>
                    </li>
                    <li class="list-group-item bg-transparent border-0 mb-4 p-0">
                        <h5 class="fw-bold">Junior Frontend Dev</h5>
                        <p class="text-muted mb-1">StartUp Hub | 2019 - 2021</p>
                        <p>Started my career focusing on UI/UX and responsive design.</p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
