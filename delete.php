
<?php
require_once __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT CourseID, CourseName FROM Courses WHERE CourseID = :id"
);
$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare(
            "DELETE FROM Courses WHERE CourseID = :id"
        );

        $stmt->execute(['id' => $id]);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course | EduNest</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="container section">

    <h1>Delete Course</h1>

    <p>
        Are you sure you want to delete
        <strong>
            <?php echo htmlspecialchars($course['CourseName'], ENT_QUOTES, 'UTF-8'); ?>
        </strong>?
    </p>

    <p>This action cannot be undone.</p>

    <?php if ($error !== ''): ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <button type="submit">Yes, Delete</button>
        <a href="index.php">Cancel</a>
    </form>

</main>

</body>
</html>
