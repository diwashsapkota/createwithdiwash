<?php
require_once __DIR__ . '/../data/services.php';
$pageTitle = 'Services';
$pageDescription = 'Websites, church software, marketing, translation, training and data work. Pick a goal, search, and ask about any service.';
$canonicalPath = '/services/';
$projectByTitle = array_column($projects, null, 'title');
require __DIR__ . '/../includes/header.php';
?>

<div class="pt-24 md:pt-28">
  <section class="mx-auto max-w-7xl px-6 py-20 md:py-28">
    <div class="reveal">
      <h1 class="max-w-3xl font-display text-4xl font-semibold tracking-tight text-stone-900 dark:text-white md:text-5xl">Services</h1>
      <p class="mt-5 max-w-2xl text-lg leading-relaxed text-stone-600 dark:text-stone-400"><?= count(all_services($goals)) ?> services in <?= count($goals) ?> groups, sorted by what you want to get done. Ask about any of them here or on WhatsApp. Some have a page with prices.</p>
      <div class="mt-8 flex flex-wrap gap-3">
        <a href="/contact/" class="btn-dark px-7 py-3.5 text-sm">
          Ask for a quote
          <?php icon('arrow-right', 'h-4 w-4'); ?>
        </a>
        <?php whatsapp_link('btn-outline px-7 py-3.5 text-sm'); ?>
      </div>
    </div>

    <div class="mt-14 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
      <nav aria-label="Goals" class="hidden flex-wrap gap-2 md:flex">
        <?php foreach ($goals as $goal): ?>
        <a href="#<?= $goal['id'] ?>" data-tab="<?= $goal['id'] ?>" class="goal-tab inline-flex min-h-11 items-center gap-2 rounded-full border border-stone-300 px-4 text-sm font-medium text-stone-700 transition-colors hover:border-stone-500 dark:border-slate-700 dark:text-stone-300 dark:hover:border-slate-500"><?= htmlspecialchars($goal['title'], ENT_QUOTES) ?> <span class="tabular-nums text-stone-500 dark:text-stone-400"><?= count($goal['services']) ?></span></a>
        <?php endforeach; ?>
      </nav>
      <div id="svc-search" hidden class="relative w-full lg:w-72 lg:flex-none">
        <label for="svc-q" class="sr-only">Search services</label>
        <?php icon('search', 'pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-500 dark:text-stone-400'); ?>
        <input type="search" id="svc-q" autocomplete="off" class="field rounded-full py-2.5 pl-11" placeholder="Search services">
      </div>
    </div>
    <p id="svc-status" role="status" class="mt-4 min-h-[1.5rem] text-sm text-stone-600 dark:text-stone-400"></p>

    <div>
      <?php foreach ($goals as $goal): ?>
      <section id="<?= $goal['id'] ?>" data-goal class="mt-6 scroll-mt-28 border-b border-stone-200 pb-6 dark:border-slate-800 md:mt-8 md:border-0 md:pb-0">
        <h2 class="font-display text-2xl font-semibold tracking-tight text-stone-900 dark:text-white md:text-3xl"><?= htmlspecialchars($goal['title'], ENT_QUOTES) ?></h2>
        <div id="<?= $goal['id'] ?>-body" data-body>
          <p class="mt-2 max-w-2xl text-stone-600 dark:text-stone-400"><?= htmlspecialchars($goal['line'], ENT_QUOTES) ?></p>
          <ul class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($goal['services'] as $s):
              $related = array_values(array_filter(array_map(fn($t) => $projectByTitle[$t] ?? null, $s['projects'] ?? [])));
            ?>
            <li data-service data-text="<?= htmlspecialchars(strtolower($s['title'] . ' ' . $s['line']), ENT_QUOTES) ?>" class="card flex flex-col p-6">
              <?php if (!empty($s['pilot'])): ?>
              <span class="mb-3 self-start rounded-full border border-amber-700 px-2 py-0.5 text-xs font-semibold text-amber-800 dark:border-amber-400 dark:text-amber-300">Pilot</span>
              <?php endif; ?>
              <h3 class="font-display text-lg font-semibold leading-snug text-stone-900 dark:text-white"><?= htmlspecialchars($s['title'], ENT_QUOTES) ?></h3>
              <p class="mt-2 text-sm leading-relaxed text-stone-600 dark:text-stone-400"><?= htmlspecialchars($s['line'], ENT_QUOTES) ?></p>
              <?php if ($related): ?>
              <p class="mt-3 text-sm text-stone-600 dark:text-stone-400">Used for
                <?php foreach ($related as $i => $pr): ?><?= $i ? ($i === count($related) - 1 ? ' and ' : ', ') : '' ?><a href="<?= htmlspecialchars($pr['url'], ENT_QUOTES) ?>" target="_blank" rel="noopener noreferrer" class="text-stone-900 underline decoration-stone-300 underline-offset-4 hover:text-amber-700 hover:decoration-amber-500 dark:text-white dark:decoration-slate-600 dark:hover:text-amber-400"><?= htmlspecialchars($pr['title'], ENT_QUOTES) ?><span class="sr-only"> (opens in a new tab)</span></a><?php endforeach; ?>.
              </p>
              <?php endif; ?>
              <?php if (!empty($s['page'])): ?>
              <a href="/services/<?= $s['page'] ?>/" class="mt-3 self-start text-sm font-semibold text-stone-900 underline underline-offset-4 hover:text-amber-700 dark:text-white dark:hover:text-amber-400">See prices and details</a>
              <?php endif; ?>
              <div class="mt-auto pt-5">
                <div class="flex flex-wrap items-center gap-x-5 border-t border-stone-200 pt-2 dark:border-slate-800">
                  <a href="/contact/?service=<?= $s['id'] ?>#contact-form" class="inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold text-stone-900 hover:text-amber-700 dark:text-white dark:hover:text-amber-400">Ask about this<?php icon('arrow-right', 'h-4 w-4'); ?></a>
                  <?php whatsapp_link('inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold text-stone-600 hover:text-amber-700 dark:text-stone-400 dark:hover:text-amber-400', $s['title']); ?>
                </div>
              </div>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </section>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="bg-navy-950">
    <div class="mx-auto max-w-7xl px-6 py-20 md:py-24">
      <div class="reveal max-w-3xl">
        <h2 class="font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">Not sure which service you need? Tell us what you want to get done and we will point you to the right one.</h2>
        <a href="/contact/" class="btn-primary mt-8 px-8 py-4 text-base">
          Ask for a quote
          <?php icon('arrow-right', 'h-5 w-5'); ?>
        </a>
      </div>
    </div>
  </section>
</div>

<script src="/assets/js/services.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
