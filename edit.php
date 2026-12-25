
<?php
require_once __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT * FROM Courses WHERE CourseID = :id"
);
$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

$CourseName = $course['CourseName'];
$Description = $course['Description'];
$Level = $course['Level'];
$DurationWeeks = $course['DurationWeeks'];
$CategoryLabel = $course['CategoryLabel'];
$ImageURL = $course['ImageURL'] ?? '';
$AltText = $course['AltText'] ?? '';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $CourseName = trim($_POST['CourseName'] ?? '');
    $Description = trim($_POST['Description'] ?? '');
    $Level = trim($_POST['Level'] ?? '');
    $DurationWeeks = trim($_POST['DurationWeeks'] ?? '');
    $CategoryLabel = trim($_POST['CategoryLabel'] ?? '');
    $ImageURL = trim($_POST['ImageURL'] ?? '');
    $AltText = trim($_POST['AltText'] ?? '');

    if ($CourseName === '' || mb_strlen($CourseName) > 150) {
        $errors[] = 'Course name is required (maximum 150 characters).';
    }

    if ($Description === '') {
        $errors[] = 'Description is required.';
    }

    if (!in_array($Level, ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Please select a valid level.';
    }

    if (filter_var($DurationWeeks, FILTER_VALIDATE_INT) === false || (int)$DurationWeeks < 1) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    if ($CategoryLabel === '') {
        $errors[] = 'Category is required.';
    }

    if ($ImageURL !== '' && !filter_var($ImageURL, FILTER_VALIDATE_URL)) {
        $errors[] = 'Please enter a valid image URL.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            "UPDATE Courses SET
                CourseName = :CourseName,
                Description = :Description,
                Level = :Level,
                DurationWeeks = :DurationWeeks,
                CategoryLabel = :CategoryLabel,
                ImageURL = :ImageURL,
                AltText = :AltText
             WHERE CourseID = :id"
        );

        $stmt->execute([
            'CourseName' => $CourseName,
            'Description' => $Description,
            'Level' => $Level,
            'DurationWeeks' => (int)$DurationWeeks,
            'CategoryLabel' => $CategoryLabel,
            'ImageURL' => $ImageURL !== '' ? $ImageURL : null,
            'AltText' => $AltText !== '' ? $AltText : null,
            'id' => $id
        ]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course | EduNest</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="container section">
    <h1>Edit Course</h1>

    <?php foreach ($errors as $error): ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endforeach; ?>

    <form method="POST" action="edit.php?id=<?php echo $id; ?>">

        <label>Course Name</label>
        <input type="text" name="CourseName"
            value="<?php echo htmlspecialchars($CourseName, ENT_QUOTES, 'UTF-8'); ?>"
            required>

        <label>Description</label>
        <textarea name="Description" required><?php
            echo htmlspecialchars($Description, ENT_QUOTES, 'UTF-8');
        ?></textarea>

        <label>Level</label>
        <select name="Level" required>
            <option value="Beginner" <?php echo $Level === 'Beginner' ? 'selected' : ''; ?>>Beginner</option>
            <option value="Intermediate" <?php echo $Level === 'Intermediate' ? 'selected' : ''; ?>>Intermediate</option>
            <option value="Advanced" <?php echo $Level === 'Advanced' ? 'selected' : ''; ?>>Advanced</option>
        </select>

        <label>Duration (Weeks)</label>
        <input type="number" name="DurationWeeks"
            value="<?php echo htmlspecialchars((string)$DurationWeeks, ENT_QUOTES, 'UTF-8'); ?>"
            min="1" required>

        <label>Category</label>
        <input type="text" name="CategoryLabel"
            value="<?php echo htmlspecialchars($CategoryLabel, ENT_QUOTES, 'UTF-8'); ?>"
            required>

        <label>Image URL</label>
        <input type="url" name="ImageURL"
            value="<?php echo htmlspecialchars($ImageURL, ENT_QUOTES, 'UTF-8'); ?>">

        <label>Alt Text</label>
        <input type="text" name="AltText"
            value="<?php echo htmlspecialchars($AltText, ENT_QUOTES, 'UTF-8'); ?>">

        <button type="submit">Save Changes</button>

        <a href="index.php">Cancel</a>

    </form>
</main>

</body>
</html>
