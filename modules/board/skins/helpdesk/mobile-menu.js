(function () {
  'use strict';
  var menus = document.querySelectorAll('details.xt-mobile-menu');
  if (!menus.length || !window.matchMedia) return;
  var narrow = window.matchMedia('(max-width: 700px)');
  function resize() {
    for (var i = 0; i < menus.length; i++) menus[i].open = !narrow.matches;
  }
  resize();
  if (narrow.addEventListener) narrow.addEventListener('change', resize);
  else narrow.addListener(resize);
}());
