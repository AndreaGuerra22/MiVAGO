<?php
declare(strict_types=1);

/**
 * Pagina di creazione di un nuovo diario di viaggio con tappe (nuovoViaggio.php).
 * - Riservata agli utenti autenticati (redirect a login.php se non loggati).
 * - Supporta aggiunta, spostamento (su/giù) e rimozione tappe anche senza JavaScript.
 * - Valida integralmente testata e tappe lato server e salva in transazione su MariaDB.
 */

require_once __DIR__ . '/connessione.php';
require_once __DIR__ . '/includes/funzioni.php';

$utente = richiediAutenticazione('nuovoViaggio.php');

/**
 * Domini consentiti per ambito e tipologia di tappa, raggruppati per <optgroup>.
 * Nota: le etichette di <optgroup> ("Alloggio", "Visita", "Ristorazione") devono
 * corrispondere esattamente a quanto atteso da nuovo-viaggio.js (label === 'Visita').
 */
const GRUPPI_TIPI_TAPPA = [
    'Alloggio' => [
        'alloggio|albergo' => ['ambito' => 'alloggio', 'tipologia' => 'albergo', 'etichetta' => 'Albergo'],
        'alloggio|B&B' => ['ambito' => 'alloggio', 'tipologia' => 'B&B', 'etichetta' => 'B&B'],
        'alloggio|campeggio' => ['ambito' => 'alloggio', 'tipologia' => 'campeggio', 'etichetta' => 'Campeggio'],
    ],
    'Visita' => [
        'visita|attrazione' => ['ambito' => 'visita', 'tipologia' => 'attrazione', 'etichetta' => 'Attrazione'],
        'visita|città' => ['ambito' => 'visita', 'tipologia' => 'città', 'etichetta' => 'Città'],
        'visita|mare' => ['ambito' => 'visita', 'tipologia' => 'mare', 'etichetta' => 'Mare'],
        'visita|montagna' => ['ambito' => 'visita', 'tipologia' => 'montagna', 'etichetta' => 'Montagna'],
        'visita|lago' => ['ambito' => 'visita', 'tipologia' => 'lago', 'etichetta' => 'Lago'],
    ],
    'Ristorazione' => [
        'ristorazione|ristorante' => ['ambito' => 'ristorazione', 'tipologia' => 'ristorante', 'etichetta' => 'Ristorante'],
        'ristorazione|baracchino' => ['ambito' => 'ristorazione', 'tipologia' => 'baracchino', 'etichetta' => 'Baracchino'],
        'ristorazione|fast food' => ['ambito' => 'ristorazione', 'tipologia' => 'fast food', 'etichetta' => 'Fast food'],
    ],
];

/**
 * Restituisce una mappa piatta chiave => [ambito, tipologia, etichetta] per la validazione.
 *
 * @return array<string, array{ambito: string, tipologia: string, etichetta: string}>
 */
function mappaTipiTappa(): array
{
    $mappa = [];
    foreach (GRUPPI_TIPI_TAPPA as $voci) {
        foreach ($voci as $chiave => $dati) {
            $mappa[$chiave] = $dati;
        }
    }
    return $mappa;
}

/**
 * Restituisce una tappa vuota con valori di default.
 *
 * @return array<string, string>
 */
function creaTappaVuota(int $giorno = 1): array
{
    return [
        'giorno' => (string) max(1, $giorno),
        'tipo' => 'alloggio|albergo',
        'nome' => '',
        'localita' => '',
        'descrizione' => '',
        'voto' => '',
        'costo' => '',
        'durata' => '',
        'consiglio' => '',
    ];
}

/**
 * Verifica che una stringa rappresenti una data reale nel formato YYYY-MM-DD.
 */
function isDataIsoValida(string $valore): bool
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $valore)) {
        return false;
    }
    $data = DateTimeImmutable::createFromFormat('!Y-m-d', $valore);
    return $data !== false && $data->format('Y-m-d') === $valore;
}

/**
 * Genera le <option> per la select dei tipi di tappa (con <optgroup> e lang dove previsto).
 */
