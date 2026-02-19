<?php
include 'includes/db.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: blog.php");
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    echo "<div class='container py-5 text-center'><h2>Post Not Found</h2><a href='blog.php' class='btn btn-primary'>Back to Blog</a></div>";
    include 'includes/footer.php';
    exit;
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8" data-aos="fade-up">
            <?php if($post['image']): ?>
                <img src="uploads/<?php echo $post['image']; ?>" class="img-fluid rounded shadow mb-4 w-100" alt="<?php echo $post['title']; ?>">
            <?php endif; ?>
            
            <h1 class="fw-bold mb-3"><?php echo $post['title']; ?></h1>
            <p class="text-muted mb-4"><i class="far fa-calendar-alt"></i> <?php echo date('F j, Y', strtotime($post['created_at'])); ?> | <i class="far fa-user"></i> Admin</p>
            
            <div class="blog-content">
                <?php echo nl2br($post['content']); ?>
            </div>

            <div class="mt-5 text-center">
                <a href="blog.php" class="btn btn-outline-secondary">Back to Blog</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
