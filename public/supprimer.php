<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/plants.php';
require_once __DIR__ . '/../src/flash.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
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
    if ($deleted) {
        setFlash('success', 'Plante supprimée.');
    } else {
        setFlash('error', 'Plante introuvable.');
    }
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        setFlash('error', 'Impossible de supprimer cette plante : elle a déjà été commandée.');
    } else {
        setFlash('error', 'Erreur lors de la suppression.');
    }
}

header('Location: index.php');
exit;