// Builds the WhatsApp message in the browser. Nothing is sent to the server.
(function () {
  var form = document.getElementById('contact-form');
  if (!form) return;
  var result = document.getElementById('contact-result');
  var link = document.getElementById('contact-wa');

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var f = form.elements;
    var service = f.service.value ? f.service.options[f.service.selectedIndex].text : '';
    var text = [
      'Hello, I would like to ask about your services.',
      'Name: ' + f.firstName.value.trim() + ' ' + f.lastName.value.trim(),
      'Email: ' + f.email.value.trim(),
      service ? 'Service: ' + service : '',
      'Message: ' + f.message.value.trim()
    ].filter(Boolean).join('\n');

    link.href = form.dataset.wa + encodeURIComponent(text);
    result.hidden = false;
    link.click(); // opens WhatsApp; the visible link stays as a fallback if a tab is blocked
  });
})();
