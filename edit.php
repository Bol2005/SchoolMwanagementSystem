<?php
require 'db.php';

$student_id = $_GET['id'] ?? '';
if (!$student_id) die("Missing ID");

$stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();
if (!$student) die("Student not found");

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $age    = !empty($_POST['age']) ? (int)$_POST['age'] : null;
    $course = trim($_POST['course'] ?? '');

    if (empty($name))   $errors[] = "Name required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email required";

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE students SET name=?, email=?, age=?, course=? WHERE student_id=?");
            $stmt->execute([$name, $email, $age, $course, $student_id]);
            header("Location: index.php?msg=Updated successfully");
            exit;
        } catch (PDOException $e) {
            $errors[] = ($e->getCode() == 23000) ? "Email already used!" : $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit <?= htmlspecialchars($student_id) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style> body {background:#f8f9fa;} .card {max-width:600px; margin:50px auto; box-shadow:0 10px 30px rgba(0,0,0,0.1);} </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header bg-warning text-white text-center"><h3><i class="bi bi-pencil-square"></i> Edit Student (<?= htmlspecialchars($student_id) ?>)</h3></div>
        <div class="card-body">
            <?php if ($errors): ?>
                <div class="alert alert-danger"><?php foreach($errors as $e) echo "<p>$e</p>"; ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label fw-bold">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($student['name']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($student['email']) ?>">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Age</label>
                        <input type="number" name="age" class="form-control" min="1" value="<?= htmlspecialchars($student['age'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Course</label>
                        <input type="text" name="course" class="form-control" value="<?= htmlspecialchars($student['course'] ?? '') ?>">
                    </div>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-warning btn-lg px-5"><i class="bi bi-save"></i> Update</button>
                    <a href="index.php" class="btn btn-secondary btn-lg px-5">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>