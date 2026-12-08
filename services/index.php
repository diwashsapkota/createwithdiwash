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
      <p class="mt-5 max-w-2xl text-lg leading-relaxed text-stone-600 dark:text-stone-400">Services are grouped by what you want to get done. Open any row to ask about it or chat on WhatsApp. Some rows link to prices.</p>
      <?php whatsapp_link('btn-outline mt-8 px-7 py-3.5 text-sm'); ?>
    </div>

    <nav aria-label="Goals" class="mt-14 hidden gap-8 border-b border-stone-200 dark:border-slate-800 md:flex">
      <?php foreach ($goals as $goal): ?>
      <a href="#<?= $goal['id'] ?>" data-tab="<?= $goal['id'] ?>" class="goal-tab -mb-px inline-flex min-h-11 items-center border-b-2 border-transparent px-1 text-sm font-medium text-stone-600 transition-colors hover:text-amber-700 dark:text-stone-400 dark:hover:text-amber-400"><?= htmlspecialchars($goal['title'], ENT_QUOTES) ?></a>
      <?php endforeach; ?>
    </nav>

    <div id="svc-search" hidden class="mt-8 max-w-md">
      <label for="svc-q" class="mb-2 block text-sm font-semibold text-stone-900 dark:text-stone-100">Search services</label>
      <input type="search" id="svc-q" autocomplete="off" class="field" placeholder="For example: translation, website, AI">
    </div>
    <p id="svc-status" role="status" class="mt-4 min-h-[1.5rem] text-sm text-stone-600 dark:text-stone-400"></p>

    <div>
      <?php foreach ($goals as $goal): ?>
      <section id="<?= $goal['id'] ?>" data-goal class="mt-12 scroll-mt-28">
        <h2 class="font-display text-2xl font-semibold tracking-tight text-stone-900 dark:text-white md:text-3xl"><?= htmlspecialchars($goal['title'], ENT_QUOTES) ?></h2>
        <div id="<?= $goal['id'] ?>-body" data-body>
          <p class="mt-3 max-w-2xl text-stone-600 dark:text-stone-400"><?= htmlspecialchars($goal['line'], ENT_QUOTES) ?></p>
          <ul class="mt-6 border-y border-stone-200 dark:border-slate-800">
            <?php foreach ($goal['services'] as $s):
              $related = array_values(array_filter(array_map(fn($t) => $projectByTitle[$t] ?? null, $s['projects'] ?? [])));
            ?>
            <li data-service data-text="<?= htmlspecialchars(strtolower($s['title'] . ' ' . $s['line']), ENT_QUOTES) ?>" class="border-b border-stone-200 last:border-b-0 dark:border-slate-800">
              <details class="svc">
                <summary class="flex min-h-11 cursor-pointer items-start gap-4 py-5">
                  <span class="flex flex-1 flex-col gap-1 sm:flex-row sm:items-baseline sm:justify-between sm:gap-10">
                    <span class="font-display text-lg text-stone-900 dark:text-white"><?= htmlspecialchars($s['title'], ENT_QUOTES) ?><?php if (!empty($s['pilot'])): ?> <span class="ml-2 inline-block rounded-full border border-amber-700 px-2 py-0.5 align-middle font-sans text-xs font-semibold text-amber-800 dark:border-amber-400 dark:text-amber-300">Pilot</span><?php endif; ?></span>
                    <span class="max-w-xl text-sm leading-relaxed text-stone-600 dark:text-stone-400 sm:text-right"><?= htmlspecialchars($s['line'], ENT_QUOTES) ?></span>
                  </span>
                  <?php icon('chevron-down', 'svc-chevron mt-1.5 h-5 w-5 flex-shrink-0 text-stone-500 dark:text-stone-400'); ?>
                </summary>
                <div class="pb-6 sm:pb-7">
                  <?php if ($related): ?>
                  <p class="text-sm text-stone-600 dark:text-stone-400">Related <?= count($related) > 1 ? 'projects' : 'project' ?>:
                    <?php foreach ($related as $i => $pr): ?><?= $i ? ', ' : '' ?><a href="<?= htmlspecialchars($pr['url'], ENT_QUOTES) ?>" target="_blank" rel="noopener noreferrer" class="font-semibold text-stone-900 underline underline-offset-4 hover:text-amber-700 dark:text-white dark:hover:text-amber-400"><?= htmlspecialchars($pr['title'], ENT_QUOTES) ?><span class="sr-only"> (opens in a new tab)</span></a><?php endforeach; ?>
                  </p>
                  <?php endif; ?>
                  <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                    <a href="/contact/?service=<?= $s['id'] ?>#contact-form" class="btn-dark px-6 py-3 text-sm">Ask about this</a>
                    <?php whatsapp_link('btn-outline px-6 py-3 text-sm', $s['title']); ?>
                    <?php if (!empty($s['page'])): ?>
                    <a href="/services/<?= $s['page'] ?>/" class="inline-flex min-h-11 items-center text-sm font-semibold text-stone-900 underline underline-offset-4 hover:text-amber-700 dark:text-white dark:hover:text-amber-400">See prices and details</a>
                    <?php endif; ?>
                  </div>
                </div>
              </details>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </section>
      <?php endforeach; ?>
    </div>

    <div class="mt-16">
      <a href="/contact/" class="btn-dark px-7 py-3.5 text-sm">
        Ask for a quote
        <?php icon('arrow-right', 'h-4 w-4'); ?>
      </a>
    </div>
  </section>
</div>

<script src="/assets/js/services.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
