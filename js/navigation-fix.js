(function () {
  'use strict';
  document.addEventListener('click', function (event) {
    var link = event.target.closest('a[href="about.php"], a[href="contact.php"], a[href="./about.php"], a[href="./contact.php"]');
    if (!link) return;
    event.preventDefault();
    event.stopPropagation();
    window.location.assign(link.getAttribute('href'));
  }, true);
})();
