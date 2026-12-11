// Seat page: show the chosen seat number in the summary
(function () {
    var output = document.getElementById('selected-seat');
    var seats = document.querySelectorAll('.seat-input');
    if (!output || !seats.length) { return; }

    function update() {
        var chosen = document.querySelector('.seat-input:checked');
        output.textContent = chosen ? chosen.value : output.getAttribute('data-empty');
    }

    seats.forEach(function (seat) { seat.addEventListener('change', update); });
    update(); // the browser may have restored a choice (Back button)
})();
