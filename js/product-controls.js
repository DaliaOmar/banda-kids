(function () {
  'use strict';
  function toggle(panelSelector, buttonSelector, otherPanelSelector, otherButtonSelector) {
    var panel = document.querySelector(panelSelector);
    var button = document.querySelector(buttonSelector);
    var otherPanel = document.querySelector(otherPanelSelector);
    var otherButton = document.querySelector(otherButtonSelector);
    if (!panel || !button) return;
    button.addEventListener('click', function (event) {
      event.preventDefault();
      event.stopPropagation();
      var open = !panel.classList.contains('is-open');
      panel.classList.toggle('is-open', open);
      button.classList.toggle('show-search', open);
      button.classList.toggle('show-filter', open);
      if (otherPanel) otherPanel.classList.remove('is-open');
      if (otherButton) {
        otherButton.classList.remove('show-search');
        otherButton.classList.remove('show-filter');
      }
    });
  }
  toggle('.panel-search', '.js-show-search', '.panel-filter', '.js-show-filter');
  toggle('.panel-filter', '.js-show-filter', '.panel-search', '.js-show-search');
})();
