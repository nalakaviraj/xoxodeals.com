(function () {
  var header = document.querySelector('.xoxo-header');
  var toggle = document.querySelector('.xoxo-nav-toggle');

  if (!header || !toggle) {
    return;
  }

  toggle.addEventListener('click', function () {
    var isOpen = header.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  });
})();
