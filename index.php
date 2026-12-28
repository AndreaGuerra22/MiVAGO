<?php
declare(strict_types=1);

/**
 * Home page (index.php): popola dinamicamente le cinque sezioni di index.html
 * con gli itinerari "verificato" presenti nel database.
 */

require_once __DIR__ . '/connessione.php';
require_once __DIR__ . '/includes/funzioni.php';

/**
 * Esegue una query sui viaggi verificati e restituisce l'elenco delle righe trovate.
 *
 * @return array<int, array<string, mixed>>
 */
function caricaViaggiSezione(mysqli $connessione, string $whereExtra = '', string $orderExtra = '', int $limite = 3): array
{
    $sql = 'SELECT v.id_viaggio, v.titolo, v.data_inizio, v.data_fine, v.budget_totale, '
        . 'v.stato, v.data_pubblicazione, u.username, '
        . 'tv.nome AS tipologia_nome, p.nome AS paese_nome, c.nome AS continente_nome '
        . 'FROM viaggio v '
        . 'INNER JOIN utente u ON u.id_utente = v.id_utente '
        . 'INNER JOIN tipologia_viaggio tv ON tv.id_tipologia = v.id_tipologia '
        . 'INNER JOIN paese p ON p.id_paese = v.id_paese '
        . 'LEFT JOIN continente c ON c.id_continente = p.id_continente '
        . "WHERE v.stato = 'verificato' "
        . ($whereExtra !== '' ? 'AND ' . $whereExtra . ' ' : '')
        . 'ORDER BY ' . ($orderExtra !== '' ? $orderExtra . ', ' : '')
        . 'v.data_pubblicazione DESC, v.id_viaggio DESC '
        . 'LIMIT ?';

    $viaggi = [];
    $stmt = $connessione->prepare($sql);
    $stmt->bind_param('i', $limite);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res) {
        while ($riga = $res->fetch_assoc()) {
            $viaggi[] = $riga;
        }
    }
    $stmt->close();

    return $viaggi;
}

/**
 * Renderizza una griglia di card oppure un messaggio informativo se la sezione è vuota.
 *
 * @param array<int, array<string, mixed>> $viaggi
 * @param array<int, array<int, array<string, mixed>>> $tappePerViaggio
 */
function renderizzaSezioneHome(array $viaggi, array $tappePerViaggio): string
{
    if (empty($viaggi)) {
        return '                <p class="pannello">Nessun itinerario verificato ancora disponibile in questa categoria.</p>';
    }

    $cards = [];
    foreach ($viaggi as $v) {
        $id = (int) $v['id_viaggio'];
        $cards[] = renderizzaCardViaggio($v, $tappePerViaggio[$id] ?? [], false);
    }

    return "                <div class=\"trips-grid\">\n"
        . implode("\n", $cards) . "\n"
        . '                </div>';
}

$sezioni = [
    'ultimi' => [],
    'mare' => [],
    'cultura' => [],
    'coppia' => [],
    'economici' => [],
];
$tappePerViaggio = [];
$avvisoErrore = '';

if ($connessione === null) {
    error_log('MiVago - connessione al database fallita in index.php: ' . $erroreConnessione);
    $avvisoErrore = '            <p class="pannello" role="alert">Impossibile contattare il database in questo momento. Riprova tra qualche minuto.</p>';
} else {
    try {
        // 1. Ultimi itinerari verificati.
        $sezioni['ultimi'] = caricaViaggiSezione($connessione);

        // 2. Viaggi al mare: almeno una tappa "mare" (prima quelli con tutte le tappe "mare").
        $whereMare = "EXISTS (SELECT 1 FROM tappa t WHERE t.id_viaggio = v.id_viaggio AND t.tipologia = 'mare')";
        $orderMare = "(NOT EXISTS (SELECT 1 FROM tappa t WHERE t.id_viaggio = v.id_viaggio AND t.tipologia <> 'mare')) DESC";
        $sezioni['mare'] = caricaViaggiSezione($connessione, $whereMare, $orderMare);

        // 3. Viaggi culturali.
        $sezioni['cultura'] = caricaViaggiSezione($connessione, "tv.nome = 'Culturale'");

        // 4. Esperienze di coppia.
        $sezioni['coppia'] = caricaViaggiSezione($connessione, "tv.nome = 'Romantico'");

        // 5. Sotto i 50 euro.
        $sezioni['economici'] = caricaViaggiSezione($connessione, 'ROUND(v.budget_totale) <= 50');

        // Un'unica query per caricare le tappe di tutti i viaggi presenti in home.
        $tuttiIds = [];
        foreach ($sezioni as $lista) {
            foreach ($lista as $v) {
                $tuttiIds[] = (int) $v['id_viaggio'];
            }
        }
        $tappePerViaggio = caricaTappePerViaggi($connessione, $tuttiIds);
    } catch (Throwable $e) {
        error_log('MiVago - errore query home page: ' . $e->getMessage());
        $avvisoErrore = '            <p class="pannello" role="alert">Si è verificato un errore durante il caricamento degli itinerari.</p>';
    }

    $connessione->close();
}

$pagina = file_get_contents(__DIR__ . '/index.html');
$header = renderizzaHeader('home', [
    ['etichetta' => 'Home', 'lang' => 'en'],
]);
$footer = renderizzaFooter();

$pagina = str_replace(
    [
        '{{HEADER}}',
        '{{CTA_PUBBLICA}}',
        '{{AVVISO_ERRORE}}',
        '{{SEZIONE_ULTIMI}}',
        '{{SEZIONE_MARE}}',
        '{{SEZIONE_CULTURA}}',
        '{{SEZIONE_COPPIA}}',
        '{{SEZIONE_ECONOMICI}}',
        '{{FOOTER}}',
    ],
    [
        $header,
        renderizzaCtaPubblica(),
        $avvisoErrore,
        renderizzaSezioneHome($sezioni['ultimi'], $tappePerViaggio),
        renderizzaSezioneHome($sezioni['mare'], $tappePerViaggio),
        renderizzaSezioneHome($sezioni['cultura'], $tappePerViaggio),
        renderizzaSezioneHome($sezioni['coppia'], $tappePerViaggio),
        renderizzaSezioneHome($sezioni['economici'], $tappePerViaggio),
        $footer,
    ],
    (string) $pagina
);

echo $pagina;
