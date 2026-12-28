"use strict";

(function () {
    var form = document.querySelector("#modulo form");
    if (!form) {
        return;
    }

    var campoUsername = document.getElementById("username");
    var campoPassword = document.getElementById("password");
    if (!campoUsername || !campoPassword) {
        return;
    }

    var avviso = document.getElementById("errore-login");
    if (!avviso) {
        avviso = document.createElement("p");
        avviso.id = "errore-login";
        avviso.className = "errore";
        avviso.setAttribute("role", "alert");
        form.parentNode.insertBefore(avviso, form);
    }

    function valida() {
        var errori = [];
        var userOk = campoUsername.value.trim() !== "";
        var passOk = campoPassword.value !== "";

        if (userOk) {
            campoUsername.removeAttribute("aria-invalid");
        } else {
            campoUsername.setAttribute("aria-invalid", "true");
            errori.push("Inserisci il nome utente.");
        }

        if (passOk) {
            campoPassword.removeAttribute("aria-invalid");
        } else {
            campoPassword.setAttribute("aria-invalid", "true");
            errori.push("Inserisci la password.");
        }

        avviso.textContent = errori.join(" ");
        return errori.length === 0;
    }

    form.addEventListener("submit", function (evento) {
        if (!valida()) {
            evento.preventDefault();
            if (campoUsername.getAttribute("aria-invalid") === "true") {
                campoUsername.focus();
            } else {
                campoPassword.focus();
            }
        }
    });
}());
