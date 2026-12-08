<?php
/** Contact form. assets/js/enquiry.js builds a WhatsApp message in the browser; the server sends nothing. */
require_once __DIR__ . '/../data/services.php';
$selectedService = is_string($_GET['service'] ?? null) ? $_GET['service'] : '';
?>
<form id="contact-form" method="post" class="card relative p-8 md:p-10" data-wa="<?= htmlspecialchars(whatsapp_base(), ENT_QUOTES) ?>">
  <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    <div>
      <label for="firstName" class="mb-2 block text-sm font-semibold text-stone-900 dark:text-stone-100">First Name</label>
      <input type="text" id="firstName" name="firstName" required autocomplete="given-name" class="field" placeholder="First name">
    </div>
    <div>
      <label for="lastName" class="mb-2 block text-sm font-semibold text-stone-900 dark:text-stone-100">Last Name</label>
      <input type="text" id="lastName" name="lastName" required autocomplete="family-name" class="field" placeholder="Last name">
    </div>
  </div>

  <div class="mt-6">
    <label for="email" class="mb-2 block text-sm font-semibold text-stone-900 dark:text-stone-100">Email</label>
    <input type="email" id="email" name="email" required autocomplete="email" class="field" placeholder="your.email@example.com">
  </div>

  <div class="mt-6">
    <label for="service" class="mb-2 block text-sm font-semibold text-stone-900 dark:text-stone-100">Service <span class="font-normal text-stone-600 dark:text-stone-400">(optional)</span></label>
    <select id="service" name="service" class="field">
      <option value="">Not sure yet</option>
      <?php foreach ($goals as $goal): ?>
      <optgroup label="<?= htmlspecialchars($goal['title'], ENT_QUOTES) ?>">
        <?php foreach ($goal['services'] as $s): ?>
        <option value="<?= $s['id'] ?>"<?= $s['id'] === $selectedService ? ' selected' : '' ?>><?= htmlspecialchars($s['title'], ENT_QUOTES) ?></option>
        <?php endforeach; ?>
      </optgroup>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="mt-6">
    <label for="message" class="mb-2 block text-sm font-semibold text-stone-900 dark:text-stone-100">Message</label>
    <textarea id="message" name="message" required rows="6" maxlength="1500" class="field resize-none" placeholder="Church name, city, and what you need built."></textarea>
  </div>

  <button type="submit" class="btn-dark mt-8 w-full px-8 py-4 text-base">Continue in WhatsApp</button>
  <p class="mt-4 text-sm text-stone-600 dark:text-stone-400">Your message opens in WhatsApp. Press Send there to finish.</p>
  <noscript><p class="mt-4 text-sm text-stone-600 dark:text-stone-400">This form needs JavaScript. Use the Chat on WhatsApp button instead.</p></noscript>

  <div id="contact-result" role="status" hidden class="mt-6 rounded-xl border border-stone-300 bg-stone-50 p-4 text-sm text-stone-800 dark:border-slate-700 dark:bg-slate-800/60 dark:text-stone-200">
    <p>WhatsApp should open with your message ready. Press Send there to finish. Nothing is sent until you do.</p>
    <p class="mt-2"><a id="contact-wa" href="#" target="_blank" rel="noopener noreferrer" class="font-semibold underline underline-offset-4">Open WhatsApp</a></p>
  </div>
</form>
<script src="/assets/js/enquiry.js" defer></script>
