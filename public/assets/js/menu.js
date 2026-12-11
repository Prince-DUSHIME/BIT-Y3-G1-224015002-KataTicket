// Header menus: dropdowns (Explore, My tickets, language, theme) and the mobile menu button
(function () {
    var header = document.querySelector('.site-header');
    var toggles = document.querySelectorAll('[data-dropdown]');
    var navButton = document.getElementById('nav-toggle');

    function menuOf(button) {
        return document.getElementById(button.getAttribute('aria-controls'));
    }

    // Close every dropdown except the one given
    function closeAll(except) {
        toggles.forEach(function (button) {
            if (button === except) { return; }
            var menu = menuOf(button);
            if (menu) { menu.hidden = true; }
            button.setAttribute('aria-expanded', 'false');
        });
    }

    // Click on a dropdown button: open it (and close the others) or close it
    toggles.forEach(function (button) {
        button.addEventListener('click', function () {
            var menu = menuOf(button);
            if (!menu) { return; }
            var willOpen = menu.hidden;
            closeAll(button);
            menu.hidden = !willOpen;
            button.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        });
    });

    // Click outside a dropdown, or on an item inside one: close everything
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.dropdown') || event.target.closest('.menu a, .menu-item')) {
            closeAll(null);
        }
    });

    // Escape closes the dropdowns
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') { closeAll(null); }
    });

    // Hamburger button (small screens)
    if (navButton && header) {
        navButton.addEventListener('click', function () {
            var open = header.classList.toggle('nav-open');
            navButton.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }
})();