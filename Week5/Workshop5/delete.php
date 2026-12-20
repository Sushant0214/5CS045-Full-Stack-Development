<?php
require 'auth_check.php';
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT t.id, t.title, t.image_url, d.level_name
     FROM topics t
     INNER JOIN difficulty_levels d ON t.level_id = d.level_id
     WHERE t.id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM topics WHERE id = :id');
        $del->execute(['id' => $id]);

        if (!empty($record['image_url']) && !preg_match('#^https?://#i', $record['image_url'])) {
            $path = __DIR__ . '/uploads/' . basename($record['image_url']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Topic — Otter Studies</title>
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
      <h2>Delete Topic</h2>

      <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <p>
        Are you sure you want to delete
        <strong><?= htmlspecialchars($record['title']) ?></strong>
        (<?= htmlspecialchars($record['level_name']) ?>)?
      </p>

      <form method="post">
        <button type="submit" class="button">Yes, delete</button>
        <a href="index.php">Cancel</a>
      </form>
    </section>
  </main>

</body>
</html>