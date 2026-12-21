/**
 * Menubar contact search: Enter does nothing when the box is empty or holds
 * only spaces. CiviCRM itself only stops a fully empty box, so " " + Enter
 * opened Advanced Search with every contact. Typed searches work as before.
 *
 * Listens in the capture phase so it runs before CiviCRM's own submit handler.
 */
(function () {
  'use strict';

  document.addEventListener('submit', function (event) {
    var form = event.target;
    if (!form || !form.closest || !form.closest('#crm-qsearch')) {
      return;
    }
    var input = form.querySelector('#crm-qsearch-input');
    if (input && input.value.trim() === '') {
      event.preventDefault();
      event.stopImmediatePropagation();
    }
  }, true);
})();
