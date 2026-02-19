<?php
include '../includes/db.php';
include 'includes/header.php';
?>

<h2>Dashboard</h2>
<p class="lead">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</p>

<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Projects</h5>
                <p class="card-text fs-2">
                    <?php echo $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn(); ?>
                </p>
                <a href="manage-projects.php" class="text-white">Manage Projects &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Blog Posts</h5>
                <p class="card-text fs-2">
                    <?php echo $pdo->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn(); ?>
                </p>
                <a href="manage-blog.php" class="text-white">Manage Blog &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Messages</h5>
                <p class="card-text fs-2">
                    <?php echo $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn(); ?>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
