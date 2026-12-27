<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/plants.php';
require_once __DIR__ . '/../src/flash.php';

$pdo = getDbConnection();
$categories = getAllCategories($pdo);

$categoryId = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT, [
  'options' => ['min_range' => 1],
]);
$selectedCategoryId = $categoryId ?: null;

$searchQuery = trim((string) ($_GET['q'] ?? ''));

$plants = getAllPlants($pdo, $selectedCategoryId, $searchQuery);

$totalRefs = count($plants);
$totalUnits = 0;
$totalValue = 0.0;

foreach ($plants as $plantRow) {
  $qty = (int) ($plantRow['stock'] ?? $plantRow['quantity'] ?? 0);
  $unitPrice = (float) ($plantRow['price'] ?? $plantRow['prix'] ?? 0);
  $totalUnits += $qty;
  $totalValue += $qty * $unitPrice;
}

$pageTitle = 'FloraDesk — Tableau de bord';
$activePage = 'dashboard';
$flash = consumeFlash();
require_once __DIR__ . '/../includes/header.php';
?>

<?php if ($flash !== null): ?>
  <?php
  $isError = ($flash['type'] ?? '') === 'error';
  $classes = $isError
  ? 'border-red-200 bg-red-50 text-red-800' 
  : 'border-emerald-200 bg-emerald-50 text-emerald-800';
  ?>
