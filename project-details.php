<?php
include 'includes/db.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: projects.php");
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch();

if (!$project) {
    echo "<div class='container py-5 text-center'><h2>Project Not Found</h2><a href='projects.php' class='btn btn-primary'>Back to Projects</a></div>";
    include 'includes/footer.php';
    exit;
}
?>

<header class="py-5 bg-dark text-white text-center" style="background: url('uploads/<?php echo $project['image']; ?>') no-repeat center center/cover; position: relative;">
    <div style="background: rgba(0,0,0,0.7); position: absolute; top:0; left:0; width:100%; height:100%;"></div>
    <div class="container position-relative z-1" data-aos="fade-up">
        <h1 class="display-3 fw-bold"><?php echo $project['title']; ?></h1>
        <p class="lead badge bg-primary fs-5"><?php echo $project['category']; ?></p>
    </div>
</header>

<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8" data-aos="fade-right">
                <img src="uploads/<?php echo $project['image']; ?>" class="img-fluid rounded shadow mb-4 w-100" alt="<?php echo $project['title']; ?>">
                <h3>Project Overview</h3>
                <p><?php echo nl2br($project['description']); ?></p>
                
                <h4 class="mt-4">Technologies Used</h4>
                <div class="mb-4">
                    <?php 
                    $techs = explode(',', $project['technologies']);
                    foreach($techs as $tech) {
                        echo "<span class='badge bg-secondary me-2 p-2 fs-6'>" . trim($tech) . "</span>";
                    }
                    ?>
                </div>

                <div class="mt-4">
                    <?php if ($project['demo_link']): ?>
                        <a href="<?php echo $project['demo_link']; ?>" target="_blank" class="btn btn-primary btn-lg me-3"><i class="fas fa-external-link-alt"></i> Live Demo</a>
                    <?php endif; ?>
                    <?php if ($project['github_link']): ?>
                        <a href="<?php echo $project['github_link']; ?>" target="_blank" class="btn btn-dark btn-lg"><i class="fab fa-github"></i> GitHub Repo</a>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="col-lg-4 mt-5 mt-lg-0" data-aos="fade-left">
                <div class="card shadow border-0">
                    <div class="card-body">
                        <h4>Project Details</h4>
                        <ul class="list-unstyled mt-3">
                            <li class="mb-2"><strong>Category:</strong> <?php echo $project['category']; ?></li>
                            <li class="mb-2"><strong>Date:</strong> <?php echo date('F Y', strtotime($project['created_at'])); ?></li>
                            <li class="mb-2"><strong>Client:</strong> Demo Client</li> <!-- Static for now -->
                        </ul>
                        <hr>
                        <h5>Need a similar project?</h5>
                        <a href="contact.php" class="btn btn-success w-100 mt-2">Hire Me</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