function renderizzaOpzioniTipiTappa(string $valoreSelezionato): string
{
    $righe = [];
    foreach (GRUPPI_TIPI_TAPPA as $etichettaGruppo => $voci) {
        $righe[] = '<optgroup label="' . escapeHtml($etichettaGruppo) . '">';
        foreach ($voci as $chiave => $dati) {
            $sel = ($chiave === $valoreSelezionato) ? ' selected="selected"' : '';
            $lingua = linguaTermine($dati['tipologia']);
            $langAttr = $lingua !== null ? ' lang="' . escapeHtml($lingua) . '"' : '';
            $righe[] = '<option value="' . escapeHtml($chiave) . '"' . $langAttr . $sel . '>'
                . escapeHtml($dati['etichetta']) . '</option>';
        }
        $righe[] = '</optgroup>';
    }
    return implode("\n", $righe);
}

$paesiPerContinente = [];
$paesiValidi = [];
$tipologie = [];
$tipologieValide = [];
$errori = [];

if ($connessione === null) {
    error_log('MiVago - connessione al database fallita in nuovoViaggio.php: ' . $erroreConnessione);
    $errori[] = 'Impossibile contattare il database in questo momento. Riprova tra qualche minuto.';
} else {
    try {
        $sqlPaesi = 'SELECT p.id_paese, p.nome AS paese_nome, c.nome AS continente_nome '
            . 'FROM paese p '
            . 'LEFT JOIN continente c ON c.id_continente = p.id_continente '
            . 'ORDER BY c.nome ASC, p.nome ASC';
        $resPaesi = $connessione->query($sqlPaesi);
        if ($resPaesi) {
            while ($r = $resPaesi->fetch_assoc()) {
                $idPaese = (int) $r['id_paese'];
                $cont = (string) ($r['continente_nome'] ?? 'Altro');
                $paesiValidi[$idPaese] = true;
                $paesiPerContinente[$cont][] = [
                    'id' => $idPaese,
                    'nome' => (string) $r['paese_nome'],
                ];
            }
            $resPaesi->free();
        }

        $resTipi = $connessione->query('SELECT id_tipologia, nome FROM tipologia_viaggio ORDER BY nome ASC');
        if ($resTipi) {
            while ($r = $resTipi->fetch_assoc()) {
                $idTipologia = (int) $r['id_tipologia'];
                $tipologieValide[$idTipologia] = true;
                $tipologie[] = [
                    'id' => $idTipologia,
                    'nome' => (string) $r['nome'],
                ];
            }
            $resTipi->free();
        }
    } catch (Throwable $e) {
        error_log('MiVago - errore caricamento domini in nuovoViaggio.php: ' . $e->getMessage());
        $errori[] = 'Si è verificato un errore nel caricamento delle liste di scelta.';
    }
}

