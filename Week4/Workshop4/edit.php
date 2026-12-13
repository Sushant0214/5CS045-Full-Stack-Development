<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT id, title, description, level_id, duration_weeks, image_url
     FROM topics
     WHERE id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$levelStmt = $pdo->prepare('SELECT level_id, level_name FROM difficulty_levels ORDER BY level_id ASC');
$levelStmt->execute();
$levels = $levelStmt->fetchAll();
$validLevelIds = array_map(static fn(array $l): int => (int) $l['level_id'], $levels);

$title = $record['title'];
$description = $record['description'];
$levelId = $record['level_id'];
$durationWeeks = $record['duration_weeks'];
$imageUrl = $record['image_url'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $levelId = filter_var($_POST['level_id'] ?? '', FILTER_VALIDATE_INT);
    $durationWeeks = filter_var($_POST['duration_weeks'] ?? '', FILTER_VALIDATE_INT);
    $imageUrl = trim($_POST['image_url'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }

    if ($description === '' || mb_strlen($description) > 500) {
        $errors[] = 'Description is required and must be 500 characters or fewer.';
    }

    if ($levelId === false || $levelId < 1 || !in_array($levelId, $validLevelIds, true)) {
        $errors[] = 'Please select a valid difficulty level.';
    }

    if ($durationWeeks === false || $durationWeeks < 1 || $durationWeeks > 520) {
        $errors[] = 'Duration must be a whole number of weeks (at least 1).';
    }

    if ($imageUrl === '' || mb_strlen($imageUrl) > 512) {
        $errors[] = 'Image URL or filename is required and must be 512 characters or fewer.';
    }

    if (!$errors) {
        $update = $pdo->prepare(
            'UPDATE topics
             SET title = :title,
                 description = :description,
                 level_id = :level_id,
                 duration_weeks = :duration_weeks,
                 image_url = :image_url
             WHERE id = :id'
        );
        $update->execute([
            'title' => $title,
            'description' => $description,
            'level_id' => $levelId,
            'duration_weeks' => $durationWeeks,
            'image_url' => $imageUrl,
            'id' => $id,
        ]);

        header('Location: index.php');
        exit;
    }

    $levelId = $_POST['level_id'] ?? '';
    $durationWeeks = $_POST['duration_weeks'] ?? '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Topic — Otter Studies</title>
  <link rel="stylesheet" href="Workshop2.css">
</head>
<body>

  <header class="site-header">
    <nav>
      <a href="index.php" class="logo">Otter <span>Studies</span></a>
      <ul class="nav-links">
        <li><a href="index.php">Topics</a></li>
        <li><a href="add.php">Add Topic</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section class="gallery-section">
      <h2>Edit Topic</h2>

      <?php if ($errors): ?>
        <ul class="errors">
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <form method="post">
        <p>
          <label for="title">Title</label><br>
          <input type="text" id="title" name="title" maxlength="100" required
                 value="<?= htmlspecialchars($title) ?>">
        </p>

        <p>
          <label for="description">Description</label><br>
          <textarea id="description" name="description" rows="4" cols="45" maxlength="500" required><?= htmlspecialchars($description) ?></textarea>
        </p>

        <p>
          <label for="level_id">Difficulty Level</label><br>
          <select id="level_id" name="level_id" required>
            <?php foreach ($levels as $level): ?>
              <option value="<?= (int) $level['level_id'] ?>"
                <?= ((string) $levelId === (string) $level['level_id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($level['level_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </p>

        <p>
          <label for="duration_weeks">Duration (weeks)</label><br>
          <input type="number" id="duration_weeks" name="duration_weeks" min="1" max="520" required
                 value="<?= htmlspecialchars((string) $durationWeeks) ?>">
        </p>

        <p>
          <label for="image_url">Image URL (or filename in uploads/)</label><br>
          <input type="text" id="image_url" name="image_url" maxlength="512" required
                 value="<?= htmlspecialchars($imageUrl) ?>">
        </p>

        <button type="submit" class="button">Save changes</button>
        <a href="index.php">Cancel</a>
      </form>
    </section>
  </main>

</body>
</html>