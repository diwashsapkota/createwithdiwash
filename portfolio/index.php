<?php
require_once __DIR__ . '/../data/services.php';
require_once __DIR__ . '/../includes/project-card.php';
$pageTitle = 'Portfolio';
$pageDescription = 'Websites and digital work for churches, ministries, and businesses.';
$canonicalPath = '/portfolio/';
$churchProjects = array_filter($projects, fn($p) => $p['group'] === 'church');
$businessProjects = array_filter($projects, fn($p) => $p['group'] === 'business');
require __DIR__ . '/../includes/header.php';
?>

<div class="pt-24 md:pt-28">
  <section class="mx-auto max-w-7xl px-6 py-20 md:py-28">
    <div class="reveal">
      <h1 class="font-display text-4xl font-semibold tracking-tight text-stone-900 dark:text-white md:text-5xl">Portfolio</h1>
      <p class="mt-5 max-w-2xl text-lg leading-relaxed text-stone-600 dark:text-stone-400"><?= count($projects) ?> live sites: <?= count($churchProjects) ?> for churches and missions, <?= count($businessProjects) ?> for businesses. Each card opens the live site.</p>
    </div>

    <section aria-labelledby="churches" class="mt-14">
      <h2 id="churches" class="font-display text-2xl font-semibold tracking-tight text-stone-900 dark:text-white md:text-3xl">Churches and missions</h2>
      <ul class="mt-8 grid gap-6 md:grid-cols-2">
        <?php foreach ($churchProjects as $project): ?>
        <li><?php project_card($project); ?></li>
        <?php endforeach; ?>
      </ul>
    </section>

    <section aria-labelledby="businesses" class="mt-20">
      <h2 id="businesses" class="font-display text-2xl font-semibold tracking-tight text-stone-900 dark:text-white md:text-3xl">Businesses</h2>
      <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        <?php foreach ($businessProjects as $project): ?>
        <li><?php project_card($project); ?></li>
        <?php endforeach; ?>
      </ul>
    </section>
  </section>

  <section class="bg-navy-950">
    <div class="mx-auto max-w-7xl px-6 py-20 md:py-24">
      <div class="reveal max-w-3xl">
        <h2 class="font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">If your church is not on this list yet, that is the point of writing us.</h2>
        <a href="/contact/" class="btn-primary mt-8 px-8 py-4 text-base">
          Start a project
          <?php icon('arrow-right', 'h-5 w-5'); ?>
        </a>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
