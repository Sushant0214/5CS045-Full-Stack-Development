<?php
require 'auth_check.php';
require 'connect.php';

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
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $levelId = filter_var($_POST['level_id'] ?? '', FILTER_VALIDATE_INT);
    $durationWeeks = filter_var($_POST['duration_weeks'] ?? '', FILTER_VALIDATE_INT);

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

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $update = $pdo->prepare(
                'UPDATE topics
                 SET title = :title,
                     description = :description,
                     level_id = :level_id,
                     duration_weeks = :duration_weeks,
                     image_url = COALESCE(:image, image_url)
                 WHERE id = :id'
            );
            $update->execute([
                'title' => $title,
                'description' => $description,
                'level_id' => $levelId,
                'duration_weeks' => $durationWeeks,
                'image' => $imageFile,
                'id' => $id,
            ]);

            if ($imageFile !== null && !empty($record['image_url']) && !preg_match('#^https?://#i', $record['image_url'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['image_url']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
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

      <form method="post" enctype="multipart/form-data">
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
          <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB — leave empty to keep current)</label><br>
          <input type="file" id="file" name="file"
                 accept="image/jpeg,image/png,image/webp">
        </p>

        <button type="submit" class="button">Save changes</button>
        <a href="index.php">Cancel</a>
      </form>
    </section>
  </main>

</body>
</html>