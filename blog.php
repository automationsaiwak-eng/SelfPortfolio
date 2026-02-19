<?php
include 'includes/db.php';
include 'includes/header.php';

// Pagination
$limit = 6;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$stmt = $pdo->query("SELECT count(id) FROM blog_posts");
$total_rows = $stmt->fetchColumn();
$total_pages = ceil($total_rows / $limit);

$stmt = $pdo->prepare("SELECT * FROM blog_posts ORDER BY created_at DESC LIMIT ?, ?");
$stmt->bindValue(1, $start, PDO::PARAM_INT);
$stmt->bindValue(2, $limit, PDO::PARAM_INT);
$stmt->execute();
?>

<header class="py-5 bg-light text-center">
    <div class="container">
        <h1 class="display-4 fw-bold" data-aos="fade-down">My Blog</h1>
        <p class="lead mb-0">Thoughts, tutorials, and updates.</p>
    </div>
</header>

<section class="section-padding">
    <div class="container">
        <div class="row">
            <?php
            while ($row = $stmt->fetch()) {
            ?>
            <div class="col-md-4 mb-4" data-aos="fade-up">
                <div class="card h-100 shadow-sm">
                    <?php if($row['image']): ?>
                        <img src="uploads/<?php echo $row['image']; ?>" class="card-img-top" alt="<?php echo $row['title']; ?>" style="height: 200px; object-fit: cover;">
                    <?php endif; ?>
                    <div class="card-body">
                        <small class="text-muted"><?php echo date('F j, Y', strtotime($row['created_at'])); ?></small>
                        <h5 class="card-title mt-2"><?php echo $row['title']; ?></h5>
                        <p class="card-text text-muted"><?php echo substr(strip_tags($row['content']), 0, 100); ?>...</p>
                        <a href="blog-details.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm stretched-link">Read More</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>

        <!-- Pagination -->
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center">
                <?php if($page > 1): ?>
                <li class="page-item"><a class="page-link" href="?page=<?php echo $page-1; ?>">Previous</a></li>
                <?php endif; ?>
                
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>"><a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
                <?php endfor; ?>

                <?php if($page < $total_pages): ?>
                <li class="page-item"><a class="page-link" href="?page=<?php echo $page+1; ?>">Next</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