// Stato iniziale del modulo.
$datiViaggio = [
    'titolo' => '',
    'paese' => '',
    'tipologia' => '',
    'inizio' => '',
    'fine' => '',
    'budget' => '',
    'sintesi' => '',
    'racconto' => '',
];
$tappeForm = [creaTappaVuota(1)];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($datiViaggio) as $campo) {
        if (isset($_POST[$campo]) && is_string($_POST[$campo])) {
            $datiViaggio[$campo] = trim($_POST[$campo]);
        }
    }

    // Lettura normalizzata delle tappe inviate dal modulo.
    $tappeForm = [];
    if (isset($_POST['t']) && is_array($_POST['t'])) {
        foreach ($_POST['t'] as $voce) {
            if (!is_array($voce)) {
                continue;
            }
            $tappeForm[] = [
                'giorno' => isset($voce['giorno']) && is_string($voce['giorno']) ? trim($voce['giorno']) : '',
                'tipo' => isset($voce['tipo']) && is_string($voce['tipo']) ? trim($voce['tipo']) : 'alloggio|albergo',
                'nome' => isset($voce['nome']) && is_string($voce['nome']) ? trim($voce['nome']) : '',
                'localita' => isset($voce['localita']) && is_string($voce['localita']) ? trim($voce['localita']) : '',
                'descrizione' => isset($voce['descrizione']) && is_string($voce['descrizione']) ? trim($voce['descrizione']) : '',
                'voto' => isset($voce['voto']) && is_string($voce['voto']) ? trim($voce['voto']) : '',
                'costo' => isset($voce['costo']) && is_string($voce['costo']) ? trim($voce['costo']) : '',
                'durata' => isset($voce['durata']) && is_string($voce['durata']) ? trim($voce['durata']) : '',
                'consiglio' => isset($voce['consiglio']) && is_string($voce['consiglio']) ? trim($voce['consiglio']) : '',
            ];
        }
    }
    if (empty($tappeForm)) {
        $tappeForm = [creaTappaVuota(1)];
    }

    // Azioni di gestione tappe (funzionano senza JavaScript tramite submit dedicato).
    if (isset($_POST['aggiungi'])) {
        $ultimoGiorno = 1;
        $ultima = $tappeForm[count($tappeForm) - 1];
        if (ctype_digit($ultima['giorno']) && (int) $ultima['giorno'] > 0) {
            $ultimoGiorno = (int) $ultima['giorno'];
        }
        $tappeForm[] = creaTappaVuota($ultimoGiorno);
    } elseif (isset($_POST['su']) && is_string($_POST['su']) && ctype_digit($_POST['su'])) {
        $idx = (int) $_POST['su'];
        if ($idx > 0 && $idx < count($tappeForm)) {
            $tmp = $tappeForm[$idx - 1];
            $tappeForm[$idx - 1] = $tappeForm[$idx];
            $tappeForm[$idx] = $tmp;
        }
    } elseif (isset($_POST['giu']) && is_string($_POST['giu']) && ctype_digit($_POST['giu'])) {
        $idx = (int) $_POST['giu'];
        if ($idx >= 0 && $idx < count($tappeForm) - 1) {
            $tmp = $tappeForm[$idx + 1];
            $tappeForm[$idx + 1] = $tappeForm[$idx];
            $tappeForm[$idx] = $tmp;
        }
    } elseif (isset($_POST['rimuovi']) && is_string($_POST['rimuovi']) && ctype_digit($_POST['rimuovi'])) {
        $idx = (int) $_POST['rimuovi'];
        if (count($tappeForm) <= 1) {
            $errori[] = 'Un viaggio deve contenere almeno una tappa.';
        } elseif ($idx >= 0 && $idx < count($tappeForm)) {
            array_splice($tappeForm, $idx, 1);
        }
    } elseif (isset($_POST['salva']) && empty($errori) && $connessione !== null) {
        // Validazione completa lato server della testata viaggio.
        if ($datiViaggio['titolo'] === '') {
            $errori[] = 'Inserisci il titolo del viaggio.';
        } elseif (mb_strlen($datiViaggio['titolo'], 'UTF-8') > 100) {
            $errori[] = 'Il titolo può contenere al massimo 100 caratteri.';
        }

        $idPaese = ctype_digit($datiViaggio['paese']) ? (int) $datiViaggio['paese'] : 0;
        if (!isset($paesiValidi[$idPaese])) {
            $errori[] = 'Seleziona un paese di destinazione valido.';
        }

        $idTipologia = ctype_digit($datiViaggio['tipologia']) ? (int) $datiViaggio['tipologia'] : 0;
        if (!isset($tipologieValide[$idTipologia])) {
            $errori[] = 'Seleziona una tipologia di viaggio valida.';
        }

        $inizioValida = isDataIsoValida($datiViaggio['inizio']);
        $fineValida = isDataIsoValida($datiViaggio['fine']);
        $durataGiorni = null;
        if (!$inizioValida) {
            $errori[] = 'Inserisci una data di inizio valida.';
        }
        if (!$fineValida) {
            $errori[] = 'Inserisci una data di fine valida.';
        }
        if ($inizioValida && $fineValida) {
            if ($datiViaggio['fine'] < $datiViaggio['inizio']) {
                $errori[] = 'La data di fine non può precedere quella di inizio.';
            } else {
                $durataGiorni = calcolaDurataGiorni($datiViaggio['inizio'], $datiViaggio['fine']);
            }
        }

        $budgetNormalizzato = str_replace(',', '.', $datiViaggio['budget']);
        $budgetValore = is_numeric($budgetNormalizzato) ? (float) $budgetNormalizzato : -1.0;
        if ($datiViaggio['budget'] === '' || $budgetValore < 0 || $budgetValore > 999999) {
            $errori[] = 'Inserisci un budget valido compreso tra 0 e 999999 euro.';
        }

        if ($datiViaggio['sintesi'] === '') {
            $errori[] = 'Inserisci una sintesi del viaggio.';
        } elseif (mb_strlen($datiViaggio['sintesi'], 'UTF-8') > 300) {
            $errori[] = 'La sintesi può contenere al massimo 300 caratteri.';
        }

        if ($datiViaggio['racconto'] === '') {
            $errori[] = 'Inserisci il racconto del viaggio.';
        } elseif (mb_strlen($datiViaggio['racconto'], 'UTF-8') > 5000) {
            $errori[] = 'Il racconto può contenere al massimo 5000 caratteri.';
        }

        // Validazione completa lato server di ogni tappa.
        $mappaTipi = mappaTipiTappa();
        $tappePronte = [];
        $alloggiPerGiorno = [];

        foreach ($tappeForm as $indice => $t) {
            $numeroTappa = $indice + 1;
            $prefisso = 'Tappa ' . $numeroTappa . ': ';

            $giornoValido = ctype_digit($t['giorno']) && (int) $t['giorno'] >= 1;
            $giorno = $giornoValido ? (int) $t['giorno'] : 0;
            if (!$giornoValido) {
                $errori[] = $prefisso . 'inserisci un numero di giorno valido (almeno 1).';
            } elseif ($durataGiorni !== null && $giorno > $durataGiorni) {
                $errori[] = $prefisso . 'il giorno indicato (' . $giorno . ') supera la durata del viaggio ('
                    . formattaPlurale($durataGiorni, 'giorno', 'giorni') . ').';
            }

            if (!isset($mappaTipi[$t['tipo']])) {
                $errori[] = $prefisso . 'seleziona un tipo di tappa valido.';
                $ambito = '';
                $tipologiaTappa = '';
            } else {
                $ambito = $mappaTipi[$t['tipo']]['ambito'];
                $tipologiaTappa = $mappaTipi[$t['tipo']]['tipologia'];
                if ($ambito === 'alloggio' && $giorno > 0) {
                    if (isset($alloggiPerGiorno[$giorno])) {
                        $errori[] = $prefisso . 'puoi inserire al massimo un alloggio per il giorno ' . $giorno . '.';
                    } else {
                        $alloggiPerGiorno[$giorno] = true;
                    }
                }
            }

            if ($t['nome'] === '') {
                $errori[] = $prefisso . 'inserisci il nome della tappa.';
            } elseif (mb_strlen($t['nome'], 'UTF-8') > 100) {
                $errori[] = $prefisso . 'il nome può contenere al massimo 100 caratteri.';
            }

            if ($t['localita'] === '') {
                $errori[] = $prefisso . 'inserisci la città o zona.';
            } elseif (mb_strlen($t['localita'], 'UTF-8') > 100) {
                $errori[] = $prefisso . 'la città o zona può contenere al massimo 100 caratteri.';
            }

            if ($t['descrizione'] === '') {
                $errori[] = $prefisso . 'inserisci una descrizione.';
            } elseif (mb_strlen($t['descrizione'], 'UTF-8') > 2000) {
                $errori[] = $prefisso . 'la descrizione può contenere al massimo 2000 caratteri.';
            }

            $voto = ctype_digit($t['voto']) ? (int) $t['voto'] : 0;
            if ($voto < 1 || $voto > 5) {
                $errori[] = $prefisso . 'il voto deve essere un numero intero da 1 a 5.';
            }

            $costoNormalizzato = str_replace(',', '.', $t['costo']);
            $costoValore = is_numeric($costoNormalizzato) ? (float) $costoNormalizzato : -1.0;
            if ($t['costo'] === '' || $costoValore < 0 || $costoValore > 999999) {
                $errori[] = $prefisso . 'inserisci un costo valido compreso tra 0 e 999999 euro.';
            }

            $durataVisita = null;
            $consiglioVisita = null;
            if ($ambito === 'visita') {
                $durataNorm = str_replace(',', '.', $t['durata']);
                $durataVal = is_numeric($durataNorm) ? (float) $durataNorm : 0.0;
                if ($t['durata'] === '' || $durataVal < 0.5 || $durataVal > 48) {
                    $errori[] = $prefisso . 'per le visite inserisci una durata tra 0,5 e 48 ore.';
                } else {
                    $durataVisita = $durataVal;
                }

                if ($t['consiglio'] === '') {
                    $errori[] = $prefisso . 'per le visite inserisci un consiglio pratico.';
                } elseif (mb_strlen($t['consiglio'], 'UTF-8') > 300) {
                    $errori[] = $prefisso . 'il consiglio pratico può contenere al massimo 300 caratteri.';
                } else {
                    $consiglioVisita = $t['consiglio'];
                }
            }

            $tappePronte[] = [
                'giorno' => $giorno,
                'ambito' => $ambito,
                'tipologia' => $tipologiaTappa,
                'nome' => $t['nome'],
                'localita' => $t['localita'],
                'descrizione' => $t['descrizione'],
                'voto' => $voto,
                'costo' => $costoValore,
                'durata' => $durataVisita,
                'consiglio' => $consiglioVisita,
            ];
        }

        // Salvataggio atomico su database se non ci sono errori.
        if (empty($errori)) {
            $idNuovoViaggio = 0;
            try {
                $connessione->begin_transaction();

                $sqlViaggio = 'INSERT INTO viaggio '
                    . '(id_utente, id_tipologia, id_paese, titolo, sintesi, racconto, '
                    . 'data_inizio, data_fine, budget_totale, stato, data_pubblicazione) '
                    . "VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'in attesa', CURDATE())";
                $stmtViaggio = $connessione->prepare($sqlViaggio);
                $stmtViaggio->bind_param(
                    'iiisssssd',
                    $utente['id_utente'],
                    $idTipologia,
                    $idPaese,
                    $datiViaggio['titolo'],
                    $datiViaggio['sintesi'],
                    $datiViaggio['racconto'],
                    $datiViaggio['inizio'],
                    $datiViaggio['fine'],
                    $budgetValore
                );
                $stmtViaggio->execute();
                $idNuovoViaggio = (int) $connessione->insert_id;
                $stmtViaggio->close();

                $sqlTappa = 'INSERT INTO tappa '
                    . '(id_viaggio, numero_giorno, odg, ambito, tipologia, nome, `località`, descrizione, voto, costo) '
                    . 'VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
                $stmtTappa = $connessione->prepare($sqlTappa);

                $sqlVisita = 'INSERT INTO visita (id_tappa, durata_ore, consiglio_pratico) VALUES (?, ?, ?)';
                $stmtVisita = $connessione->prepare($sqlVisita);

                $contatoreGiorno = [];
                foreach ($tappePronte as $tp) {
                    $g = $tp['giorno'];
                    $contatoreGiorno[$g] = ($contatoreGiorno[$g] ?? 0) + 1;
                    $odg = $contatoreGiorno[$g];

                    $stmtTappa->bind_param(
                        'iiisssssid',
                        $idNuovoViaggio,
                        $g,
                        $odg,
                        $tp['ambito'],
                        $tp['tipologia'],
                        $tp['nome'],
                        $tp['localita'],
                        $tp['descrizione'],
                        $tp['voto'],
                        $tp['costo']
                    );
                    $stmtTappa->execute();
                    $idNuovaTappa = (int) $connessione->insert_id;

                    if ($tp['ambito'] === 'visita') {
                        $durataOre = (float) $tp['durata'];
                        $consiglio = $tp['consiglio'];
                        $stmtVisita->bind_param('ids', $idNuovaTappa, $durataOre, $consiglio);
                        $stmtVisita->execute();
                    }
                }

                $stmtTappa->close();
                $stmtVisita->close();
                $connessione->commit();
                $connessione->close();

                header('Location: itinerari.php?id=' . $idNuovoViaggio);
                exit;
            } catch (Throwable $e) {
                try {
                    $connessione->rollback();
                } catch (Throwable $rollbackErr) {
                    error_log('MiVago - errore rollback nuovoViaggio: ' . $rollbackErr->getMessage());
                }
                error_log('MiVago - errore salvataggio nuovo viaggio: ' . $e->getMessage());
                $errori[] = 'Si è verificato un errore durante il salvataggio del viaggio. Riprova.';
            }
        }
    }
}

