<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/function.php';

$stmt = $pdo->prepare(
    'SELECT t.id, t.title, t.description, t.level_id, t.duration_weeks, t.image_url, d.level_name
     FROM topics t
     INNER JOIN difficulty_levels d ON t.level_id = d.level_id
     ORDER BY t.id DESC'
);
$stmt->execute();
$rows = $stmt->fetchAll();

// Normalize DB rows to match function.php keys ("level" and "length")
$topics = array_map(
    static fn(array $row): array => [
        'id' => (int) $row['id'],
        'title' => $row['title'],
        'description' => $row['description'],
        'level_id' => (int) $row['level_id'],
        'level' => $row['level_name'],
        'length' => (int) $row['duration_weeks'],
        'image_url' => $row['image_url'],
    ],
    $rows
);

$beginnerTopics = getCoursesByLevel($topics, 'Beginner');
$courseSummaries = getCourseSummaries($topics);
$totalWeeks = getTotalWeeks($topics);
$formattedTotalDuration = formatDuration($totalWeeks);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Otter Studies</title>
  <link rel="stylesheet" href="Workshop2.css">
</head>
<body>

  <header class="site-header">
    <nav>
      <a href="index.php" class="logo">Otter <span>Studies</span></a>
      <ul class="nav-links">
        <li><a href="index.php">Topics</a></li>
        <li><a href="add.php">Add Topic</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="content">
      <section class="hero">
        <video width="580" height="300" controls poster="thumbnail.jpg">
          <source src="robin.mp4" type="video/mp4">
        </video>
        <div class="hero-text">
          <h1>Otter Studies</h1>
          <p>A website designed to teach you some basics of your interests.</p>
          <a href="add.php" class="button">Add Topic</a>
        </div>
      </section>

      <section class="gallery-section" id="teaching">
        <h2>Topics</h2>

        <div class="gallery">
          <?php if (!$topics): ?>
            <p>No records found.</p>
          <?php else: ?>
            <?php foreach ($topics as $t): ?>
              <article class="card">
                <?php if (!empty($t['image_url'])): ?>
                  <?php
                    $isLocalUpload = !preg_match('#^https?://#i', $t['image_url']);
                    $imgSrc = $isLocalUpload
                      ? 'uploads/' . rawurlencode(basename($t['image_url']))
                      : $t['image_url'];
                  ?>
                  <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($t['title']) ?>">
                <?php endif; ?>
                <div class="card-body">
                  <p class="card-meta">
                    <span>#<?= (int) $t['id'] ?></span>
                    <?= htmlspecialchars($t['level']) ?> &middot; <?= htmlspecialchars(formatDuration((int) $t['length'])) ?>
                  </p>
                  <h3><?= htmlspecialchars($t['title']) ?></h3>
                  <p><?= htmlspecialchars($t['description']) ?></p>
                  <div class="card-link">
                    <a href="edit.php?id=<?= (int) $t['id'] ?>">Edit</a>
                    &nbsp;|&nbsp;
                    <a href="delete.php?id=<?= (int) $t['id'] ?>">Delete</a>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <br>
        <h3>Beginner Topics</h3>
        <div class="gallery">
          <?php if (!$beginnerTopics): ?>
            <p>No records found.</p>
          <?php else: ?>
            <?php foreach ($beginnerTopics as $bc): ?>
              <article class="card">
                <?php if (!empty($bc['image_url'])): ?>
                  <?php
                    $isLocalUpload = !preg_match('#^https?://#i', $bc['image_url']);
                    $imgSrc = $isLocalUpload
                      ? 'uploads/' . rawurlencode(basename($bc['image_url']))
                      : $bc['image_url'];
                  ?>
                  <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($bc['title']) ?>">
                <?php endif; ?>
                <div class="card-body">
                  <p class="card-meta">
                    <span><?= htmlspecialchars($bc['level']) ?></span>
                    <?= htmlspecialchars(formatDuration((int) $bc['length'])) ?>
                  </p>
                  <h3><?= htmlspecialchars($bc['title']) ?></h3>
                  <p><?= htmlspecialchars($bc['description']) ?></p>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </section>
    </div>

    <aside id="about">
      <h2>Project Idea</h2>

      <figure>
        <img src="https://i.pinimg.com/736x/65/ba/e7/65bae7592b4cb2ccfbd2eecdef9b54e9.jpg" alt="Otter Studies">
        <figcaption>Otter Studies</figcaption>
      </figure>

      <audio controls>
        <source src="If I Can Stop One Heart From Breaking Honkai Star Rail.mp3" type="audio/mpeg">
      </audio>

      <p>Summary of available topics and study duration.</p>

      <?php if ($courseSummaries): ?>
        <ul>
          <?php foreach ($courseSummaries as $cs): ?>
            <li><?= htmlspecialchars($cs) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p>No records found.</p>
      <?php endif; ?>

      <p>Total study time: <?= htmlspecialchars($formattedTotalDuration) ?></p>
    </aside>
  </main>

  <footer id="contact">
    <p>Herald College Kathmandu</p>
    <p class="footer-mail"><a href="#">sarayu@example.com</a></p>
    <small>Built for 5CS045 Full Stack Web Development, Week 4.</small>
  </footer>

</body>
</html>