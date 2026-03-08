<?php
require 'db.php';

function generateUniqueStudentId($pdo) {
    do {
        $letter = chr(rand(65, 90)); // A-Z
        $number = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
        $id = $letter . $number;

        $check = $pdo->prepare("SELECT 1 FROM students WHERE student_id = ?");
        $check->execute([$id]);
    } while ($check->fetch());

    return $id;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $age    = !empty($_POST['age']) ? (int)$_POST['age'] : null;
    $course = trim($_POST['course'] ?? '');

    if (empty($name))   $errors[] = "Name is required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email required";

    if (empty($errors)) {
        try {
            $student_id = generateUniqueStudentId($pdo);

            $stmt = $pdo->prepare("INSERT INTO students (student_id, name, email, age, course) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$student_id, $name, $email, $age, $course]);

            header("Location: index.php?msg=Student added! ID: $student_id");
            exit;
        } catch (PDOException $e) {
            $errors[] = ($e->getCode() == 23000) ? "Email already exists!" : "DB error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style> body {background:#f8f9fa;} .card {max-width:600px; margin:50px auto; box-shadow:0 10px 30px rgba(0,0,0,0.1);} </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header bg-success text-white text-center"><h3><i class="bi bi-person-plus"></i> Add New Student</h3></div>
        <div class="card-body">
            <?php if ($errors): ?>
                <div class="alert alert-danger"><?php foreach($errors as $e) echo "<p>$e</p>"; ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label fw-bold">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Age</label>
                        <input type="number" name="age" class="form-control" min="1">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Course</label>
                        <input type="text" name="course" class="form-control">
                    </div>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-success btn-lg px-5"><i class="bi bi-save"></i> Save</button>
                    <a href="index.php" class="btn btn-secondary btn-lg px-5">Cancel</a>
                </div>
            </form>
            <p class="text-center mt-3 text-muted small">ID will be auto-generated (e.g. B4827)</p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>