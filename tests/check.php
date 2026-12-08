<?php
// Run: php tests/check.php  (exits 1 on the first failed check)
require __DIR__ . '/../includes/whatsapp.php';
require __DIR__ . '/../data/services.php';
$detail = require __DIR__ . '/../data/services-detail.php';

function check(bool $ok, string $what): void
{
    if (!$ok) {
        fwrite(STDERR, "FAIL: $what\n");
        exit(1);
    }
    echo "ok   $what\n";
}

check(
    whatsapp_url() === 'https://wa.me/9779805677977?text=Hello%2C%20I%20would%20like%20to%20ask%20about%20your%20services.',
    'default WhatsApp link matches the agreed format'
);
check(
    str_contains(whatsapp_url('Translation: health, legal and theology'), 'Service%3A%20Translation%3A%20health%2C%20legal%20and%20theology'),
    'service name is URL-encoded into the WhatsApp message'
);

$all = all_services($goals);
$ids = array_column($all, 'id');
$goalIds = array_column($goals, 'id');
check(count($goals) === 5, 'five goals');
check(count($ids) === count(array_unique($ids)), 'service ids are unique');
check(!array_intersect($ids, $goalIds), 'no service id clashes with a goal id');
check(count(array_filter($all, fn($s) => !empty($s['pilot']))) === 3, 'exactly three Pilot services');

$projectTitles = array_column($projects, 'title');
$badPage = array_filter($all, fn($s) => !empty($s['page']) && !isset($detail[$s['page']]));
check(!$badPage, 'every price-page link points at a real price page');
$badProject = array_filter($all, fn($s) => array_diff($s['projects'] ?? [], $projectTitles));
check(!$badProject, 'every related project exists in the portfolio');
$linked = array_filter(array_column($all, 'page'));
check(count(array_diff(array_keys($detail), $linked)) === 0, 'every price page is linked from a service row');
