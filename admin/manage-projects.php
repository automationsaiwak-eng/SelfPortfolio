<?php
include '../includes/db.php';
include 'includes/header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    echo "<script>window.location.href='manage-projects.php';</script>";
}

// Handle Add/Edit Project
$edit_mode = false;
$project = [
    'title' => '', 'description' => '', 'category' => '', 
    'technologies' => '', 'demo_link' => '', 'github_link' => ''
];

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    $project = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $technologies = $_POST['technologies'];
    $demo_link = $_POST['demo_link'];
    $github_link = $_POST['github_link'];
    
    // Image Upload
    $image = $project['image'] ?? '';
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../uploads/";
        $image = time() . "_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image);
    }

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        $stmt = $pdo->prepare("UPDATE projects SET title=?, description=?, image=?, category=?, technologies=?, demo_link=?, github_link=? WHERE id=?");
        $stmt->execute([$title, $description, $image, $category, $technologies, $demo_link, $github_link, $_POST['id']]);
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO projects (title, description, image, category, technologies, demo_link, github_link) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $image, $category, $technologies, $demo_link, $github_link]);
    }
    echo "<script>window.location.href='manage-projects.php';</script>";
}
?>

<h2>Manage Projects</h2>

<div class="card mb-4">
    <div class="card-header"><?php echo $edit_mode ? 'Edit Project' : 'Add New Project'; ?></div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="id" value="<?php echo $project['id']; ?>">
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($project['title']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Category</label>
                    <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($project['category']); ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3" required><?php echo htmlspecialchars($project['description']); ?></textarea>
            </div>

            <div class="mb-3">
                <label>Technologies Used</label>
                <input type="text" name="technologies" class="form-control" value="<?php echo htmlspecialchars($project['technologies']); ?>" placeholder="e.g. PHP, MySQL, Bootstrap">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Demo Link</label>
                    <input type="url" name="demo_link" class="form-control" value="<?php echo htmlspecialchars($project['demo_link']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>GitHub Link</label>
                    <input type="url" name="github_link" class="form-control" value="<?php echo htmlspecialchars($project['github_link']); ?>">
                </div>
            </div>

            <div class="mb-3">
                <label>Project Image</label>
                <input type="file" name="image" class="form-control" <?php echo $edit_mode ? '' : 'required'; ?>>
                <?php if ($edit_mode && $project['image']): ?>
                    <img src="../uploads/<?php echo $project['image']; ?>" width="100" class="mt-2">
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-success"><?php echo $edit_mode ? 'Update Project' : 'Add Project'; ?></button>
            <?php if ($edit_mode): ?>
                <a href="manage-projects.php" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Existing Projects</div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
                while ($row = $stmt->fetch()) {
                    echo "<tr>
                        <td>{$row['title']}</td>
                        <td>{$row['category']}</td>
                        <td><img src='../uploads/{$row['image']}' width='50'></td>
                        <td>
                            <a href='manage-projects.php?edit={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                            <a href='manage-projects.php?delete={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
