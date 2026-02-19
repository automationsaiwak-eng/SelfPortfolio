<?php
include 'includes/db.php';
include 'includes/header.php';
?>

<!-- Header -->
<header class="py-5 bg-light text-center">
    <div class="container">
        <h1 class="display-4 fw-bold" data-aos="fade-down">My Projects</h1>
        <p class="lead mb-0">Showcasing my latest work and case studies.</p>
    </div>
</header>

<!-- Projects Grid -->
<section class="section-padding">
    <div class="container">
        
        <!-- Filter Buttons -->
        <div class="row mb-5 text-center" data-aos="fade-up">
            <div class="col-12">
                <button class="btn btn-primary m-1 filter-btn active" data-filter="all">All</button>
                <?php
                $cats = $pdo->query("SELECT DISTINCT category FROM projects")->fetchAll(PDO::FETCH_COLUMN);
                foreach ($cats as $cat) {
                    echo "<button class='btn btn-outline-primary m-1 filter-btn' data-filter='" . htmlspecialchars($cat) . "'>" . htmlspecialchars($cat) . "</button>";
                }
                ?>
            </div>
        </div>

        <div class="row" id="project-list">
            <?php
            $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
            while ($project = $stmt->fetch()) {
            ?>
            <div class="col-md-4 mb-4 project-item" data-category="<?php echo htmlspecialchars($project['category']); ?>" data-aos="fade-up">
                <div class="card h-100 shadow-sm">
                    <img src="uploads/<?php echo $project['image']; ?>" class="card-img-top" alt="<?php echo $project['title']; ?>" style="height: 220px; object-fit: cover;">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2"><?php echo $project['category']; ?></span>
                        <h5 class="card-title"><?php echo $project['title']; ?></h5>
                        <p class="card-text text-muted"><?php echo substr($project['description'], 0, 90); ?>...</p>
                        <a href="project-details.php?id=<?php echo $project['id']; ?>" class="btn btn-outline-primary btn-sm stretched-link">View Details</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<script>
    // Simple Filter Script
    document.addEventListener('DOMContentLoaded', function() {
        const buttons = document.querySelectorAll('.filter-btn');
        const items = document.querySelectorAll('.project-item');

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                // Active class
                buttons.forEach(b => {
                    b.classList.remove('btn-primary', 'active');
                    b.classList.add('btn-outline-primary');
                });
                btn.classList.remove('btn-outline-primary');
                btn.classList.add('btn-primary', 'active');

                const filter = btn.getAttribute('data-filter');

                items.forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-category') === filter) {
                        item.style.display = 'block';
                        // Re-trigger AOS
                        item.classList.add('aos-animate');
                    } else {
                        item.style.display = 'none';
                        item.classList.remove('aos-animate');
                    }
                });
            });
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
