// Home page search card: the lists narrow down as you choose, and the swap button exchanges From and To.
// Nothing is ever locked: if JavaScript or the network fails, the form still works.
(function () {
    var form = document.querySelector('.search-form');
    var from = document.getElementById('from');
    var to = document.getElementById('to');
    var agency = document.getElementById('agency');
    var swap = document.getElementById('swap');
    var errorBox = document.getElementById('search-error');
    if (!form || !from || !to || !agency) { return; }

    var destinationsUrl = form.getAttribute('data-destinations-url');
    var agenciesUrl = form.getAttribute('data-agencies-url');
    var pending = {}; // one running request per list: an old answer must never overwrite a newer one

    // The full lists printed by the server (used when there is no route to narrow by)
    function valuesOf(select) {
        return Array.prototype.slice.call(select.options, 1).map(function (option) { return option.value; });
    }
    var allDestinations = valuesOf(to);
    var allAgencies = valuesOf(agency);

    // Ask the server for a list (JSON), cancelling the previous request for the same list
    function getList(name, url) {
        if (pending[name]) { pending[name].abort(); }
        var controller = new AbortController();
        pending[name] = controller;

        return fetch(url, { signal: controller.signal, headers: { Accept: 'application/json' } })
            .then(function (response) {
                if (!response.ok) { throw new Error('HTTP ' + response.status); }
                return response.json();
            })
            .then(function (json) { return json.data; });
    }

    // Keep the placeholder (first option) and rebuild the rest; select "keep" if it is still there
    function fill(select, items, keep) {
        while (select.options.length > 1) { select.remove(1); }
        items.forEach(function (item) {
            var option = document.createElement('option');
            option.value = item;
            option.textContent = item; // textContent never inserts HTML
            select.appendChild(option);
        });
        select.value = items.indexOf(keep) !== -1 ? keep : '';
    }

    function showError(show) {
        if (errorBox) { errorBox.hidden = !show; }
    }

    function failed(error) {
        if (error.name !== 'AbortError') { showError(true); }
    }

    // "To" shows only the towns reachable from the chosen "From" (a chosen "To" is kept when still valid)
    function loadDestinations(keepTo) {
        var keep = keepTo !== undefined ? keepTo : to.value;
        if (from.value === '') {
            fill(to, allDestinations, keep);
            return Promise.resolve();
        }
        return getList('to', destinationsUrl + '&from=' + encodeURIComponent(from.value))
            .then(function (items) { fill(to, items, keep); showError(false); })
            .catch(failed);
    }

    // "Bus agency" shows only the agencies that run the chosen route
    function loadAgencies() {
        var keep = agency.value;
        if (from.value === '' || to.value === '') {
            fill(agency, allAgencies, keep);
            return Promise.resolve();
        }
        var url = agenciesUrl + '&from=' + encodeURIComponent(from.value) + '&to=' + encodeURIComponent(to.value);
        return getList('agency', url)
            .then(function (items) { fill(agency, items, keep); showError(false); })
            .catch(failed);
    }

    from.addEventListener('change', function () {
        loadDestinations().then(loadAgencies);
    });

    to.addEventListener('change', function () {
        loadAgencies();
    });

    // Swap button: exchange From and To (only when both are chosen), then refresh the lists
    if (swap) {
        swap.addEventListener('click', function () {
            var oldFrom = from.value;
            var oldTo = to.value;
            if (oldFrom === '' || oldTo === '') { return; }

            from.value = oldTo;
            if (from.value !== oldTo) { from.value = oldFrom; return; } // that town is not a starting point
            loadDestinations(oldFrom).then(loadAgencies);
        });
    }

    // On load, and again when the browser shows the page after the Back button: the browser puts the
    // earlier choices back into the form without telling us, so narrow the lists to match them.
    function sync() {
        loadDestinations().then(loadAgencies);
    }
    sync();
    window.addEventListener('pageshow', sync);
})();
