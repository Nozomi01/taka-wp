(function () {
  var toggle = document.getElementById("menu-toggle");
  var menu = document.getElementById("mobile-menu");
  var closeBtn = document.getElementById("menu-close");
  if (!toggle || !menu) return;

  function openMenu() {
    menu.classList.add("mobile-menu-open");
    toggle.setAttribute("aria-expanded", "true");
    menu.setAttribute("aria-hidden", "false");
  }

  function closeMenu() {
    menu.classList.remove("mobile-menu-open");
    toggle.setAttribute("aria-expanded", "false");
    menu.setAttribute("aria-hidden", "true");
  }

  toggle.addEventListener("click", function () {
    if (menu.classList.contains("mobile-menu-open")) closeMenu();
    else openMenu();
  });

  if (closeBtn) closeBtn.addEventListener("click", closeMenu);

  document.addEventListener("click", function (e) {
    if (!menu.classList.contains("mobile-menu-open")) return;
    if (!toggle.contains(e.target) && !menu.contains(e.target)) {
      closeMenu();
    }
  });
})();
