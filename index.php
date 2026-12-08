<?php
require_once __DIR__ . '/data/services.php';
require_once __DIR__ . '/includes/project-card.php';

$servicesJsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'itemListElement' => array_map(function ($service, $i) {
        return [
            '@type' => 'Service',
            'position' => $i + 1,
            'name' => $service['title'],
            'description' => $service['line'],
            'provider' => ['@type' => 'Organization', 'name' => 'Create with Diwash'],
        ];
    }, all_services($goals), array_keys(all_services($goals))),
];

$portfolioJsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'itemListElement' => array_map(function ($project, $i) {
        return [
            '@type' => 'CreativeWork',
            'position' => $i + 1,
            'name' => $project['title'],
            'description' => $project['description'],
            'url' => $project['url'],
        ];
    }, $projects, array_keys($projects)),
];

$pageTitle = '';
$pageDescription = 'Websites, church software, marketing, translation, training and data work for churches and faith-based organizations. Pick a goal and ask about any service.';
$canonicalPath = '/';
$isHome = true;
$extraJsonLd = [$servicesJsonLd, $portfolioJsonLd];
require __DIR__ . '/includes/header.php';
?>

<section id="home" class="relative flex min-h-dvh items-center overflow-hidden bg-navy-950">
  <img src="<?= htmlspecialchars($images['hero']['src'], ENT_QUOTES) ?>" alt="<?= htmlspecialchars($images['hero']['alt'], ENT_QUOTES) ?>" class="absolute inset-0 h-full w-full object-cover object-center opacity-70">
  <div class="absolute inset-0 bg-gradient-to-b from-navy-950/80 via-navy-950/55 to-navy-950/95"></div>

  <div class="relative z-10 mx-auto w-full max-w-7xl px-6 pt-32 pb-16">
    <div class="max-w-3xl animate-fade-in">
      <p class="kicker !text-amber-400">Websites, CRM, and media for churches</p>
      <h1 class="mt-6 font-display text-5xl font-semibold leading-[1.05] tracking-tight text-white md:text-7xl">Where faith meets <em class="italic text-amber-400">technology</em></h1>
      <p class="mt-7 max-w-2xl text-lg leading-relaxed text-stone-200 md:text-xl">We build the site, the member system, and the weekly media so a church can run Sunday without juggling five vendors.</p>
      <div class="mt-10 flex flex-col gap-4 sm:flex-row">
        <a href="#contact" class="btn-primary px-8 py-4 text-base">
          Start a Project
          <?php icon('arrow-right', 'h-5 w-5'); ?>
        </a>
        <a href="#services" class="btn-outline-light px-8 py-4 text-base">See the work we take on</a>
      </div>
    </div>

    <dl class="mt-20 grid max-w-md grid-cols-2 gap-6 border-t border-white/15 pt-8 animate-slide-up">
      <div>
        <dt class="order-2 text-sm text-stone-300">Sites in production</dt>
        <dd class="font-display text-3xl font-semibold text-white md:text-4xl">11</dd>
      </div>
      <div>
        <dt class="order-2 text-sm text-stone-300">Countries</dt>
        <dd class="font-display text-3xl font-semibold text-white md:text-4xl">4</dd>
      </div>
    </dl>
  </div>
</section>

<section class="mx-auto max-w-7xl px-6 py-20 md:py-28">
  <div class="reveal">
    <ol class="grid gap-12 md:grid-cols-3 md:gap-16">
      <li>
        <p class="font-display text-sm text-amber-700 dark:text-amber-400">01</p>
        <h2 class="mt-3 font-display text-2xl font-semibold text-stone-900 dark:text-white">Marketing that names the service time</h2>
        <p class="mt-3 leading-relaxed text-stone-600 dark:text-stone-400">Ads, email, and clips that point to a real Sunday, not a vague brand campaign.</p>
      </li>
      <li>
        <p class="font-display text-sm text-amber-700 dark:text-amber-400">02</p>
        <h2 class="mt-3 font-display text-2xl font-semibold text-stone-900 dark:text-white">Sites and apps a visitor can actually use</h2>
        <p class="mt-3 leading-relaxed text-stone-600 dark:text-stone-400">Parking, kids check-in, giving, and last week&rsquo;s sermon without a scavenger hunt.</p>
      </li>
      <li>
        <p class="font-display text-sm text-amber-700 dark:text-amber-400">03</p>
        <h2 class="mt-3 font-display text-2xl font-semibold text-stone-900 dark:text-white">CRM so follow-up is not a spreadsheet</h2>
        <p class="mt-3 leading-relaxed text-stone-600 dark:text-stone-400">Members, donations, and a new guest typed in once, then handed to the right pastor.</p>
      </li>
    </ol>
  </div>
</section>

