(function () {
  var inizio = document.getElementById('inizio');
  var fine = document.getElementById('fine');
  var avviso = document.getElementById('avviso-date');
  function dateOk() {
    var ok = !(inizio.value && fine.value && fine.value < inizio.value);
    avviso.textContent = ok ? '' : 'La data di fine non può precedere quella di inizio.';
    if (ok) {
      fine.removeAttribute('aria-invalid');
    } else {
      fine.setAttribute('aria-invalid', 'true');
    }
    return ok;
  }
  inizio.addEventListener('change', dateOk);
  fine.addEventListener('change', dateOk);
  document.getElementById('form-viaggio').addEventListener('submit', function (ev) {
    if (ev.submitter && ev.submitter.name === 'salva' && !dateOk()) {
      ev.preventDefault();
      fine.focus();
    }
  });

  document.querySelectorAll('.tappa').forEach(function (tappa) {
    var tipo = tappa.querySelector('.tipo');
    var extra = tappa.querySelector('.solo-visita');
    function aggiorna() {
      var opzione = tipo.options[tipo.selectedIndex];
      var visita = opzione.parentNode.label === 'Visita';
      extra.hidden = !visita;
      extra.querySelectorAll('input').forEach(function (c) { c.required = visita; });
    }
    tipo.addEventListener('change', aggiorna);
    aggiorna();
  });
}());