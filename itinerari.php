<?php
declare(strict_types=1);

/**
 * Pagina Esplora Itinerari e Scheda Dettaglio Viaggio (itinerari.php).
 * - Senza parametro GET "id": mostra il catalogo filtrabile (template itinerario.html).
 * - Con parametro GET "id": mostra la scheda dettagliata giorno per giorno (template percorso.html)
 *   oppure restituisce HTTP 404 se l'itinerario non esiste o l'id non è valido.
 */

require_once __DIR__ . '/connessione.php';
require_once __DIR__ . '/includes/funzioni.php';

/**
 * Costruisce la pagina di dettaglio di un singolo itinerario (o 404 se assente).
 */
function gestisciDettaglio(?mysqli $connessione, string $erroreConnessione, string $idRaw): void
{
    $template = file_get_contents(__DIR__ . '/pagine-secondarie/itinerario/percorso.html');
    if ($template === false) {
        http_response_code(500);
        echo 'Errore interno nel caricamento del template.';
        return;
    }

    $footer = renderizzaFooter();

    // Validazione stretta dell'id: deve essere un intero positivo.
    if (!ctype_digit($idRaw) || (int) $idRaw <= 0) {
        mostraNonTrovato($template, $footer);
        return;
    }

    $idViaggio = (int) $idRaw;

    if ($connessione === null) {
        error_log('MiVago - connessione al database fallita in itinerari.php (dettaglio): ' . $erroreConnessione);
        http_response_code(503);
        $header = renderizzaHeader('dettaglio', [
            ['etichetta' => 'Home', 'url' => 'index.php', 'lang' => 'en'],
            ['etichetta' => 'Esplora Itinerari', 'url' => 'itinerari.php'],
            ['etichetta' => 'Servizio temporaneamente non disponibile'],
        ]);
        $contenuto = "                <h1>Servizio temporaneamente non disponibile</h1>\n"
            . "                <p role=\"alert\">Impossibile caricare l’itinerario in questo momento. Riprova tra qualche minuto.</p>\n"
            . "                <div class=\"hero-actions\">\n"
            . "                    <a href=\"itinerari.php\" class=\"btn-primary\">Torna a tutti gli itinerari</a>\n"
            . "                    <a href=\"index.php\" class=\"btn-secondary\"><span>Torna alla <span lang=\"en\">home</span></span></a>\n"
            . "                </div>";

        echo str_replace(
            ['{{TITLE}}', '{{DESCRIPTION}}', '{{KEYWORDS}}', '{{CANONICAL}}', '{{HEADER}}', '{{CONTENUTO_VIAGGIO}}', '{{FOOTER}}'],
            [
                'Servizio non disponibile | MiVago',
                'Il servizio di consultazione degli itinerari di MiVago è temporaneamente non disponibile.',
                'MiVago, itinerari di viaggio',
                'itinerari.php',
                $header,
                $contenuto,
                $footer,
            ],
            $template
        );
        return;
    }

    // Query testata viaggio con prepared statement.
    $sqlViaggio = 'SELECT v.id_viaggio, v.titolo, v.sintesi, v.racconto, v.data_inizio, v.data_fine, '
        . 'v.budget_totale, v.stato, v.data_pubblicazione, '
        . 'u.username, tv.nome AS tipologia_nome, p.nome AS paese_nome, c.nome AS continente_nome '
        . 'FROM viaggio v '
        . 'INNER JOIN utente u ON u.id_utente = v.id_utente '
        . 'INNER JOIN tipologia_viaggio tv ON tv.id_tipologia = v.id_tipologia '
        . 'INNER JOIN paese p ON p.id_paese = v.id_paese '
        . 'LEFT JOIN continente c ON c.id_continente = p.id_continente '
        . 'WHERE v.id_viaggio = ? '
        . 'LIMIT 1';

    $viaggio = null;
    try {
        $stmt = $connessione->prepare($sqlViaggio);
        $stmt->bind_param('i', $idViaggio);
        $stmt->execute();
        $res = $stmt->get_result();
        $viaggio = $res ? $res->fetch_assoc() : null;
        $stmt->close();
    } catch (Throwable $e) {
        error_log('MiVago - errore query dettaglio viaggio: ' . $e->getMessage());
        $viaggio = null;
    }

    if ($viaggio === null) {
        mostraNonTrovato($template, $footer);
        return;
    }

    // Query tappe del viaggio ordinate per giorno e ordine nel giorno, con eventuali dettagli visita.
    $sqlTappe = 'SELECT t.id_tappa, t.numero_giorno, t.odg, t.ambito, t.tipologia, t.nome, '
        . 't.`località` AS localita, t.descrizione, t.voto, t.costo, '
        . 'vis.durata_ore, vis.consiglio_pratico '
        . 'FROM tappa t '
        . 'LEFT JOIN visita vis ON vis.id_tappa = t.id_tappa '
        . 'WHERE t.id_viaggio = ? '
        . 'ORDER BY t.numero_giorno ASC, t.odg ASC, t.id_tappa ASC';

    $tappe = [];
    try {
        $stmtTappe = $connessione->prepare($sqlTappe);
        $stmtTappe->bind_param('i', $idViaggio);
        $stmtTappe->execute();
        $resTappe = $stmtTappe->get_result();
        if ($resTappe) {
            while ($riga = $resTappe->fetch_assoc()) {
                $tappe[] = $riga;
            }
        }
        $stmtTappe->close();
    } catch (Throwable $e) {
        error_log('MiVago - errore query tappe viaggio: ' . $e->getMessage());
    }

    $durataGiorni = calcolaDurataGiorni((string) $viaggio['data_inizio'], (string) $viaggio['data_fine']);
    $durataTesto = formattaPlurale($durataGiorni, 'giorno', 'giorni');
    $titoloEsc = escapeHtml((string) $viaggio['titolo']);
    $paeseEsc = escapeHtml((string) $viaggio['paese_nome']);
    $continenteNome = (string) ($viaggio['continente_nome'] ?? '');
    $destinazioneTesto = $continenteNome !== ''
        ? escapeHtml($continenteNome) . ' — ' . $paeseEsc
        : $paeseEsc;
    $tipologiaHtml = formattaVocabolo((string) $viaggio['tipologia_nome']);
    $budgetHtml = formattaEuro($viaggio['budget_totale']);
    $autoreEsc = escapeHtml((string) $viaggio['username']);
    $dataPubIso = escapeHtml(substr((string) $viaggio['data_pubblicazione'], 0, 10));
    $dataPubIt = formattaDataItaliana((string) $viaggio['data_pubblicazione']);
    $dataInizioIt = formattaDataItaliana((string) $viaggio['data_inizio']);
    $dataFineIt = formattaDataItaliana((string) $viaggio['data_fine']);
    $isVerificato = ((string) $viaggio['stato'] === 'verificato');
    $badgeHtml = $isVerificato
        ? '<span class="badge-verificato">Verificato</span>'
        : '<span class="badge-attesa">Non verificato</span>';

    // Raccolta località uniche per parole chiave SEO e partenza/arrivo.
    $localitaUniche = [];
    foreach ($tappe as $tappa) {
        $loc = trim((string) $tappa['localita']);
        if ($loc !== '' && !in_array($loc, $localitaUniche, true)) {
            $localitaUniche[] = $loc;
        }
    }

    $localitaPartenza = !empty($tappe) ? (string) $tappe[0]['localita'] : (string) $viaggio['paese_nome'];
    $localitaArrivo = !empty($tappe) ? (string) $tappe[count($tappe) - 1]['localita'] : (string) $viaggio['paese_nome'];

    // Raggruppamento tappe per numero_giorno.
    $tappePerGiorno = [];
    foreach ($tappe as $tappa) {
        $giorno = (int) $tappa['numero_giorno'];
        $tappePerGiorno[$giorno][] = $tappa;
    }

    // Costruzione markup interno dell'articolo .foglio.
    $parti = [];
    $parti[] = '                <div class="trip-card-top">';
    $parti[] = '                    <span class="trip-destination">' . $destinazioneTesto . '</span>';
    $parti[] = '                    ' . $badgeHtml;
    $parti[] = '                </div>';
    $parti[] = '                <h1>' . $titoloEsc . '</h1>';
    $parti[] = '                <p class="trip-meta">Di <span class="trip-author">' . $autoreEsc
        . '</span> — Pubblicato il <time datetime="' . $dataPubIso . '">' . $dataPubIt . '</time></p>';
    $parti[] = '                <div class="hero-actions">';
    $parti[] = '                    <a href="itinerari.php#viaggio-' . $idViaggio . '" class="btn-primary">Torna a tutti gli itinerari</a>';
    $parti[] = '                    ' . renderizzaCtaPubblica();
    $parti[] = '                </div>';
    $parti[] = '                <dl class="riepilogo">';
    $parti[] = '                    <div><dt>Destinazione</dt><dd>' . $paeseEsc . '</dd></div>';
    $parti[] = '                    <div><dt>Durata</dt><dd>' . escapeHtml($durataTesto) . '</dd></div>';
    $parti[] = '                    <div><dt><span lang="en">Budget</span> a persona</dt><dd>' . $budgetHtml . '</dd></div>';
    $parti[] = '                    <div><dt>Tipologia</dt><dd>' . $tipologiaHtml . '</dd></div>';
    $parti[] = '                </dl>';

    // Sintesi e racconto del viaggio.
    $sintesi = trim((string) $viaggio['sintesi']);
    $racconto = trim((string) $viaggio['racconto']);
    if ($sintesi !== '' || $racconto !== '') {
        $parti[] = '                <h2>Racconto del viaggio</h2>';
        if ($sintesi !== '') {
            $parti[] = '                <p><strong>' . escapeHtml($sintesi) . '</strong></p>';
        }
        if ($racconto !== '') {
            $paragrafi = preg_split('/\R{2,}/', $racconto) ?: [$racconto];
            foreach ($paragrafi as $paragrafo) {
                $testoPar = trim($paragrafo);
                if ($testoPar !== '') {
                    $parti[] = '                <p>' . escapeHtml($testoPar) . '</p>';
                }
            }
        }
    }

    // Blocco partenza.
    $parti[] = '                <h2>Partenza</h2>';
    $parti[] = '                <ol class="percorso">';
    $parti[] = '                    <li class="tappa tappa-partenza">';
    $parti[] = '                        <p class="tappa-tipo">Partenza</p>';
    $parti[] = '                        <h3>' . escapeHtml($localitaPartenza) . '</h3>';
    $parti[] = '                        <p>Dal <time datetime="' . escapeHtml(substr((string) $viaggio['data_inizio'], 0, 10)) . '">' . $dataInizioIt
        . '</time> al <time datetime="' . escapeHtml(substr((string) $viaggio['data_fine'], 0, 10)) . '">' . $dataFineIt
        . '</time>: ' . escapeHtml($durataTesto) . '.</p>';
    $parti[] = '                    </li>';
    $parti[] = '                </ol>';

    // Blocchi giorni e tappe.
    if (empty($tappePerGiorno)) {
        $parti[] = '                <h2>Tappe del percorso</h2>';
        $parti[] = '                <p>Questo itinerario non contiene ancora tappe dettagliate.</p>';
    } else {
        foreach ($tappePerGiorno as $numeroGiorno => $tappeGiorno) {
            $localitaGiorno = [];
            foreach ($tappeGiorno as $tg) {
                $loc = trim((string) $tg['localita']);
                if ($loc !== '' && !in_array($loc, $localitaGiorno, true)) {
                    $localitaGiorno[] = $loc;
                }
            }
            $titoloGiorno = 'Giorno ' . $numeroGiorno;
            if (!empty($localitaGiorno)) {
                $titoloGiorno .= ': ' . implode(', ', $localitaGiorno);
            }

            $parti[] = '                <h2>' . escapeHtml($titoloGiorno) . '</h2>';
            $parti[] = '                <ol class="percorso">';

            foreach ($tappeGiorno as $tappa) {
                $ambito = (string) $tappa['ambito'];
                $classeTappa = match ($ambito) {
                    'alloggio' => 'tappa-alloggio',
                    'visita' => 'tappa-visita',
                    'ristorazione' => 'tappa-cibo',
                    default => 'tappa-visita',
                };
                $etichettaAmbito = match ($ambito) {
                    'alloggio' => 'Alloggio',
                    'visita' => 'Visita',
                    'ristorazione' => 'Ristorazione',
                    default => ucfirst($ambito),
                };

                $sottotipo = trim((string) $tappa['tipologia']);
                $etichettaTipo = escapeHtml($etichettaAmbito);
                if ($sottotipo !== '') {
                    $etichettaTipo .= ' (' . formattaVocabolo($sottotipo) . ')';
                }
                if ($ambito === 'visita' && $tappa['durata_ore'] !== null && (float) $tappa['durata_ore'] > 0) {
                    $etichettaTipo .= ', ' . escapeHtml(formattaOre($tappa['durata_ore']));
                }

                $parti[] = '                    <li class="tappa ' . $classeTappa . '">';
                $parti[] = '                        <p class="tappa-tipo">' . $etichettaTipo . '</p>';
                $parti[] = '                        <h3>' . escapeHtml((string) $tappa['nome']) . '</h3>';

                $descrizione = trim((string) ($tappa['descrizione'] ?? ''));
                if ($descrizione !== '') {
                    $parti[] = '                        <p>' . escapeHtml($descrizione) . '</p>';
                }

                $voto = (int) $tappa['voto'];
                $parti[] = '                        <p class="tappa-dati">Località: ' . escapeHtml((string) $tappa['localita'])
                    . '. Voto: ' . $voto . ' su 5. Costo: ' . formattaEuro($tappa['costo']) . '.</p>';

                $consiglio = trim((string) ($tappa['consiglio_pratico'] ?? ''));
                if ($ambito === 'visita' && $consiglio !== '') {
                    $parti[] = '                        <p><strong>Consiglio pratico:</strong> ' . escapeHtml($consiglio) . '</p>';
                }

                $parti[] = '                    </li>';
            }

            $parti[] = '                </ol>';
        }
    }

    // Blocco arrivo.
    $parti[] = '                <h2>Arrivo</h2>';
    $parti[] = '                <ol class="percorso">';
    $parti[] = '                    <li class="tappa tappa-fine">';
    $parti[] = '                        <p class="tappa-tipo">Fine del viaggio</p>';
    $parti[] = '                        <h3>' . escapeHtml($localitaArrivo) . '</h3>';
    $parti[] = '                        <p>Il percorso termina qui, il <time datetime="'
        . escapeHtml(substr((string) $viaggio['data_fine'], 0, 10)) . '">' . $dataFineIt . '</time>.</p>';
    $parti[] = '                    </li>';
    $parti[] = '                </ol>';

    // Metadati SEO dinamici.
    $metaTitle = escapeHtml((string) $viaggio['titolo'] . ' | MiVago');
    $metaDescriptionSource = $sintesi !== '' ? $sintesi : $racconto;
    $metaDescription = escapeHtml(mb_strimwidth($metaDescriptionSource, 0, 160, '…', 'UTF-8'));

    $keywordsList = [
        'itinerario ' . (string) $viaggio['paese_nome'],
        (string) $viaggio['paese_nome'] . ' ' . $durataTesto,
        'viaggio ' . mb_strtolower((string) $viaggio['tipologia_nome'], 'UTF-8'),
    ];
    foreach (array_slice($localitaUniche, 0, 4) as $loc) {
        $keywordsList[] = $loc;
    }
    $metaKeywords = escapeHtml(implode(', ', $keywordsList));
    $canonical = 'itinerari.php?id=' . $idViaggio;

    $header = renderizzaHeader('dettaglio', [
        ['etichetta' => 'Home', 'url' => 'index.php', 'lang' => 'en'],
        ['etichetta' => 'Esplora Itinerari', 'url' => 'itinerari.php'],
        ['etichetta' => (string) $viaggio['titolo']],
    ]);

    echo str_replace(
        ['{{TITLE}}', '{{DESCRIPTION}}', '{{KEYWORDS}}', '{{CANONICAL}}', '{{HEADER}}', '{{CONTENUTO_VIAGGIO}}', '{{FOOTER}}'],
        [$metaTitle, $metaDescription, $metaKeywords, $canonical, $header, implode("\n", $parti), $footer],
        $template
    );
}

