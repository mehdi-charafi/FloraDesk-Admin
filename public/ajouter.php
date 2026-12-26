<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/plants.php';
require_once __DIR__ . '/../src/flash.php';

$pdo = getDbConnection();
$categories = getAllCategories($pdo);

$errors = [];
$values = [
    'name'            => '',
    'category_id'     => '',
    'selling_price'   => '',
    'stock'           => '0',
    'alert_threshold' => '5',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['name']            = trim((string) ($_POST['name'] ?? ''));
    $values['category_id']     = trim((string) ($_POST['category_id'] ?? ''));
    $values['selling_price']   = trim((string) ($_POST['selling_price'] ?? ''));
    $values['stock']           = trim((string) ($_POST['stock'] ?? '0'));
    $values['alert_threshold'] = trim((string) ($_POST['alert_threshold'] ?? '5'));

    $categoryId = filter_var($values['category_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $price      = filter_var($values['selling_price'], FILTER_VALIDATE_FLOAT);
    $stock      = filter_var($values['stock'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    $threshold  = filter_var($values['alert_threshold'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

    if ($values['name'] === '' || mb_strlen($values['name']) > 150) {
        $errors[] = 'Le nom doit contenir entre 1 et 150 caractères.';
    }
    if ($categoryId === false) {
        $errors[] = 'Veuillez sélectionner une catégorie valide.';
    }
    if ($price === false || !is_finite($price) || $price <= 0) {
        $errors[] = 'Le prix de vente doit être supérieur à 0.';
    }
    if ($stock === false) {
        $errors[] = 'Le stock doit être un entier supérieur ou égal à 0.';
    }
    if ($threshold === false) {
        $errors[] = 'Le seuil d’alerte doit être un entier supérieur ou égal à 0.';
    }

    if ($errors === []) {
        try {
            createPlant($pdo, [
                'name'            => $values['name'],
                'category_id'     => $categoryId,
                'selling_price'   => round($price, 2),
                'stock'           => $stock,
                'alert_threshold' => $threshold,
            ]);
            setFlash('success', 'Plante ajoutée avec succès.');
            header('Location: index.php?created=1');
            exit;
        } catch (PDOException) {
            $errors[] = 'Impossible d’enregistrer la plante. Vérifiez la catégorie sélectionnée.';
        }
    }
}

$pageTitle = 'FloraDesk — Ajouter une plante';
$activePage = 'dashboard';

require_once __DIR__ . '/../includes/header.php';
?>

<section class="mx-auto max-w-2xl">
  <div class="mb-6 flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900">Ajouter une plante</h1>
      <p class="mt-1 text-sm text-slate-500">Nouvelle référence dans l’inventaire.</p>
    </div>
    <a href="index.php" class="text-sm font-medium text-slate-600 hover:text-slate-900">← Retour</a>
  </div>

  <?php if ($errors !== []): ?>
    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
      <ul class="list-disc space-y-1 pl-5">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" class="space-y-4 rounded-2xl border border-[#e8ebe4] bg-white p-6 shadow-sm">
    <div>
      <label for="name" class="block text-sm font-medium text-slate-700">Nom</label>
      <input id="name" name="name" type="text" required maxlength="150"
        value="<?= htmlspecialchars($values['name'], ENT_QUOTES, 'UTF-8') ?>"
        class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm" />
    </div>

    <div>
      <label for="category_id" class="block text-sm font-medium text-slate-700">Catégorie</label>
      <select id="category_id" name="category_id" required
        class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
        <option value="">Choisir une catégorie</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= (int) $cat['id'] ?>" <?= (string) $cat['id'] === $values['category_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars((string) $cat['name'], ENT_QUOTES, 'UTF-8') ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
      <div>
        <label for="selling_price" class="block text-sm font-medium text-slate-700">Prix (DH)</label>
        <input id="selling_price" name="selling_price" type="number" step="0.01" min="0.01" required
          value="<?= htmlspecialchars($values['selling_price'], ENT_QUOTES, 'UTF-8') ?>"
          class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm" />
      </div>
      <div>
        <label for="stock" class="block text-sm font-medium text-slate-700">Stock</label>
        <input id="stock" name="stock" type="number" min="0" required
          value="<?= htmlspecialchars($values['stock'], ENT_QUOTES, 'UTF-8') ?>"
          class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm" />
      </div>
      <div>
        <label for="alert_threshold" class="block text-sm font-medium text-slate-700">Seuil d’alerte</label>
        <input id="alert_threshold" name="alert_threshold" type="number" min="0" required
          value="<?= htmlspecialchars($values['alert_threshold'], ENT_QUOTES, 'UTF-8') ?>"
          class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm" />
      </div>
    </div>

    <div class="pt-2 flex justify-end gap-3">
      <a href="index.php" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700">Annuler</a>
      <button type="submit" class="rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
        Enregistrer
      </button>
    </div>
  </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>