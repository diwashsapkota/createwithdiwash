<?php
require_once __DIR__ . '/../data/services.php';
$pageTitle = 'About';
$pageDescription = 'Diwash Sapkota, based in Kathmandu, Nepal. Websites and church software for ministries, plus translation, training and data work.';
$canonicalPath = '/about/';
require __DIR__ . '/../includes/header.php';
?>

<div class="pt-24 md:pt-28">
  <section class="mx-auto max-w-7xl px-6 py-20 md:py-28">
    <div class="grid items-center gap-14 lg:grid-cols-2 lg:gap-20">
      <div class="reveal">
        <h1 class="font-display text-4xl font-semibold tracking-tight text-stone-900 dark:text-white md:text-5xl">Create with Diwash</h1>
        <p class="mt-6 text-lg leading-relaxed text-stone-600 dark:text-stone-400">We help churches and ministries with websites, marketing, church software, translation, training and data work.</p>
        <p class="mt-5 leading-relaxed text-stone-600 dark:text-stone-400">Ministries are not typical businesses. Events, giving, members, and the people you are trying to reach all have to live in the same week.</p>
        <p class="mt-5 leading-relaxed text-stone-600 dark:text-stone-400">The studio is Diwash plus designers, developers, and editors who have shipped work for churches in the US, Nepal, Australia, and Canada.</p>
      </div>

      <div class="reveal" style="transition-delay:120ms">
        <div class="relative aspect-[4/3] overflow-hidden">
          <img src="<?= htmlspecialchars($images['hero']['src'], ENT_QUOTES) ?>" alt="<?= htmlspecialchars($images['hero']['alt'], ENT_QUOTES) ?>" class="h-full w-full object-cover" width="1200" height="900" loading="eager">
        </div>
      </div>
    </div>
  </section>

  <section class="mx-auto max-w-7xl px-6 pb-20 md:pb-28">
    <div class="grid gap-10 lg:grid-cols-[1fr_1.4fr] lg:gap-20">
      <div class="reveal">
        <h2 class="font-display text-3xl font-semibold tracking-tight text-stone-900 dark:text-white md:text-4xl">Diwash Sapkota</h2>
        <p class="mt-4 leading-relaxed text-stone-600 dark:text-stone-400">Based in Kathmandu, Nepal.</p>
      </div>
      <dl class="reveal divide-y divide-stone-200 border-y border-stone-200 dark:divide-slate-800 dark:border-slate-800" style="transition-delay:80ms">
        <div class="grid gap-1 py-5 sm:grid-cols-[160px_1fr] sm:gap-8">
          <dt class="font-display text-lg font-semibold text-stone-900 dark:text-white">Studying</dt>
          <dd class="text-sm leading-relaxed text-stone-600 dark:text-stone-400">MSc CSIT at Tribhuvan University. The thesis is on Nepali speech-to-text.</dd>
        </div>
        <div class="grid gap-1 py-5 sm:grid-cols-[160px_1fr] sm:gap-8">
          <dt class="font-display text-lg font-semibold text-stone-900 dark:text-white">Degree</dt>
          <dd class="text-sm leading-relaxed text-stone-600 dark:text-stone-400">BSc CSIT from St. Xavier's College.</dd>
        </div>
        <div class="grid gap-1 py-5 sm:grid-cols-[160px_1fr] sm:gap-8">
          <dt class="font-display text-lg font-semibold text-stone-900 dark:text-white">Teaching</dt>
          <dd class="text-sm leading-relaxed text-stone-600 dark:text-stone-400">AI/ML instructor at Code for Change Pokhara.</dd>
        </div>
        <div class="grid gap-1 py-5 sm:grid-cols-[160px_1fr] sm:gap-8">
          <dt class="font-display text-lg font-semibold text-stone-900 dark:text-white">Before</dt>
          <dd class="text-sm leading-relaxed text-stone-600 dark:text-stone-400">Clinical data analyst and data science instructor.</dd>
        </div>
        <div class="grid gap-1 py-5 sm:grid-cols-[160px_1fr] sm:gap-8">
          <dt class="font-display text-lg font-semibold text-stone-900 dark:text-white">Translation</dt>
          <dd class="text-sm leading-relaxed text-stone-600 dark:text-stone-400">Has translated 5 or more books between English and Nepali.</dd>
        </div>
        <div class="grid gap-1 py-5 sm:grid-cols-[160px_1fr] sm:gap-8">
          <dt class="font-display text-lg font-semibold text-stone-900 dark:text-white">Research</dt>
          <dd class="text-sm leading-relaxed text-stone-600 dark:text-stone-400">Has published research on educational data mining.</dd>
        </div>
      </dl>
    </div>
  </section>

  <section class="bg-white dark:bg-slate-900/40">
    <div class="mx-auto max-w-7xl px-6 py-20 md:py-28">
      <div class="grid gap-16 md:grid-cols-2">
        <div class="reveal">
          <h2 class="font-display text-2xl font-semibold text-stone-900 dark:text-white">What we take on</h2>
          <p class="mt-4 leading-relaxed text-stone-600 dark:text-stone-400">Websites, apps, marketing, design and video. Church software, reports and automation. Books and translation. Classes and coaching. Speech data and AI work. See the Services page for the full list.</p>
        </div>
        <div class="reveal" style="transition-delay:80ms">
          <h2 class="font-display text-2xl font-semibold text-stone-900 dark:text-white">Who does the work</h2>
          <p class="mt-4 leading-relaxed text-stone-600 dark:text-stone-400">Graphic designers who have done faith-based print and social. Web designers who know a first-time visitor needs the service time in the first screen. Editors who cut sermons for YouTube and the lobby.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="mx-auto max-w-7xl px-6 py-20 md:py-28">
    <div class="reveal">
      <h2 class="max-w-2xl font-display text-4xl font-semibold tracking-tight text-stone-900 dark:text-white md:text-5xl">If you have a Sunday to run, write us</h2>
      <p class="mt-5 max-w-xl text-lg leading-relaxed text-stone-600 dark:text-stone-400">First conversation is free. Bring the church name, city, and what is currently a mess.</p>
      <a href="/contact/" class="btn-dark mt-9 px-7 py-3.5 text-sm">
        Get in Touch
        <?php icon('arrow-right', 'h-4 w-4'); ?>
      </a>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