<section id="about" class="bg-white dark:bg-slate-900/40">
  <div class="mx-auto max-w-7xl px-6 py-20 md:py-28">
    <div class="grid items-center gap-14 lg:grid-cols-2 lg:gap-20">
      <div class="reveal">
        <div class="relative aspect-[4/3] overflow-hidden">
          <img src="<?= htmlspecialchars($images['cathedral']['src'], ENT_QUOTES) ?>" alt="<?= htmlspecialchars($images['cathedral']['alt'], ENT_QUOTES) ?>" class="h-full w-full object-cover" width="1200" height="900" loading="lazy">
        </div>
      </div>

      <div class="reveal" style="transition-delay:120ms">
        <h2 class="font-display text-4xl font-semibold tracking-tight text-stone-900 dark:text-white md:text-5xl">Built for churches, not generic small business</h2>
        <p class="mt-6 text-lg leading-relaxed text-stone-600 dark:text-stone-400">A ministry is not a storefront. You have a calendar of services, people who give, members who need a call, and a sermon that should still be findable on Tuesday.</p>
        <p class="mt-5 leading-relaxed text-stone-600 dark:text-stone-400">Diwash and a small team of designers, developers, and editors have shipped sites and systems for churches in the US, Nepal, Australia, and Canada.</p>
        <a href="#contact" class="btn-dark mt-10 px-7 py-3.5 text-sm">
          Tell us about Sunday
          <?php icon('arrow-right', 'h-4 w-4'); ?>
        </a>
      </div>
    </div>
  </div>
</section>

<section id="services" class="mx-auto max-w-7xl px-6 py-20 md:py-28">
  <div class="reveal">
    <h2 class="max-w-3xl font-display text-4xl font-semibold tracking-tight text-stone-900 dark:text-white md:text-5xl">Start with what you want to get done</h2>
    <p class="mt-5 max-w-2xl text-lg leading-relaxed text-stone-600 dark:text-stone-400">Pick a goal to see the services under it.</p>
  </div>
  <ul class="mt-16 border-y border-stone-200 dark:border-slate-800">
    <?php foreach ($goals as $goal): ?>
    <li class="border-b border-stone-200 last:border-b-0 dark:border-slate-800">
      <a href="/services/#<?= $goal['id'] ?>" class="group flex min-h-11 flex-col gap-1 py-5 sm:flex-row sm:items-baseline sm:justify-between sm:gap-10">
        <span class="font-display text-lg text-stone-900 transition-colors group-hover:text-amber-700 dark:text-white dark:group-hover:text-amber-400"><?= htmlspecialchars($goal['title'], ENT_QUOTES) ?></span>
        <span class="max-w-xl text-sm leading-relaxed text-stone-600 dark:text-stone-400 sm:text-right"><?= htmlspecialchars($goal['line'], ENT_QUOTES) ?></span>
      </a>
    </li>
    <?php endforeach; ?>
  </ul>
</section>

<section id="portfolio" class="bg-white dark:bg-slate-900/40">
  <div class="mx-auto max-w-7xl px-6 py-20 md:py-28">
    <div class="reveal flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <div>
        <h2 class="font-display text-4xl font-semibold tracking-tight text-stone-900 dark:text-white md:text-5xl">Recent work</h2>
        <p class="mt-5 max-w-2xl text-lg leading-relaxed text-stone-600 dark:text-stone-400">Church and mission sites first. Each card opens the live site.</p>
      </div>
      <a href="/portfolio/" class="btn-outline flex-none self-start px-6 py-3 text-sm md:self-auto">
        See all <?= count($projects) ?> projects
        <?php icon('arrow-right', 'h-4 w-4'); ?>
      </a>
    </div>

    <ul class="mt-14 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
      <?php foreach ($projects as $project): if ($project['group'] !== 'church') continue; ?>
      <li><?php project_card($project); ?></li>
      <?php endforeach; ?>
    </ul>

    <p class="mt-10 max-w-4xl text-sm leading-relaxed text-stone-600 dark:text-stone-400">
      <span class="font-semibold text-stone-900 dark:text-white">Also built for businesses:</span>
      <?php $biz = array_values(array_filter($projects, fn($p) => $p['group'] === 'business'));
      foreach ($biz as $i => $p): ?><?= $i ? ', ' : '' ?><a href="<?= htmlspecialchars($p['url'], ENT_QUOTES) ?>" target="_blank" rel="noopener noreferrer" class="underline decoration-stone-300 underline-offset-4 hover:text-amber-700 hover:decoration-amber-500 dark:decoration-slate-600 dark:hover:text-amber-400"><?= htmlspecialchars($p['title'], ENT_QUOTES) ?><span class="sr-only"> (opens in a new tab)</span></a><?php endforeach; ?>.
    </p>
  </div>
</section>

<section class="bg-navy-950">
  <div class="mx-auto max-w-7xl px-6 py-20 md:py-24">
    <div class="reveal max-w-3xl">
      <h2 class="font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">If giving, sermons, and new guests live in three tools, we should talk.</h2>
      <a href="#contact" class="btn-primary mt-8 px-8 py-4 text-base">
        Message the studio
        <?php icon('arrow-right', 'h-5 w-5'); ?>
      </a>
    </div>
  </div>
</section>

<section id="contact" class="mx-auto max-w-7xl px-6 py-20 md:py-28">
  <div class="grid gap-14 lg:grid-cols-[1fr_1.1fr] lg:gap-20">
    <div class="reveal">
      <h2 class="font-display text-4xl font-semibold tracking-tight text-stone-900 dark:text-white md:text-5xl">Write with a service time and what is broken</h2>
      <p class="mt-6 text-lg leading-relaxed text-stone-600 dark:text-stone-400">We reply in one or two business days with whether we can help, a rough timeline, and what it would cost.</p>
      <?php whatsapp_link('btn-outline mt-8 px-7 py-3.5 text-sm'); ?>
    </div>

    <div class="reveal" style="transition-delay:120ms">
      <?php require __DIR__ . '/includes/contact-form.php'; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