/**
 * Restituisce una risposta 404 Not Found navigabile e accessibile.
 */
function mostraNonTrovato(string $template, string $footer): void
{
    http_response_code(404);
    $header = renderizzaHeader('dettaglio', [
        ['etichetta' => 'Home', 'url' => 'index.php', 'lang' => 'en'],
        ['etichetta' => 'Esplora Itinerari', 'url' => 'itinerari.php'],
        ['etichetta' => 'Itinerario non trovato'],
    ]);

    $contenuto = "                <h1>Itinerario non trovato</h1>\n"
        . "                <p role=\"alert\">L’itinerario richiesto non esiste o è stato rimosso.</p>\n"
        . "                <div class=\"hero-actions\">\n"
        . "                    <a href=\"itinerari.php\" class=\"btn-primary\">Esplora tutti gli itinerari</a>\n"
        . "                    <a href=\"index.php\" class=\"btn-secondary\"><span>Torna alla <span lang=\"en\">home</span></span></a>\n"
        . "                </div>";

    echo str_replace(
        ['{{TITLE}}', '{{DESCRIPTION}}', '{{KEYWORDS}}', '{{CANONICAL}}', '{{HEADER}}', '{{CONTENUTO_VIAGGIO}}', '{{FOOTER}}'],
        [
            'Itinerario non trovato | MiVago',
            'L’itinerario richiesto non è disponibile su MiVago. Esplora tutti gli altri diari di viaggio.',
            'MiVago, itinerari di viaggio',
            'itinerari.php',
            $header,
            $contenuto,
            $footer,
        ],
        $template
    );
}

