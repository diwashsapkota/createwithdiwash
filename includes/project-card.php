<?php
/** Portfolio card, used on the home page and the portfolio page. The whole card opens the live site. */
function project_card(array $p, string $tag = 'h3'): void
{
    $e = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES);
    $host = preg_replace('/^www\./', '', (string) parse_url($p['url'], PHP_URL_HOST));
    ?>
<a href="<?= $e($p['url']) ?>" target="_blank" rel="noopener noreferrer" class="group card card-hover flex h-full flex-col overflow-hidden">
  <div class="aspect-[16/10] overflow-hidden bg-stone-100 dark:bg-slate-800">
    <img src="<?= $e($p['image']['src']) ?>" alt="<?= $e($p['image']['alt']) ?>" class="h-full w-full object-cover" width="640" height="400" loading="lazy">
  </div>
  <div class="flex flex-1 flex-col p-6">
    <<?= $tag ?> class="font-display text-xl font-semibold text-stone-900 transition-colors group-hover:text-amber-700 dark:text-white dark:group-hover:text-amber-400"><?= $e($p['title']) ?></<?= $tag ?>>
    <p class="mt-2 text-sm leading-relaxed text-stone-600 dark:text-stone-400"><?= $e($p['description']) ?></p>
    <p class="mt-4 flex flex-wrap gap-1.5">
      <?php foreach ($p['tech'] as $t): ?><span class="rounded-full border border-stone-200 px-2.5 py-0.5 text-xs text-stone-600 dark:border-slate-700 dark:text-stone-400"><?= $e($t) ?></span><?php endforeach; ?>
    </p>
    <span class="mt-auto inline-flex items-center gap-1.5 pt-5 text-sm font-semibold text-stone-900 dark:text-white"><?= $e($host) ?><?php icon('arrow-up-right', 'h-4 w-4'); ?><span class="sr-only"> (opens in a new tab)</span></span>
  </div>
</a>
<?php
}
