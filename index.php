<?php
// Home page: carica i template HTML, sostituisce i segnaposto e invia la pagina.
require_once __DIR__ . '/connessione.php';

// Controllo della connessione: in caso di errore il dettaglio va nel log del server.
if ($connessione === null) {
    error_log('MiVago - connessione al database fallita: ' . $erroreConnessione);
} else {
    $connessione->close();
}

$pagina = file_get_contents(__DIR__ . '/index.html');
$header = file_get_contents(__DIR__ . '/template/header.html');
$footer = file_get_contents(__DIR__ . '/template/footer.html');

$pagina = str_replace('{{HEADER}}', $header, $pagina);
$pagina = str_replace('{{FOOTER}}', $footer, $pagina);

echo $pagina;
