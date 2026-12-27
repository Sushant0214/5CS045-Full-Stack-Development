<?php
require 'auth_check.php';
require 'connect.php';
require 'blade.php';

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

echo $blade->run('delete', [
    'record' => $record,
    'error'  => $error,
]);
