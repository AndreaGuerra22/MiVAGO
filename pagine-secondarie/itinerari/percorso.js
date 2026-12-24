"use strict";

(function () {
    var finestra = document.getElementById("finestra-percorso");
    // senza supporto a <dialog> i link portano normalmente a itinerari.php
    if (!finestra || typeof finestra.showModal !== "function") {
        return;
    }
    var ultimoLink = null;

    document.querySelector(".trips-grid").addEventListener("click", function (evento) {
        var link = evento.target.closest("a[href*='itinerari.php?id=']");
        if (!link || evento.ctrlKey || evento.metaKey || evento.shiftKey) {
            return;
        }
        var id = new URL(link.href).searchParams.get("id");
        var modello = document.getElementById("percorso-" + id);
        if (!modello) {
            return;
        }
        evento.preventDefault();
        ultimoLink = link;
        document.getElementById("titolo-percorso").textContent = modello.dataset.titolo;
        document.getElementById("corpo-percorso").replaceChildren(modello.content.cloneNode(true));
        finestra.showModal();
        finestra.scrollTop = 0;
        document.getElementById("chiudi-percorso").focus();
    });

    document.getElementById("chiudi-percorso").addEventListener("click", function () {
        finestra.close();
    });

    finestra.addEventListener("close", function () {
        if (ultimoLink) {
            ultimoLink.focus();
        }
    });
}());