if ($connessione !== null) {
    $connessione->close();
}

$template = file_get_contents(__DIR__ . '/pagine-secondarie/condividi-viaggio/nuovo-viaggio.html');
if ($template === false) {
    http_response_code(500);
    echo 'Errore interno nel caricamento del template.';
    exit;
}

// Estrazione del blocco ripetibile <!--TAPPA--> ... <!--/TAPPA-->.
$patternTappa = '/<!--TAPPA-->(.*?)<!--\/TAPPA-->/s';
if (!preg_match($patternTappa, $template, $matchTappa)) {
    http_response_code(500);
    echo 'Template tappe non valido.';
    exit;
}
$templateTappa = $matchTappa[1];

$blocchiTappe = [];
foreach ($tappeForm as $indice => $t) {
    $blocchiTappe[] = str_replace(
        [
            '{{N}}',
            '{{I}}',
            '{{V_GIORNO}}',
            '{{TIPI}}',
            '{{V_NOME}}',
            '{{V_LOCALITA}}',
            '{{V_DESCRIZIONE}}',
            '{{V_VOTO}}',
            '{{V_COSTO}}',
            '{{V_DURATA}}',
            '{{V_CONSIGLIO}}',
        ],
        [
            (string) ($indice + 1),
            (string) $indice,
            escapeHtml($t['giorno']),
            renderizzaOpzioniTipiTappa($t['tipo']),
            escapeHtml($t['nome']),
            escapeHtml($t['localita']),
            escapeHtml($t['descrizione']),
            escapeHtml($t['voto']),
            escapeHtml($t['costo']),
            escapeHtml($t['durata']),
            escapeHtml($t['consiglio']),
        ],
        $templateTappa
    );
}

