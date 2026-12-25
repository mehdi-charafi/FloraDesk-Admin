<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/plants.php';

if ($_SERVER['REQUIST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$rawId = $_POST['id'] ?? '';
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if($id === false) {
    header('Location: index.php?error=invalid_id');
    exit;
}

$pdo = getDbConnection();

try {
    $deleted = deletePlant($pdo, $id);
    $status = $deleted ? 'deleted=1' : 'error=not_found';
    header("Location: index.php{$status}");
    exit;
} catch (PDOException $e) {
    $status = $e-> getCode() === '23000' ? 'error=in_use' : 'error=delete_failed';
    header("Location: index.php{$status}");
    exit;
}