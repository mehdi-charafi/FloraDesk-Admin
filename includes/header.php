<?php
$pageTitle = 'FloraDesk — Inventaire de la pépinière';
$activePage = 'dashboard';
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#f5f7f2" />
    <meta
      name="description"
      content="FloraDesk, le tableau de bord de gestion de votre pépinière."
    />
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </head>
  <body class="min-h-screen bg-[#f5f7f2] font-sans text-slate-800 antialiased">
    <div class="min-h-screen lg:flex">
      <aside class="hidden w-64 shrink-0 border-r border-[#e8ebe4] bg-white lg:flex lg:flex-col">
        <a href="index.php" class="flex items-center gap-3 px-7 py-7" aria-label="FloraDesk, accueil">
          <span class="grid size-10 place-items-center rounded-2xl bg-emerald-700 text-white">
            <svg viewBox="0 0 24 24" fill="none" class="size-6" aria-hidden="true">
              <path d="M19.5 4.5c-7.6.1-12 2.5-12 7.5 0 2.3 1.7 4 4 4 5 0 7.4-4.4 8-11.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" />
              <path d="M4.5 20c1.4-4.4 4.3-7.4 9-10" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
            </svg>
          </span>
          <span>
            <span class="block text-lg font-bold tracking-tight text-slate-900">FloraDesk</span>
            <span class="block text-xs text-slate-500">Gestion de pépinière</span>
          </span>
        </a>

        <nav class="mt-5 flex-1 px-4" aria-label="Navigation principale">
          <p class="px-3 pb-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">Espace de travail</p>
          <a
            href="index.php"
            <?= $activePage === 'dashboard' ? 'aria-current="page"' : '' ?>
            class="mb-1 flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition <?= $activePage === 'dashboard' ? 'bg-emerald-50 text-emerald-800' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' ?>"
          >
            <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7" /><rect x="13.5" y="3.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7" /><rect x="3.5" y="13.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7" /><rect x="13.5" y="13.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7" /></svg>
            Tableau de bord
          </a>
          <a
            href="index.php#inventory"
            <?= $activePage === 'plants' ? 'aria-current="page"' : '' ?>
            class="mb-1 flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition <?= $activePage === 'plants' ? 'bg-emerald-50 text-emerald-800' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' ?>"
          >
            <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><path d="m4 7 8-4 8 4v10l-8 4-8-4V7Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" /><path d="m4.5 7.5 7.5 4 7.5-4M12 12v8.5" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" /></svg>
            Inventaire
          </a>
          <a
            href="commandes.php"
            <?= $activePage === 'orders' ? 'aria-current="page"' : '' ?>
            class="mb-1 flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition <?= $activePage === 'orders' ? 'bg-emerald-50 text-emerald-800' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' ?>"
          >
            <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><path d="M7 3.5h10v17H7zM7 7h10M10 17h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
            Commandes
          </a>

          <div class="my-7 border-t border-slate-100"></div>
          <p class="px-3 pb-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">À surveiller</p>
          <a href="index.php#inventory" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-amber-50 hover:text-amber-800">
            <span class="size-2 rounded-full bg-amber-500"></span>
            Stock critique
          </a>
        </nav>

        <div class="m-4 rounded-2xl bg-[#f5f7f2] p-4">
          <div class="mb-2 flex items-center gap-2 text-sm font-semibold text-slate-800">
            <svg viewBox="0 0 24 24" fill="none" class="size-4 text-emerald-700" aria-hidden="true"><path d="M12 3v18m0-14c-3 0-5-1-6-3 0 4 2 6 6 6m0 5c3 0 5 1 6 3 0-4-2-6-6-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
            Une pépinière bien suivie
          </div>
          <p class="text-xs leading-5 text-slate-500">Des stocks à jour, des plantes en pleine santé.</p>
        </div>
      </aside>

      <main id="dashboard" class="min-w-0 flex-1">
        <header class="sticky top-0 z-10 border-b border-[#e8ebe4] bg-white/90 backdrop-blur">
          <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-4 px-4 py-4 sm:px-7 lg:px-10">
            <div class="flex items-center gap-3">
              <span class="grid size-9 place-items-center rounded-xl bg-emerald-700 text-white lg:hidden">
                <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><path d="M19.5 4.5c-7.6.1-12 2.5-12 7.5 0 2.3 1.7 4 4 4 5 0 7.4-4.4 8-11.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" /><path d="M4.5 20c1.4-4.4 4.3-7.4 9-10" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" /></svg>
              </span>
              <div>
                <p class="text-xs font-medium text-slate-500"><?= date('d/m/Y') ?></p>
                <p class="text-sm font-semibold text-slate-800">Pépinière FloraDesk</p>
              </div>
            </div>
            <div class="flex items-center gap-3">
              <span class="hidden items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-medium text-emerald-800 sm:flex">
                <span class="size-1.5 rounded-full bg-emerald-600"></span>
                Inventaire actif
              </span>
              <span class="grid size-9 place-items-center rounded-full bg-[#e6eee2] text-sm font-bold text-emerald-800" aria-label="Profil équipe pépinière">MC</span>
            </div>
          </div>
        </header>

        <div class="mx-auto max-w-[1440px] px-4 py-7 sm:px-7 sm:py-9 lg:px-10">