$pagina = preg_replace($patternTappa, implode("\n", $blocchiTappe), $template, 1) ?? $template;

// Costruzione <option> per paesi e tipologie di viaggio.
$opzioniPaesi = ['<option value="">Seleziona un paese</option>'];
foreach ($paesiPerContinente as $continente => $elenco) {
    $opzioniPaesi[] = '<optgroup label="' . escapeHtml($continente) . '">';
    foreach ($elenco as $p) {
        $sel = ((string) $p['id'] === $datiViaggio['paese']) ? ' selected="selected"' : '';
        $opzioniPaesi[] = '<option value="' . $p['id'] . '"' . $sel . '>' . escapeHtml($p['nome']) . '</option>';
    }
    $opzioniPaesi[] = '</optgroup>';
}

$opzioniTipologie = ['<option value="">Seleziona una tipologia</option>'];
foreach ($tipologie as $tv) {
    $sel = ((string) $tv['id'] === $datiViaggio['tipologia']) ? ' selected="selected"' : '';
    $lingua = linguaTermine($tv['nome']);
    $langAttr = $lingua !== null ? ' lang="' . escapeHtml($lingua) . '"' : '';
    $opzioniTipologie[] = '<option value="' . $tv['id'] . '"' . $langAttr . $sel . '>' . escapeHtml($tv['nome']) . '</option>';
}