<div role="status" class="mb-6 rounded-xl border px-4 py-3 text-sm font-medium <?= $classes ?>">
  <?= htmlspecialchars((string) ($flash['message'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
</div>
  <?php endif; ?>

<section aria-labelledby="page-title" class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
  <div>
    <p class="mb-2 text-sm font-medium text-emerald-700">Votre pépinière en un coup d’œil</p>
    <h1 id="page-title" class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Tableau de bord</h1>
    <p class="mt-2 text-sm text-slate-500">Suivez vos plantes et gardez votre inventaire à jour.</p>
  </div>
  <a href="ajouter.php" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
    <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true"><path d="M12 5v14m-7-7h14" stroke="currentColor" stroke-width="2" stroke-linecap="round" /></svg>
    Ajouter une plante
  </a>
</section>

<section aria-label="Indicateurs de l'inventaire" class="mb-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
  <article class="rounded-2xl border border-[#e8ebe4] bg-white p-5 shadow-sm">
    <div class="flex items-start justify-between">
      <div>
        <p class="text-sm font-medium text-slate-500">Références en stock</p>
        <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900"><?= $totalRefs ?></p>
      </div>
      <span class="grid size-11 place-items-center rounded-xl bg-emerald-50 text-emerald-700">
        <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><path d="M19.5 4.5c-7.6.1-12 2.5-12 7.5 0 2.3 1.7 4 4 4 5 0 7.4-4.4 8-11.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" /><path d="M4.5 20c1.4-4.4 4.3-7.4 9-10" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" /></svg>
      </span>
    </div>
    <p class="mt-3 text-xs text-slate-400">Variétés actuellement suivies</p>
  </article>
  <article class="rounded-2xl border border-[#e8ebe4] bg-white p-5 shadow-sm">
    <div class="flex items-start justify-between">
      <div>
        <p class="text-sm font-medium text-slate-500">Unités disponibles</p>
        <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900"><?= $totalUnits ?></p>
      </div>
      <span class="grid size-11 place-items-center rounded-xl bg-sky-50 text-sky-700">
        <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><path d="M7 3.5h10v17H7zM7 7h10M10 17h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
      </span>
    </div>
    <p class="mt-3 text-xs text-slate-400">Toutes catégories confondues</p>
  </article>
  <article class="rounded-2xl border border-[#e8ebe4] bg-white p-5 shadow-sm sm:col-span-2 xl:col-span-1">
    <div class="flex items-start justify-between">
      <div>
        <p class="text-sm font-medium text-slate-500">Valeur de l'inventaire</p>
        <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900"><?= number_format($totalValue, 2, ',', ' ') ?> <span class="text-base font-semibold text-slate-500">DH</span></p>
      </div>
      <span class="grid size-11 place-items-center rounded-xl bg-violet-50 text-violet-700">
        <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><path d="M12 3v18m4-14.5c-.7-1-2-1.5-4-1.5-2.2 0-3.5 1.1-3.5 2.7 0 4.5 7.5 1.8 7.5 6.3 0 1.8-1.6 3-4 3-1.8 0-3.4-.7-4.2-1.9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" /></svg>
      </span>
    </div>
    <p class="mt-3 text-xs text-slate-400">Calculée à partir du prix unitaire</p>
  </article>
</section>

<section id="inventory" aria-labelledby="inventory-heading">
  <div class="mb-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
      <div class="flex items-center gap-3">
        <h2 id="inventory-heading" class="text-xl font-bold tracking-tight text-slate-900">Votre inventaire</h2>
        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600"><?= $totalRefs ?> plantes</span>
      </div>
      <p class="mt-1 text-sm text-slate-500">Retrouvez et gérez toutes vos variétés.</p>
    </div>
  </div>

  <form method="get" action="index.php" class="mb-6 flex flex-wrap gap-3">
  <select name="category_id" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm">
    <option value="">Toutes les catégories</option>
    <?php foreach ($categories as $cat): ?>
      <?php $catId = (int) $cat['id']; ?>
      <option value="<?= $catId ?>" <?= $selectedCategoryId === $catId ? 'selected' : '' ?>>
        <?= htmlspecialchars((string) $cat['name'], ENT_QUOTES, 'UTF-8') ?>
      </option>
    <?php endforeach; ?>
  </select>

  <input
    type="search"
    name="q"
    value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>"
    placeholder="Rechercher une plante..."
    class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm"
  />

  <button type="submit" class="rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white">
    Filtrer
  </button>

  <?php if ($selectedCategoryId !== null || $searchQuery !== ''): ?>
    <a href="index.php" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700">
      Réinitialiser
    </a>
  <?php endif; ?>
</form>

  <?php if (empty($plants)): ?>
    <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
      <h3 class="text-base font-semibold text-slate-900">Aucune plante à afficher</h3>
      <p class="mt-1 text-sm text-slate-500">Ajoutez une plante ou modifiez vos filtres.</p>
    </div>
  <?php else: ?>
    <div id="plants-grid" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
      <?php foreach ($plants as $p): ?>
        <?php
          $id = (int) ($p['id'] ?? 0);
          $name = (string) ($p['name'] ?? $p['nom'] ?? '');
          $categoryName = (string) ($p['category_name'] ?? $p['category'] ?? $p['categorie_nom'] ?? 'Uncategorized');
          $stock = (int) ($p['stock'] ?? $p['quantity'] ?? 0);
          $threshold = (int) ($p['threshold'] ?? $p['seuil'] ?? 0);
          $price = (float) ($p['price'] ?? $p['prix'] ?? 0);
          $isCritical = $stock <= $threshold;
          $fallback = $name !== '' ? $name : 'FL';
          // Safe initials whether or not ext-mbstring is installed
          $initials = function_exists('mb_strtoupper')
            ? mb_strtoupper(mb_substr($fallback, 0, 2, 'UTF-8'), 'UTF-8')
            : strtoupper(substr($fallback, 0, 2));
        ?>
        <article data-plant-card class="overflow-hidden rounded-2xl border <?= $isCritical ? 'border-amber-300' : 'border-[#e8ebe4]' ?> bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
          <div class="relative flex h-36 items-center justify-between bg-[#edf2e9] px-4">
            <span class="<?= $isCritical ? '' : 'hidden' ?> rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">
              Stock critique
            </span>
            <span class="grid size-12 place-items-center rounded-2xl bg-white/80 text-sm font-bold text-emerald-800">
              <?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?>
            </span>
            <span class="rounded-full bg-white/95 px-2.5 py-1 text-xs font-medium text-slate-700">
              <?= htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8') ?>
            </span>
          </div>

          <div class="p-4">
            <div class="flex items-start justify-between gap-3">
              <div class="min-w-0">
                <h3 class="truncate font-semibold text-slate-900">
                  <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>
                </h3>
              </div>

              <div class="flex shrink-0 gap-1">
                <a
                  href="modifier.php?id=<?= $id ?>"
                  class="rounded-lg px-2.5 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-800"
                >
                  Modifier
                </a>
                <form
                  method="post"
                  action="supprimer.php"
                  onsubmit="return confirm('Supprimer cette plante ?');"
                >
                  <input type="hidden" name="id" value="<?= $id ?>" />
                  <button
                    type="submit"
                    class="rounded-lg px-2.5 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-red-50 hover:text-red-700"
                  >
                    Supprimer
                  </button>
                </form>
              </div>
            </div>

            <div class="mt-4 flex items-end justify-between border-t border-slate-100 pt-3">
              <div>
                <p class="text-[11px] font-medium uppercase tracking-wide text-slate-400">En stock</p>
                <p class="mt-1 text-sm font-semibold text-slate-800"><?= $stock ?> unités</p>
              </div>
              <p class="text-sm font-bold text-emerald-800">
                <?= number_format($price, 2, ',', ' ') ?> DH
              </p>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';