/**
 * Costruisce la pagina catalogo (itinerari.php) con filtri lato server e attributi data-* per filtri.js.
 */
function gestisciCatalogo(?mysqli $connessione, string $erroreConnessione): void
{
    $template = file_get_contents(__DIR__ . '/pagine-secondarie/itinerario/itinerario.html');
    if ($template === false) {
        http_response_code(500);
        echo 'Errore interno nel caricamento del template.';
        return;
    }

    $header = renderizzaHeader('itinerari', [
        ['etichetta' => 'Home', 'url' => 'index.php', 'lang' => 'en'],
        ['etichetta' => 'Esplora Itinerari'],
    ]);
    $footer = renderizzaFooter();

    // Fasce statiche di budget e durata (whitelist coerente con itinerario.html e filtri.js).
    $fasceBudget = [
        '' => ['etichetta' => 'Tutti', 'min' => null, 'max' => null],
        '0-500' => ['etichetta' => 'Fino a 500 €', 'min' => 0, 'max' => 500],
        '501-1000' => ['etichetta' => 'Da 501 a 1000 €', 'min' => 501, 'max' => 1000],
        '1001-2000' => ['etichetta' => 'Da 1001 a 2000 €', 'min' => 1001, 'max' => 2000],
        '2001-999999' => ['etichetta' => 'Oltre 2000 €', 'min' => 2001, 'max' => 999999],
    ];

    $fasceDurata = [
        '' => ['etichetta' => 'Tutte', 'min' => null, 'max' => null],
        '1-3' => ['etichetta' => 'Da 1 a 3 giorni', 'min' => 1, 'max' => 3],
        '4-7' => ['etichetta' => 'Da 4 a 7 giorni', 'min' => 4, 'max' => 7],
        '8-14' => ['etichetta' => 'Da 8 a 14 giorni', 'min' => 8, 'max' => 14],
        '15-999' => ['etichetta' => '15 giorni o più', 'min' => 15, 'max' => 999],
    ];

    // Lettura e validazione preliminare dei filtri GET.
    $budgetScelto = isset($_GET['budget']) && is_string($_GET['budget']) ? trim($_GET['budget']) : '';
    if (!array_key_exists($budgetScelto, $fasceBudget)) {
        $budgetScelto = '';
    }

    $durataScelta = isset($_GET['durata']) && is_string($_GET['durata']) ? trim($_GET['durata']) : '';
    if (!array_key_exists($durataScelta, $fasceDurata)) {
        $durataScelta = '';
    }

    $tipoScelto = isset($_GET['tipo']) && is_string($_GET['tipo']) ? creaSlug($_GET['tipo']) : '';
    $continenteScelto = isset($_GET['continente']) && is_string($_GET['continente']) ? creaSlug($_GET['continente']) : '';
    $paeseScelto = isset($_GET['paese']) && is_string($_GET['paese']) ? creaSlug($_GET['paese']) : '';
    $soloVerificati = isset($_GET['verificati']) && $_GET['verificati'] === '1';

    $avvisoErrore = '';
    $tipologie = [];
    $continenti = [];
    $paesiPerContinente = [];
    $mappaTipiId = [];
    $mappaContinentiId = [];
    $mappaPaesiId = [];
    $viaggi = [];
    $tappePerViaggio = [];

    if ($connessione === null) {
        error_log('MiVago - connessione al database fallita in itinerari.php (catalogo): ' . $erroreConnessione);
        $avvisoErrore = '            <p class="pannello" role="alert">Impossibile contattare il database in questo momento. Riprova tra qualche minuto.</p>';
    } else {
        try {
            // 1. Popolamento elenchi filtri da DB.
            $resTipi = $connessione->query('SELECT id_tipologia, nome FROM tipologia_viaggio ORDER BY nome ASC');
            if ($resTipi) {
                while ($r = $resTipi->fetch_assoc()) {
                    $slug = creaSlug((string) $r['nome']);
                    $tipologie[] = ['id' => (int) $r['id_tipologia'], 'nome' => (string) $r['nome'], 'slug' => $slug];
                    $mappaTipiId[$slug] = (int) $r['id_tipologia'];
                }
                $resTipi->free();
            }

            $resCont = $connessione->query('SELECT id_continente, nome FROM continente ORDER BY nome ASC');
            if ($resCont) {
                while ($r = $resCont->fetch_assoc()) {
                    $slug = creaSlug((string) $r['nome']);
                    $continenti[] = ['id' => (int) $r['id_continente'], 'nome' => (string) $r['nome'], 'slug' => $slug];
                    $mappaContinentiId[$slug] = (int) $r['id_continente'];
                }
                $resCont->free();
            }

            $sqlPaesi = 'SELECT p.id_paese, p.nome AS paese_nome, c.nome AS continente_nome '
                . 'FROM paese p '
                . 'LEFT JOIN continente c ON c.id_continente = p.id_continente '
                . 'ORDER BY c.nome ASC, p.nome ASC';
            $resPaesi = $connessione->query($sqlPaesi);
            if ($resPaesi) {
                while ($r = $resPaesi->fetch_assoc()) {
                    $paeseSlug = creaSlug((string) $r['paese_nome']);
                    $contNome = (string) ($r['continente_nome'] ?? 'Altro');
                    $contSlug = creaSlug($contNome);
                    $mappaPaesiId[$paeseSlug] = (int) $r['id_paese'];
                    if (!isset($paesiPerContinente[$contSlug])) {
                        $paesiPerContinente[$contSlug] = ['nome' => $contNome, 'paesi' => []];
                    }
                    $paesiPerContinente[$contSlug]['paesi'][] = [
                        'id' => (int) $r['id_paese'],
                        'nome' => (string) $r['paese_nome'],
                        'slug' => $paeseSlug,
                    ];
                }
                $resPaesi->free();
            }

            // Validazione slug ricevuti rispetto ai valori effettivamente presenti nel DB.
            if ($tipoScelto !== '' && !isset($mappaTipiId[$tipoScelto])) {
                $tipoScelto = '';
            }
            if ($continenteScelto !== '' && !isset($mappaContinentiId[$continenteScelto])) {
                $continenteScelto = '';
            }
            if ($paeseScelto !== '' && !isset($mappaPaesiId[$paeseScelto])) {
                $paeseScelto = '';
            }

            // 2. Query viaggi con filtri dinamici tramite prepared statement.
            $condizioni = [];
            $tipiParam = '';
            $valoriParam = [];

            if ($budgetScelto !== '') {
                $condizioni[] = 'ROUND(v.budget_totale) BETWEEN ? AND ?';
                $tipiParam .= 'ii';
                $valoriParam[] = $fasceBudget[$budgetScelto]['min'];
                $valoriParam[] = $fasceBudget[$budgetScelto]['max'];
            }

            if ($durataScelta !== '') {
                $condizioni[] = '(DATEDIFF(v.data_fine, v.data_inizio) + 1) BETWEEN ? AND ?';
                $tipiParam .= 'ii';
                $valoriParam[] = $fasceDurata[$durataScelta]['min'];
                $valoriParam[] = $fasceDurata[$durataScelta]['max'];
            }

            if ($tipoScelto !== '') {
                $condizioni[] = 'v.id_tipologia = ?';
                $tipiParam .= 'i';
                $valoriParam[] = $mappaTipiId[$tipoScelto];
            }

            if ($continenteScelto !== '') {
                $condizioni[] = 'c.id_continente = ?';
                $tipiParam .= 'i';
                $valoriParam[] = $mappaContinentiId[$continenteScelto];
            }

            if ($paeseScelto !== '') {
                $condizioni[] = 'v.id_paese = ?';
                $tipiParam .= 'i';
                $valoriParam[] = $mappaPaesiId[$paeseScelto];
            }

            if ($soloVerificati) {
                $condizioni[] = "v.stato = 'verificato'";
            }

            $sqlViaggi = 'SELECT v.id_viaggio, v.titolo, v.data_inizio, v.data_fine, v.budget_totale, '
                . 'v.stato, v.data_pubblicazione, u.username, '
                . 'tv.nome AS tipologia_nome, p.nome AS paese_nome, c.nome AS continente_nome '
                . 'FROM viaggio v '
                . 'INNER JOIN utente u ON u.id_utente = v.id_utente '
                . 'INNER JOIN tipologia_viaggio tv ON tv.id_tipologia = v.id_tipologia '
                . 'INNER JOIN paese p ON p.id_paese = v.id_paese '
                . 'LEFT JOIN continente c ON c.id_continente = p.id_continente ';

            if (!empty($condizioni)) {
                $sqlViaggi .= 'WHERE ' . implode(' AND ', $condizioni) . ' ';
            }

            $sqlViaggi .= "ORDER BY (v.stato = 'verificato') DESC, v.data_pubblicazione DESC, v.id_viaggio DESC";

            $stmt = $connessione->prepare($sqlViaggi);
            if ($tipiParam !== '') {
                $stmt->bind_param($tipiParam, ...$valoriParam);
            }
            $stmt->execute();
            $resViaggi = $stmt->get_result();
            $idsViaggi = [];
            if ($resViaggi) {
                while ($r = $resViaggi->fetch_assoc()) {
                    $viaggi[] = $r;
                    $idsViaggi[] = (int) $r['id_viaggio'];
                }
            }
            $stmt->close();

            // 3. Caricamento tappe per tutti i viaggi trovati in un'unica query.
            $tappePerViaggio = caricaTappePerViaggi($connessione, $idsViaggi);
        } catch (Throwable $e) {
            error_log('MiVago - errore query catalogo itinerari: ' . $e->getMessage());
            $avvisoErrore = '            <p class="pannello" role="alert">Si è verificato un errore durante il caricamento degli itinerari.</p>';
        }
    }

    // Generazione <option> dei filtri (sintassi XML rigorosa: selected="selected", disabled="disabled").
    $opzioniBudget = [];
    foreach ($fasceBudget as $val => $dati) {
        $sel = ($val === $budgetScelto) ? ' selected="selected"' : '';
        $opzioniBudget[] = '                                <option value="' . escapeHtml($val) . '"' . $sel . '>'
            . escapeHtml($dati['etichetta']) . '</option>';
    }

    $opzioniDurata = [];
    foreach ($fasceDurata as $val => $dati) {
        $sel = ($val === $durataScelta) ? ' selected="selected"' : '';
        $opzioniDurata[] = '                                <option value="' . escapeHtml($val) . '"' . $sel . '>'
            . escapeHtml($dati['etichetta']) . '</option>';
    }

    $opzioniTipo = ['                                <option value="">Tutte</option>'];
    foreach ($tipologie as $tipo) {
        $sel = ($tipo['slug'] === $tipoScelto) ? ' selected="selected"' : '';
        $lingua = linguaTermine($tipo['nome']);
        $langAttr = $lingua !== null ? ' lang="' . escapeHtml($lingua) . '"' : '';
        $opzioniTipo[] = '                                <option value="' . escapeHtml($tipo['slug']) . '"' . $langAttr . $sel . '>'
            . escapeHtml($tipo['nome']) . '</option>';
    }

    $opzioniContinente = ['                                <option value="">Tutti</option>'];
    foreach ($continenti as $cont) {
        $sel = ($cont['slug'] === $continenteScelto) ? ' selected="selected"' : '';
        $opzioniContinente[] = '                                <option value="' . escapeHtml($cont['slug']) . '"' . $sel . '>'
            . escapeHtml($cont['nome']) . '</option>';
    }

    $opzioniPaese = ['                                <option value="">Tutte</option>'];
    foreach ($paesiPerContinente as $contSlug => $gruppo) {
        $dis = ($continenteScelto !== '' && $continenteScelto !== $contSlug) ? ' disabled="disabled"' : '';
        $opzioniPaese[] = '                                <optgroup label="' . escapeHtml($gruppo['nome'])
            . '" data-continente="' . escapeHtml($contSlug) . '"' . $dis . '>';
        foreach ($gruppo['paesi'] as $paese) {
            $sel = ($paese['slug'] === $paeseScelto) ? ' selected="selected"' : '';
            $opzioniPaese[] = '                                    <option value="' . escapeHtml($paese['slug']) . '"' . $sel . '>'
                . escapeHtml($paese['nome']) . '</option>';
        }
        $opzioniPaese[] = '                                </optgroup>';
    }

    $checkVerificati = $soloVerificati ? ' checked="checked"' : '';

    // Generazione card itinerari tramite helper condiviso.
    $cardHtml = [];
    foreach ($viaggi as $v) {
        $id = (int) $v['id_viaggio'];
        $cardHtml[] = renderizzaCardViaggio($v, $tappePerViaggio[$id] ?? [], true);
    }

    $totaleTrovati = count($viaggi);
    $conteggioTesto = $totaleTrovati === 1
        ? '1 itinerario trovato'
        : $totaleTrovati . ' itinerari trovati';
    $hiddenNessunRisultato = ($totaleTrovati > 0 || $avvisoErrore !== '') ? ' hidden="hidden"' : '';

    echo str_replace(
        [
            '{{HEADER}}',
            '{{CTA_PUBBLICA}}',
            '{{AVVISO_ERRORE}}',
            '{{OPZIONI_BUDGET}}',
            '{{OPZIONI_DURATA}}',
            '{{OPZIONI_TIPO}}',
            '{{OPZIONI_CONTINENTE}}',
            '{{OPZIONI_PAESE}}',
            '{{CHECK_VERIFICATI}}',
            '{{CONTEGGIO_RISULTATI}}',
            '{{CARD_ITINERARI}}',
            '{{HIDDEN_NESSUN_RISULTATO}}',
            '{{FOOTER}}',
        ],
        [
            $header,
            renderizzaCtaPubblica(),
            $avvisoErrore,
            implode("\n", $opzioniBudget),
            implode("\n", $opzioniDurata),
            implode("\n", $opzioniTipo),
            implode("\n", $opzioniContinente),
            implode("\n", $opzioniPaese),
            $checkVerificati,
            escapeHtml($conteggioTesto),
            implode("\n", $cardHtml),
            $hiddenNessunRisultato,
            $footer,
        ],
        $template
    );
}

// Punto di ingresso (smistamento): presenza di "id" nella query string -> scheda dettaglio; altrimenti -> catalogo.
if (isset($_GET['id']) && is_string($_GET['id'])) {
    gestisciDettaglio($connessione, $erroreConnessione, trim($_GET['id']));
} else {
    gestisciCatalogo($connessione, $erroreConnessione);
}

if ($connessione !== null) {
    $connessione->close();
}
