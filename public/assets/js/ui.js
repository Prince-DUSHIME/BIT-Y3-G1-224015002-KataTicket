// Small helpers for every page: close messages, ask before cancelling, print the ticket
(function () {
    document.addEventListener('click', function (event) {
        var close = event.target.closest('[data-dismiss]');
        if (close) {
            var box = close.closest('.alert');
            if (box) { box.remove(); }
            return;
        }
        if (event.target.closest('[data-print]')) { window.print(); }
    });

    // <form data-confirm="Cancel this booking?"> asks first
    document.addEventListener('submit', function (event) {
        var message = event.target.getAttribute('data-confirm');
        if (message && !window.confirm(message)) { event.preventDefault(); }
    });

    // Messages disappear by themselves after a while
    setTimeout(function () {
        document.querySelectorAll('.flash-wrap .alert').forEach(function (box) { box.remove(); });
    }, 10000);
})();
