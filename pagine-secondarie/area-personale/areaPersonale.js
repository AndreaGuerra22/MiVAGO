"use strict";
const form = document.getElementById("form-password");
if (form) {
    const nuova = document.getElementById("password_nuova");
    const conferma = document.getElementById("password_conferma");
    const errore = document.getElementById("errore-pw");
    form.addEventListener("submit", function (e) {
        const diverse = nuova.value !== conferma.value;
        errore.innerHTML = diverse ? 'Errore: le due <span lang="en">password</span> non coincidono.' : "";
        conferma.setAttribute("aria-invalid", String(diverse));
        if (diverse) {
            e.preventDefault();
            conferma.focus();
        }
    });
}
