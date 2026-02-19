<?php
include '../includes/db.php';
include 'includes/header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ?");
    $stmt->execute([$id]);
    echo "<script>window.location.href='manage-skills.php';</script>";
}

// Handle Add/Edit
$edit_mode = false;
$skill = ['skill_name' => '', 'percentage' => ''];

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM skills WHERE id = ?");
    $stmt->execute([$id]);
    $skill = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $skill_name = $_POST['skill_name'];
    $percentage = $_POST['percentage'];

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE skills SET skill_name=?, percentage=? WHERE id=?");
        $stmt->execute([$skill_name, $percentage, $_POST['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO skills (skill_name, percentage) VALUES (?, ?)");
        $stmt->execute([$skill_name, $percentage]);
    }
    echo "<script>window.location.href='manage-skills.php';</script>";
}
?>

<h2>Manage Skills</h2>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header"><?php echo $edit_mode ? 'Edit Skill' : 'Add New Skill'; ?></div>
            <div class="card-body">
                <form method="POST">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="id" value="<?php echo $skill['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label>Skill Name</label>
                        <input type="text" name="skill_name" class="form-control" value="<?php echo htmlspecialchars($skill['skill_name']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Percentage (0-100)</label>
                        <input type="number" name="percentage" class="form-control" min="0" max="100" value="<?php echo htmlspecialchars($skill['percentage']); ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100"><?php echo $edit_mode ? 'Update' : 'Add'; ?></button>
                    <?php if ($edit_mode): ?>
                        <a href="manage-skills.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Existing Skills</div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Skill</th>
                            <th>Percentage</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM skills ORDER BY percentage DESC");
                        while ($row = $stmt->fetch()) {
                            echo "<tr>
                                <td>{$row['skill_name']}</td>
                                <td>{$row['percentage']}%</td>
                                <td>
                                    <a href='manage-skills.php?edit={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                    <a href='manage-skills.php?delete={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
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