// Messaggio di errore accessibile (se presenti errori).
$messaggioHtml = '';
if (!empty($errori)) {
    $vociErrori = [];
    foreach ($errori as $err) {
        $vociErrori[] = '<li>' . escapeHtml($err) . '</li>';
    }
    $messaggioHtml = '<div class="errore" role="alert"><p>Controlla i seguenti errori:</p><ul>'
        . implode('', $vociErrori)
        . '</ul></div>';
}

$header = renderizzaHeader('nuovoViaggio', [
    ['etichetta' => 'Home', 'url' => 'index.php', 'lang' => 'en'],
    ['etichetta' => 'Condividi Viaggio'],
]);
$footer = renderizzaFooter();

echo str_replace(
    [
        '{{HEADER}}',
        '{{MESSAGGIO}}',
        '{{TITOLO}}',
        '{{PAESI}}',
        '{{TIPOLOGIE}}',
        '{{INIZIO}}',
        '{{FINE}}',
        '{{BUDGET}}',
        '{{SINTESI}}',
        '{{RACCONTO}}',
        '{{FOOTER}}',
    ],
    [
        $header,
        $messaggioHtml,
        escapeHtml($datiViaggio['titolo']),
        implode("\n", $opzioniPaesi),
        implode("\n", $opzioniTipologie),
        escapeHtml($datiViaggio['inizio']),
        escapeHtml($datiViaggio['fine']),
        escapeHtml($datiViaggio['budget']),
        escapeHtml($datiViaggio['sintesi']),
        escapeHtml($datiViaggio['racconto']),
        $footer,
    ],
    $pagina
);
