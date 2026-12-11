// Theme: Light, Dark or System (follows the device).
// Opening and closing the menu is done by menu.js.
(function () {
    var root = document.documentElement;
    var menu = document.getElementById('theme-list');
    if (!menu) { return; }

    var media = window.matchMedia('(prefers-color-scheme: dark)');
    var choices = menu.querySelectorAll('[data-theme-choice]');

    // Apply a preference: light, dark or system
    function apply(pref) {
        var dark = pref === 'dark' || (pref === 'system' && media.matches);
        root.setAttribute('data-pref', pref);
        root.setAttribute('data-theme', dark ? 'dark' : 'light');
        choices.forEach(function (choice) {
            var selected = choice.getAttribute('data-theme-choice') === pref;
            choice.setAttribute('aria-checked', selected ? 'true' : 'false');
        });
    }

    // Choose an option
    choices.forEach(function (choice) {
        choice.addEventListener('click', function () {
            var pref = choice.getAttribute('data-theme-choice');
            try { localStorage.setItem('theme', pref); } catch (e) { /* storage blocked */ }
            apply(pref);
        });
    });

    // When on "System", follow live changes of the device setting
    media.addEventListener('change', function () {
        if (root.getAttribute('data-pref') === 'system') { apply('system'); }
    });

    apply(root.getAttribute('data-pref') || 'system');
})();