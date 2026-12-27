<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/function.php';
require 'blade.php';

$levelStmt = $pdo->prepare('SELECT level_id, level_name FROM difficulty_levels ORDER BY level_id ASC');
$levelStmt->execute();
$difficultyLevels = $levelStmt->fetchAll();

$search  = trim($_GET['q'] ?? '');
$filter  = trim($_GET['filter'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where  = [];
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
$fromSql  = ' FROM topics t INNER JOIN difficulty_levels d ON t.level_id = d.level_id';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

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
        'id'          => (int) $row['id'],
        'title'       => $row['title'],
        'description' => $row['description'],
        'level_id'    => (int) $row['level_id'],
        'level'       => $row['level_name'],
        'length'      => (int) $row['duration_weeks'],
        'image_url'   => $row['image_url'],
    ],
    $rows
);

$beginnerTopics         = getCoursesByLevel($topics, 'Beginner');
$courseSummaries        = getCourseSummaries($topics);
$totalWeeks             = getTotalWeeks($topics);
$formattedTotalDuration = formatDuration($totalWeeks);

echo $blade->run('index', [
    'difficultyLevels'       => $difficultyLevels,
    'search'                 => $search,
    'filter'                 => $filter,
    'page'                   => $page,
    'totalPages'             => $totalPages,
    'topics'                 => $topics,
    'beginnerTopics'         => $beginnerTopics,
    'courseSummaries'        => $courseSummaries,
    'formattedTotalDuration' => $formattedTotalDuration,
]);