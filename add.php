
<?php
require __DIR__ . '/connect.php';

$errors = [];

$CourseName = '';
$Description = '';
$Level = '';
$DurationWeeks = '';
$CategoryLabel = '';
$ImageURL = '';
$AltText = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $CourseName = trim($_POST['CourseName'] ?? '');
    $Description = trim($_POST['Description'] ?? '');
    $Level = trim($_POST['Level'] ?? '');
    $DurationWeeks = trim($_POST['DurationWeeks'] ?? '');
    $CategoryLabel = trim($_POST['CategoryLabel'] ?? '');
    $ImageURL = trim($_POST['ImageURL'] ?? '');
    $AltText = trim($_POST['AltText'] ?? '');

    if ($CourseName === '' || mb_strlen($CourseName) > 150) {
        $errors[] = 'Course name is required and must not exceed 150 characters.';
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

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO Courses
            (CourseName, Description, Level, DurationWeeks, CategoryLabel, ImageURL, AltText)
            VALUES
            (:CourseName, :Description, :Level, :DurationWeeks, :CategoryLabel, :ImageURL, :AltText)'
        );

        $stmt->execute([
            'CourseName' => $CourseName,
            'Description' => $Description,
            'Level' => $Level,
            'DurationWeeks' => (int)$DurationWeeks,
            'CategoryLabel' => $CategoryLabel,
            'ImageURL' => $ImageURL !== '' ? $ImageURL : null,
            'AltText' => $AltText !== '' ? $AltText : null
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
    <title>Add Course - EduNest</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="container">

    <h2>Add New Course</h2>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post">

        <label for="CourseName">Course Name</label>
        <input type="text" id="CourseName" name="CourseName"
               value="<?= htmlspecialchars($CourseName) ?>" required>

        <label for="Description">Description</label>
        <textarea id="Description" name="Description" required><?= htmlspecialchars($Description) ?></textarea>

        <label for="Level">Level</label>
        <select id="Level" name="Level" required>
            <option value="">Select Level</option>
            <option value="Beginner">Beginner</option>
            <option value="Intermediate">Intermediate</option>
            <option value="Advanced">Advanced</option>
        </select>

        <label for="DurationWeeks">Duration (Weeks)</label>
        <input type="number" id="DurationWeeks" name="DurationWeeks"
               min="1" value="<?= htmlspecialchars($DurationWeeks) ?>" required>

        <label for="CategoryLabel">Category</label>
        <input type="text" id="CategoryLabel" name="CategoryLabel"
               value="<?= htmlspecialchars($CategoryLabel) ?>" required>

        <label for="ImageURL">Image URL</label>
        <input type="url" id="ImageURL" name="ImageURL"
               value="<?= htmlspecialchars($ImageURL) ?>">

        <label for="AltText">Image Alt Text</label>
        <input type="text" id="AltText" name="AltText"
               value="<?= htmlspecialchars($AltText) ?>">

        <button type="submit">Add Course</button>

    </form>

    <p><a href="index.php">Back to Courses</a></p>

</main>

</body>
</html>
