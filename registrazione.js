"use strict";

(function () {
    var form = document.querySelector("#modulo form");
    if (!form) {
        return;
    }
    var username = document.getElementById("username");
    var password = document.getElementById("password");
    var conferma = document.getElementById("conferma");

    var regole = [
        [username, function (v) {
            return /^[A-Za-z0-9_.\-]{3,50}$/.test(v.trim()) ? "" :
                "Il nome utente deve avere da 3 a 50 caratteri: lettere senza accenti, numeri, punto, trattino o trattino basso.";
        }],
        [password, function (v) {
            return v.length >= 8 ? "" : "La password deve avere almeno 8 caratteri.";
        }],
        [conferma, function (v) {
            return v !== "" && v === password.value ? "" : "Le due password devono essere uguali.";
        }]
    ];

    function controlla(campo, regola) {
        var messaggio = regola(campo.value);
        document.getElementById("errore-" + campo.id).textContent = messaggio;
        if (messaggio) {
            campo.setAttribute("aria-invalid", "true");
        } else {
            campo.removeAttribute("aria-invalid");
        }
        return messaggio === "";
    }

    form.setAttribute("novalidate", "novalidate");

    regole.forEach(function (r) {
        /* Dopo un errore, il messaggio si aggiorna mentre si corregge. */
        r[0].addEventListener("input", function () {
            if (r[0].getAttribute("aria-invalid") === "true") {
                controlla(r[0], r[1]);
            }
        });
    });

    form.addEventListener("submit", function (evento) {
        var errati = regole.filter(function (r) {
            return !controlla(r[0], r[1]);
        });
        if (errati.length > 0) {
            evento.preventDefault();
            document.getElementById("riepilogo-errori").textContent =
                "Controlla i campi segnalati: " + errati.length + ".";
            errati[0][0].focus();
        }
    });

    var etichetta = document.createElement("label");
    var casella = document.createElement("input");
    etichetta.className = "mostra-password";
    casella.type = "checkbox";
    etichetta.appendChild(casella);
    etichetta.appendChild(document.createTextNode("Mostra le password"));
    form.insertBefore(etichetta, form.querySelector(".form-actions"));
    casella.addEventListener("change", function () {
        password.type = conferma.type = casella.checked ? "text" : "password";
    });
}());
