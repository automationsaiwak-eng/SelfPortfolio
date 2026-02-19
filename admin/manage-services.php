<?php
include '../includes/db.php';
include 'includes/header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$id]);
    echo "<script>window.location.href='manage-services.php';</script>";
}

// Handle Add/Edit
$edit_mode = false;
$service = ['title' => '', 'description' => '', 'icon' => ''];

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $service = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $icon = $_POST['icon'];

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE services SET title=?, description=?, icon=? WHERE id=?");
        $stmt->execute([$title, $description, $icon, $_POST['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO services (title, description, icon) VALUES (?, ?, ?)");
        $stmt->execute([$title, $description, $icon]);
    }
    echo "<script>window.location.href='manage-services.php';</script>";
}
?>

<h2>Manage Services</h2>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header"><?php echo $edit_mode ? 'Edit Service' : 'Add New Service'; ?></div>
            <div class="card-body">
                <form method="POST">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="id" value="<?php echo $service['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($service['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3" required><?php echo htmlspecialchars($service['description']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Icon Class (FontAwesome)</label>
                        <input type="text" name="icon" class="form-control" value="<?php echo htmlspecialchars($service['icon']); ?>" placeholder="fas fa-code" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100"><?php echo $edit_mode ? 'Update' : 'Add'; ?></button>
                    <?php if ($edit_mode): ?>
                        <a href="manage-services.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Existing Services</div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Icon</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM services ORDER BY created_at DESC");
                        while ($row = $stmt->fetch()) {
                            echo "<tr>
                                <td><i class='{$row['icon']} fa-2x'></i></td>
                                <td>{$row['title']}</td>
                                <td>" . substr($row['description'], 0, 50) . "...</td>
                                <td>
                                    <a href='manage-services.php?edit={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                    <a href='manage-services.php?delete={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
