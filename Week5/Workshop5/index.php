<?php
require 'session_config.php';
require 'connect.php';
require_once 'function.php';

$levelStmt = $pdo->prepare('SELECT level_id, level_name FROM difficulty_levels ORDER BY level_id ASC');
$levelStmt->execute();
$difficultyLevels = $levelStmt->fetchAll();

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 't.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $filterInt = filter_var($filter, FILTER_VALIDATE_INT);
    if ($filterInt !== false && $filterInt > 0) {
        $where[] = 't.level_id = :filter';
        $params['filter'] = $filterInt;
    } else {
        $filter = '';
    }
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM topics t INNER JOIN difficulty_levels d ON t.level_id = d.level_id';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT t.id, t.title, t.description, t.level_id, t.duration_weeks, t.image_url, d.level_name'
     . $fromSql . $whereSql
     . ' ORDER BY t.id DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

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
  <li><a href="#about">About</a></li>
        <li><a href="#contact">Contact</a></li>
  <?php if (isset($_SESSION['user_id'])): ?>
    <li><a href="add.php">Add Topic</a></li>
    <li><a href="logout.php">Logout</a></li>
  <?php else: ?>
    
    <li><a href="login.php">Login</a></li>
    <li><a href="register.php">Register</a></li>
  <?php endif; ?>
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

        <form method="get" action="index.php" class="search-form">
          <input type="search" name="q" placeholder="Search topics by title"
                 value="<?= htmlspecialchars($search) ?>">

          <select name="filter">
            <option value="">All Levels</option>
            <?php foreach ($difficultyLevels as $lvl): ?>
              <option value="<?= (int) $lvl['level_id'] ?>"
                <?= ($filter === (string) $lvl['level_id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($lvl['level_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>

          <button type="submit" class="button">Search</button>
          <a href="index.php">Reset</a>
        </form>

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

        <nav class="pagination" aria-label="Pagination">
          <?php
          for ($i = 1; $i <= $totalPages; $i++) {
              $linkParams = ['page' => $i];
              if ($search !== '') {
                  $linkParams['q'] = $search;
              }
              if ($filter !== '') {
                  $linkParams['filter'] = $filter;
              }
              $url = 'index.php?' . http_build_query($linkParams);
              $activeClass = ($i === $page) ? ' class="active-page"' : '';
              echo '<a href="' . htmlspecialchars($url) . '"' . $activeClass . '>' . $i . '</a> ';
          }
          ?>
        </nav>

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
    <p class="footer-mail"><a href="#">otter@example.com</a></p>
  </footer>

</body>
</html>