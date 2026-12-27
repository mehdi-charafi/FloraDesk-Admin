<?php
declare(strict_types=1);

function getAllPlants(PDO $pdo, ?int $categoryId = null, string $search = ''): array
{
    $sql = '
        SELECT
            p.id,
            p.name,
            p.selling_price AS price,
            p.stock,
            p.alert_threshold AS threshold,
            c.name AS category_name
        FROM plant p
        INNER JOIN category c ON c.id = p.category_id
    ';

    $conditions = [];
    $params = [];

    if ($categoryId !== null) {
        $conditions[] = 'p.category_id = :category_id';
        $params['category_id'] = $categoryId;
    }

    $trimmedSearch = trim($search);
    if ($trimmedSearch !== '') {
       $conditions[] = 'p.name LIKE :search';
       $params['search'] = '%' . $trimmedSearch . '%';
    }

    if ($conditions !== []) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }
    $sql .= ' ORDER BY p.name ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

function getAllCategories(PDO $pdo): array
{
    return $pdo
        ->query('SELECT id, name FROM category ORDER BY name ASC')
        ->fetchAll();
}

function getPlantById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare(
        'SELECT id, name, selling_price, stock, alert_threshold, category_id
         FROM plant
         WHERE id = :id'
    );
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();

    return $row === false ? null : $row;
}

function createPlant(PDO $pdo, array $data): int
{
    $stmt = $pdo->prepare(
        'INSERT INTO plant (name, selling_price, stock, alert_threshold, category_id)
         VALUES (:name, :selling_price, :stock, :alert_threshold, :category_id)'
    );
    $stmt->execute([
        'name'            => $data['name'],
        'selling_price'   => $data['selling_price'],
        'stock'           => $data['stock'],
        'alert_threshold' => $data['alert_threshold'],
        'category_id'     => $data['category_id'],
    ]);

    return (int) $pdo->lastInsertId();
}

function updatePlant(PDO $pdo, int $id, array $data): bool
{
    $stmt = $pdo->prepare(
        'UPDATE plant
         SET name = :name,
             selling_price = :selling_price,
             stock = :stock,
             alert_threshold = :alert_threshold,
             category_id = :category_id
         WHERE id = :id'
    );

    return $stmt->execute([
        'id'              => $id,
        'name'            => $data['name'],
        'selling_price'   => $data['selling_price'],
        'stock'           => $data['stock'],
        'alert_threshold' => $data['alert_threshold'],
        'category_id'     => $data['category_id'],
    ]);
}

function deletePlant(PDO $pdo, int $id): bool
{
    $pdo->beginTransaction();

    try {
        $deleteLinks = $pdo->prepare('DELETE FROM supplier_plant WHERE plant_id = :id');
        $deleteLinks->execute(['id' => $id]);

        $deletePlantStmt = $pdo->prepare('DELETE FROM plant WHERE id = :id');
        $deletePlantStmt->execute(['id' => $id]);

        $deleted = $deletePlantStmt->rowCount() > 0;
        $pdo->commit();

        return $deleted;
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}