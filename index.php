<?php
require 'db.php';

if (isset($_GET['delete'])) {
    $student_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM students WHERE student_id = ?");
    $stmt->execute([$student_id]);
    header("Location: index.php?msg=Student deleted successfully");
    exit;
}

$search = trim($_GET['search'] ?? '');
$where = '';
$params = [];
if ($search !== '') {
    $like = "%$search%";
    $where = "WHERE student_id LIKE ? OR name LIKE ? OR email LIKE ?";
    $params = [$like, $like, $like];
}

$stmt = $pdo->prepare("SELECT * FROM students $where ORDER BY student_id DESC");
$stmt->execute($params);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f8f9fa; }
        .navbar { background: linear-gradient(135deg, #0d6efd, #198754); }
        .card { box-shadow: 0 4px 15px rgba(0,0,0,0.1); border: none; }
        .table th { background: #198754; color: white; }
        .btn { transition: all 0.3s; }
        .btn:hover { transform: translateY(-2px); }
        
        .btn-outline-secondary:hover {
    background-color: #198754;
    color: white;
    border-color: #198754;
}
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#"><i class="bi bi-mortarboard-fill"></i> Student Management</a>
        <div class="text-white">Make Better Manage Student</div>
    </div>
</nav>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="bi bi-people-fill text-success"></i> All Students</h4>
            <a href="create.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Add New Student</a>
        </div>
        
        <div class="card-body">
            <?php if (isset($_GET['msg'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i> <?= htmlspecialchars($_GET['msg']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
<form class="mb-4">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Search by ID, Name or Email..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Search</button>
        
        <?php if ($search !== ''): ?>
            <a href="index.php" class="btn btn-outline-secondary ms-2">
                <i class="bi bi-arrow-left-circle"></i> Show All Students
            </a>
        <?php endif; ?>
    </div>
</form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Age</th>
                            <th>Course</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($students)): ?>
                            <tr><td colspan="6" class="text-center py-5">No students yet. Add one! 🚀</td></tr>
                        <?php else: ?>
                            <?php foreach ($students as $row): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($row['student_id']) ?></strong></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= $row['age'] ?: '—' ?></td>
                                    <td><?= htmlspecialchars($row['course'] ?: '—') ?></td>
                                    <td class="text-end">
                                        <a href="edit.php?id=<?= urlencode($row['student_id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                        <a href="?delete=<?= urlencode($row['student_id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this student forever?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<footer class="text-center py-4 mt-5 text-muted">
    Enjoy Our System 
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>