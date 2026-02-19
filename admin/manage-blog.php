<?php
include '../includes/db.php';
include 'includes/header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM blog_posts WHERE id = ?");
    $stmt->execute([$id]);
    echo "<script>window.location.href='manage-blog.php';</script>";
}

// Handle Add/Edit
$edit_mode = false;
$post = ['title' => '', 'content' => '', 'image' => ''];

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
    $stmt->execute([$id]);
    $post = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    
    // Image Upload
    $image = $post['image'] ?? '';
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../uploads/";
        $image = time() . "_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image);
    }

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE blog_posts SET title=?, content=?, image=? WHERE id=?");
        $stmt->execute([$title, $content, $image, $_POST['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO blog_posts (title, content, image) VALUES (?, ?, ?)");
        $stmt->execute([$title, $content, $image]);
    }
    echo "<script>window.location.href='manage-blog.php';</script>";
}
?>

<h2>Manage Blog Posts</h2>

<div class="card mb-4">
    <div class="card-header"><?php echo $edit_mode ? 'Edit Post' : 'Add New Post'; ?></div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
            <?php endif; ?>
            
            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($post['title']); ?>" required>
            </div>

            <div class="mb-3">
                <label>Content</label>
                <textarea name="content" class="form-control" rows="5" required><?php echo htmlspecialchars($post['content']); ?></textarea>
            </div>

            <div class="mb-3">
                <label>Featured Image</label>
                <input type="file" name="image" class="form-control" <?php echo $edit_mode ? '' : 'required'; ?>>
                <?php if ($edit_mode && $post['image']): ?>
                    <img src="../uploads/<?php echo $post['image']; ?>" width="100" class="mt-2">
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-success"><?php echo $edit_mode ? 'Update Post' : 'Add Post'; ?></button>
            <?php if ($edit_mode): ?>
                <a href="manage-blog.php" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Existing Posts</div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC");
                while ($row = $stmt->fetch()) {
                    echo "<tr>
                        <td>{$row['title']}</td>
                        <td>{$row['created_at']}</td>
                        <td>
                            <a href='manage-blog.php?edit={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                            <a href='manage-blog.php?delete={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
