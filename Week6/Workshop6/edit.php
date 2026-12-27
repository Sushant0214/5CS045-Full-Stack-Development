<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require 'blade.php';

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

$title         = $record['title'];
$description   = $record['description'];
$levelId       = (string) $record['level_id'];
$durationWeeks = (string) $record['duration_weeks'];
$errors        = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title         = trim($_POST['title'] ?? '');
    $description   = trim($_POST['description'] ?? '');
    $levelIdInt    = filter_var($_POST['level_id'] ?? '', FILTER_VALIDATE_INT);
    $durationInt   = filter_var($_POST['duration_weeks'] ?? '', FILTER_VALIDATE_INT);
    $levelId       = (string) ($_POST['level_id'] ?? '');
    $durationWeeks = (string) ($_POST['duration_weeks'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }
    if ($description === '' || mb_strlen($description) > 500) {
        $errors[] = 'Description is required and must be 500 characters or fewer.';
    }
    if ($levelIdInt === false || $levelIdInt < 1 || !in_array($levelIdInt, $validLevelIds, true)) {
        $errors[] = 'Please select a valid difficulty level.';
    }
    if ($durationInt === false || $durationInt < 1 || $durationInt > 520) {
        $errors[] = 'Duration must be a whole number of weeks (at least 1).';
    }

    $maxSize = 2 * 1024 * 1024;
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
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
                'title'          => $title,
                'description'    => $description,
                'level_id'       => $levelIdInt,
                'duration_weeks' => $durationInt,
                'image'          => $imageFile,
                'id'             => $id,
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
}

echo $blade->run('edit', [
    'id'            => $id,
    'levels'        => $levels,
    'errors'        => $errors,
    'title'         => $title,
    'description'   => $description,
    'levelId'       => $levelId,
    'durationWeeks' => $durationWeeks,
]);