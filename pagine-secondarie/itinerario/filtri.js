"use strict";

var form = document.getElementById("form-filtri");
var schede = document.querySelectorAll(".trip-card");

// la fascia ha la forma "minimo-massimo"; vuota significa nessun limite
function nellaFascia(valore, fascia) {
    if (fascia === "") {
        return true;
    }
    var limiti = fascia.split("-").map(Number);
    return Number(valore) >= limiti[0] && Number(valore) <= limiti[1];
}

function filtra() {
    var budget = form.elements.budget.value;
    var durata = form.elements.durata.value;
    var tipo = form.elements.tipo.value;
    var continente = form.elements.continente.value;
    var paese = form.elements.paese.value;
    var soloVerificati = form.elements.verificati.checked;
    var trovati = 0;

    schede.forEach(function (s) {
        var visibile =
            nellaFascia(s.dataset.prezzo, budget) &&
            nellaFascia(s.dataset.durata, durata) &&
            (tipo === "" || s.dataset.tipo.split(" ").includes(tipo)) &&
            (continente === "" || s.dataset.continente === continente) &&
            (paese === "" || s.dataset.paese === paese) &&
            (!soloVerificati || s.dataset.stato === "verificato");
        s.hidden = !visibile;
        if (visibile) {
            trovati++;
        }
    });

    document.getElementById("conteggio").textContent =
        trovati === 1 ? "1 itinerario trovato" : trovati + " itinerari trovati";
    document.getElementById("nessun-risultato").hidden = trovati !== 0;
}

// mostra come selezionabili solo le destinazioni del continente scelto
function aggiornaDestinazioni() {
    var continente = form.elements.continente.value;
    var destinazione = form.elements.paese;

    destinazione.querySelectorAll("optgroup").forEach(function (gruppo) {
        gruppo.disabled = continente !== "" && gruppo.dataset.continente !== continente;
    });

    var scelta = destinazione.options[destinazione.selectedIndex];
    if (scelta.parentElement.disabled) {
        destinazione.value = "";
    }
}

form.elements.continente.addEventListener("change", aggiornaDestinazioni);

form.addEventListener("submit", function (evento) {
    evento.preventDefault();
    filtra();
});

form.addEventListener("reset", function () {
    // i campi vengono svuotati dopo l'evento: si filtra subito dopo
    setTimeout(function () {
        aggiornaDestinazioni();
        filtra();
    }, 0);
});
