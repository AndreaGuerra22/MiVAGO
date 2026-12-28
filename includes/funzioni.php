<?php
declare(strict_types=1);

/**
 * Funzioni comuni di utilità, sessione/autenticazione, formattazione,
 * componenti riusabili e composizione template per MiVago.
 */

/**
 * Vocabolario centralizzato di termini stranieri presenti nei domini del database
 * (tipologia_viaggio, tappa.tipologia), associati al relativo codice lingua BCP 47
 * per conformità WCAG 3.1.2 (corretta pronuncia sugli screen reader come NVDA).
 */
const TERMINI_STRANIERI = [
    'road trip' => 'en',
    'fast food' => 'en',
    'relax' => 'en',
    'b&b' => 'en',
    'low-budget' => 'en',
    'weekend' => 'en',
    'interrail' => 'en',
];

/**
 * Pagine interne consentite come destinazione di ritorno dopo il login (anti Open Redirect).
 */
const PAGINE_RITORNO_CONSENTITE = [
    'index.php',
    'itinerari.php',
    'nuovoViaggio.php',
    'areaPersonale.php',
];

/**
 * Avvia la sessione PHP con impostazioni cookie sicure se non è già attiva.
 */
function avviaSessione(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

/**
 * Restituisce i dati dell'utente autenticato nella sessione corrente, oppure null.
 *
 * @return array{id_utente: int, username: string, ruolo: string}|null
 */
function utenteAutenticato(): ?array
{
    avviaSessione();
    if (
        isset($_SESSION['id_utente'], $_SESSION['username'], $_SESSION['ruolo'])
        && is_int($_SESSION['id_utente'])
        && is_string($_SESSION['username'])
        && is_string($_SESSION['ruolo'])
    ) {
        return [
            'id_utente' => $_SESSION['id_utente'],
            'username' => $_SESSION['username'],
            'ruolo' => $_SESSION['ruolo'],
        ];
    }
    return null;
}

/**
 * Impone l'autenticazione sulla pagina corrente: se l'utente non è loggato,
 * memorizza la pagina richiesta in sessione e reindirizza a login.php.
 *
 * @return array{id_utente: int, username: string, ruolo: string}
 */
function richiediAutenticazione(string $paginaOrigine = ''): array
{
    $utente = utenteAutenticato();
    if ($utente !== null) {
        return $utente;
    }

    if ($paginaOrigine !== '' && in_array($paginaOrigine, PAGINE_RITORNO_CONSENTITE, true)) {
        $_SESSION['redirect_dopo_login'] = $paginaOrigine;
    }

    header('Location: login.php');
    exit;
}

/**
 * Esegue l'escape sicuro per l'inserimento di testo in HTML5 con sintassi XML.
 */
function escapeHtml(string $testo): string
{
    return htmlspecialchars($testo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Restituisce il codice lingua se il termine appartiene al vocabolario straniero,
 * oppure null se è in lingua italiana.
 */
function linguaTermine(string $testo): ?string
{
    $chiave = mb_strtolower(trim($testo), 'UTF-8');
    return TERMINI_STRANIERI[$chiave] ?? null;
}

/**
 * Restituisce il testo opportunamente escapato e, se presente nel vocabolario
 * dei termini stranieri, avvolto in <span lang="...">.
 */
function formattaVocabolo(string $testo): string
{
    $escaped = escapeHtml($testo);
    $lingua = linguaTermine($testo);
    if ($lingua !== null) {
        return '<span lang="' . escapeHtml($lingua) . '">' . $escaped . '</span>';
    }
    return $escaped;
}

/**
 * Converte una stringa (es. nome paese, continente, tipologia o titolo) in uno slug
 * ASCII minuscolo separato da trattini, utile per attributi data-*, valori dei filtri e URL.
 */
function creaSlug(string $testo): string
{
    $testo = mb_strtolower(trim($testo), 'UTF-8');
    $sostituzioni = [
        'à' => 'a', 'á' => 'a', 'â' => 'a', 'ä' => 'a',
        'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
        'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
        'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'ö' => 'o',
        'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u',
        'ç' => 'c', 'ñ' => 'n',
    ];
    $testo = strtr($testo, $sostituzioni);
    $testo = preg_replace('/[^a-z0-9]+/', '-', $testo) ?? '';
    return trim($testo, '-');
}

/**
 * Formatta un importo in euro come cifra intera con spazio non divisibile (XML-safe),
 * secondo le linee guida di accessibilità per la discalculia.
 */
function formattaEuro(float|int|string $importo): string
{
    $intero = (int) round((float) $importo);
    return $intero . '&#160;€';
}

/**
 * Formatta una durata in ore (supportando valori interi e decimali come 1,5 ore).
 */
function formattaOre(float|int|string $ore): string
{
    $valore = (float) $ore;
    if (abs($valore - round($valore)) < 0.001) {
        $intero = (int) round($valore);
        return formattaPlurale($intero, 'ora', 'ore');
    }
    $formattato = rtrim(rtrim(number_format($valore, 1, ',', ''), '0'), ',');
    return $formattato . ' ore';
}

/**
 * Converte una data ISO (YYYY-MM-DD) nel formato italiano GG/MM/AAAA.
 */
function formattaDataItaliana(string $dataIso): string
{
    $data = DateTimeImmutable::createFromFormat('Y-m-d', substr($dataIso, 0, 10));
    if ($data === false) {
        return escapeHtml($dataIso);
    }
    return $data->format('d/m/Y');
}

/**
 * Calcola la durata inclusiva in giorni tra data di inizio e data di fine (minimo 1).
 */
function calcolaDurataGiorni(string $dataInizio, string $dataFine): int
{
    $inizio = DateTimeImmutable::createFromFormat('Y-m-d', substr($dataInizio, 0, 10));
    $fine = DateTimeImmutable::createFromFormat('Y-m-d', substr($dataFine, 0, 10));
    if ($inizio === false || $fine === false) {
        return 1;
    }
    $differenza = (int) $inizio->diff($fine)->format('%r%a');
    return max(1, $differenza + 1);
}

/**
 * Restituisce la forma singolare/plurale per una quantità (es. "1 giorno", "4 giorni").
 */
function formattaPlurale(int $numero, string $singolare, string $plurale): string
{
    return $numero . ' ' . ($numero === 1 ? $singolare : $plurale);
}

/**
 * Carica in un'unica query preparata tutte le tappe di un insieme di viaggi,
 * indicizzate per id_viaggio e ordinate per giorno e ordine nel giorno.
 *
 * @param array<int, int> $idsViaggi
 * @return array<int, array<int, array<string, mixed>>>
 */
function caricaTappePerViaggi(mysqli $connessione, array $idsViaggi): array
{
    $idsUnici = array_values(array_unique(array_map('intval', $idsViaggi)));
    if (empty($idsUnici)) {
        return [];
    }

    $segnaposto = implode(',', array_fill(0, count($idsUnici), '?'));
    $sql = 'SELECT id_viaggio, numero_giorno, odg, nome, `località` AS localita '
        . 'FROM tappa '
        . 'WHERE id_viaggio IN (' . $segnaposto . ') '
        . 'ORDER BY id_viaggio ASC, numero_giorno ASC, odg ASC, id_tappa ASC';

    $tappePerViaggio = [];
    $stmt = $connessione->prepare($sql);
    $stmt->bind_param(str_repeat('i', count($idsUnici)), ...$idsUnici);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res) {
        while ($riga = $res->fetch_assoc()) {
            $tappePerViaggio[(int) $riga['id_viaggio']][] = $riga;
        }
    }
    $stmt->close();

    return $tappePerViaggio;
}

/**
 * Genera il markup HTML5+XML di una card itinerario (.trip-card),
 * condiviso tra home page (index.php) e catalogo filtrabile (itinerari.php).
 *
 * @param array<string, mixed> $viaggio Riga restituita dalla query su viaggio + join.
 * @param array<int, array<string, mixed>> $tappe Tappe ordinate del viaggio.
 * @param bool $perCatalogo Se true include id="viaggio-N" e gli attributi data-* usati da filtri.js.
 */
function renderizzaCardViaggio(array $viaggio, array $tappe, bool $perCatalogo = false): string
{
    $id = (int) $viaggio['id_viaggio'];
    $titolo = (string) $viaggio['titolo'];
    $titoloEsc = escapeHtml($titolo);
    $titoloSlug = creaSlug($titolo);
    $urlDettaglio = 'itinerari.php?id=' . $id . ($titoloSlug !== '' ? '&amp;titolo=' . escapeHtml($titoloSlug) : '');

    $durata = calcolaDurataGiorni((string) $viaggio['data_inizio'], (string) $viaggio['data_fine']);
    $durataTesto = formattaPlurale($durata, 'giorno', 'giorni');
    $budgetIntero = (int) round((float) $viaggio['budget_totale']);
    $budgetHtml = formattaEuro($viaggio['budget_totale']);

    $tipoNome = (string) $viaggio['tipologia_nome'];
    $paeseNome = (string) $viaggio['paese_nome'];
    $contNome = (string) ($viaggio['continente_nome'] ?? '');

    $isVerificato = ((string) $viaggio['stato'] === 'verificato');
    $badgeHtml = $isVerificato
        ? '<span class="badge-verificato">Verificato</span>'
        : '<span class="badge-attesa">Non verificato</span>';

    $destinazione = $contNome !== ''
        ? escapeHtml($contNome) . ' — ' . escapeHtml($paeseNome)
        : escapeHtml($paeseNome);

    $numeroTappe = count($tappe);
    $strutturaTesto = formattaPlurale($numeroTappe, 'tappa', 'tappe');

    if ($numeroTappe === 0) {
        $percorsoHtml = '                            <p>Nessuna tappa ancora inserita.</p>';
    } else {
        $vociTappe = [];
        foreach (array_slice($tappe, 0, 5) as $t) {
            $etichettaTappa = (string) $t['nome'];
            $loc = trim((string) $t['localita']);
            if ($loc !== '' && stripos($etichettaTappa, $loc) === false) {
                $etichettaTappa .= ' (' . $loc . ')';
            }
            $vociTappe[] = '                                <li>' . escapeHtml($etichettaTappa) . '</li>';
        }
        if ($numeroTappe > 5) {
            $rimanenti = $numeroTappe - 5;
            $vociTappe[] = '                                <li>e ' . escapeHtml(formattaPlurale($rimanenti, 'altra tappa', 'altre tappe')) . '</li>';
        }
        $percorsoHtml = "                            <ol class=\"trip-stops\">\n"
            . implode("\n", $vociTappe) . "\n"
            . '                            </ol>';
    }

    $autoreEsc = escapeHtml((string) $viaggio['username']);
    $dataPubIso = escapeHtml(substr((string) $viaggio['data_pubblicazione'], 0, 10));
    $dataPubIt = formattaDataItaliana((string) $viaggio['data_pubblicazione']);

    $attributiArticle = 'class="trip-card"';
    if ($perCatalogo) {
        $statoData = $isVerificato ? 'verificato' : 'non-verificato';
        $attributiArticle = 'id="viaggio-' . $id . '" class="trip-card"'
            . ' data-prezzo="' . $budgetIntero . '"'
            . ' data-tipo="' . escapeHtml(creaSlug($tipoNome)) . '"'
            . ' data-durata="' . $durata . '"'
            . ' data-continente="' . escapeHtml(creaSlug($contNome)) . '"'
            . ' data-paese="' . escapeHtml(creaSlug($paeseNome)) . '"'
            . ' data-stato="' . $statoData . '"';
    }

    $righe = [
        '                    <article ' . $attributiArticle . '>',
        '                        <div class="trip-card-top">',
        '                            <span class="trip-destination">' . $destinazione . '</span>',
        '                            ' . $badgeHtml,
        '                        </div>',
        '                        <h3><a href="' . $urlDettaglio . '">' . $titoloEsc . '</a></h3>',
        '                        <dl class="trip-specs">',
        '                            <div class="spec-item"><dt>Durata</dt><dd>' . escapeHtml($durataTesto) . '</dd></div>',
        '                            <div class="spec-item"><dt><span lang="en">Budget</span> a persona</dt><dd>' . $budgetHtml . '</dd></div>',
        '                            <div class="spec-item"><dt>Tipologia</dt><dd>' . formattaVocabolo($tipoNome) . '</dd></div>',
        '                            <div class="spec-item"><dt>Struttura</dt><dd>' . escapeHtml($strutturaTesto) . '</dd></div>',
        '                        </dl>',
        '                        <div class="trip-route">',
        '                            <p class="trip-route-title">Percorso</p>',
        $percorsoHtml,
        '                        </div>',
        '                        <div class="trip-card-footer">',
        '                            <p class="trip-meta">',
        '                                <span class="trip-author">Di ' . $autoreEsc . '</span>',
        '                                <time datetime="' . $dataPubIso . '">' . $dataPubIt . '</time>',
        '                            </p>',
        '                            <a href="' . $urlDettaglio . '" class="trip-link">Leggi tappe<span class="sr-only"> di ' . $titoloEsc . '</span></a>',
        '                        </div>',
        '                    </article>',
    ];

    return implode("\n", $righe);
}

/**
 * Compone il blocco <header> a partire da template/header.html adattando logo,
 * voce corrente del menu (senza link circolari), stato autenticazione e percorso breadcrumb.
 *
 * @param string $paginaCorrente Identificativo della pagina ('home', 'itinerari', 'dettaglio',
 *                               'nuovoViaggio', 'areaPersonale', 'chiSiamo', 'login', 'altro').
 * @param array<int, array{etichetta: string, url?: string, lang?: string}> $breadcrumb
 *                               Elementi del percorso; l'ultimo è sempre la pagina corrente.
 */
function renderizzaHeader(string $paginaCorrente, array $breadcrumb): string
{
    $templateHeader = file_get_contents(__DIR__ . '/../template/header.html');
    if ($templateHeader === false) {
        return '';
    }

    $utente = utenteAutenticato();

    // Logo: <div> in home (niente link circolare), <a> nelle altre pagine.
    $contenutoLogo = "                    <img src=\"materiale/images/logo.png\" alt=\"\" />\n"
        . "                    <div id=\"logo-text\">\n"
        . "                        <span id=\"logo-title\">MiVago</span>\n"
        . "                        <span id=\"slogan-ven\" lang=\"vec\">“Ti vien? Mi vago”</span>\n"
        . "                    </div>";

    if ($paginaCorrente === 'home') {
        $logoHtml = "                <div id=\"logo\">\n" . $contenutoLogo . "\n                </div>";
    } else {
        $logoHtml = "                <a href=\"index.php\" id=\"logo\">\n" . $contenutoLogo . "\n                </a>";
    }

    // Voci di navigazione principale (voce auth dinamica in base alla sessione).
    $vociMenu = [
        [
            'id' => 'home',
            'url' => 'index.php',
            'etichetta' => 'Home',
            'lang' => 'en',
            'classeLi' => '',
            'classeLink' => '',
            'srExtra' => '',
        ],
        [
            'id' => 'itinerari',
            'url' => 'itinerari.php',
            'etichetta' => 'Esplora Itinerari',
            'lang' => null,
            'classeLi' => '',
            'classeLink' => '',
            'srExtra' => '',
        ],
        [
            'id' => 'nuovoViaggio',
            'url' => 'nuovoViaggio.php',
            'etichetta' => 'Condividi Viaggio',
            'lang' => null,
            'classeLi' => '',
            'classeLink' => '',
            'srExtra' => '',
        ],
        [
            'id' => 'areaPersonale',
            'url' => 'areaPersonale.php',
            'etichetta' => 'I Miei Viaggi',
            'lang' => null,
            'classeLi' => '',
            'classeLink' => '',
            'srExtra' => '',
        ],
        [
            'id' => 'chiSiamo',
            'url' => 'pagine-secondarie/chiSiamo.html',
            'etichetta' => 'Chi Siamo',
            'lang' => null,
            'classeLi' => '',
            'classeLink' => '',
            'srExtra' => '',
        ],
    ];

    if ($utente !== null) {
        $vociMenu[] = [
            'id' => 'logout',
            'url' => 'logout.php',
            'etichetta' => 'Esci',
            'lang' => null,
            'classeLi' => 'nav-auth',
            'classeLink' => 'btn-login',
            'srExtra' => ' (' . $utente['username'] . ')',
        ];
    } else {
        $vociMenu[] = [
            'id' => 'login',
            'url' => 'login.php',
            'etichetta' => 'Login',
            'lang' => 'en',
            'classeLi' => 'nav-auth',
            'classeLink' => 'btn-login',
            'srExtra' => '',
        ];
    }

    $righeMenu = [];
    foreach ($vociMenu as $voce) {
        $testo = escapeHtml($voce['etichetta']);
        $attributoLang = $voce['lang'] !== null ? ' lang="' . escapeHtml($voce['lang']) . '"' : '';
        $attributoClasseLi = $voce['classeLi'] !== '' ? ' class="' . escapeHtml($voce['classeLi']) . '"' : '';

        if ($voce['id'] === $paginaCorrente) {
            $righeMenu[] = '                    <li id="currentLink"' . $attributoClasseLi . '>'
                . '<span' . $attributoLang . ' aria-current="page">' . $testo . '</span></li>';
        } else {
            $contenutoLink = $voce['lang'] !== null
                ? '<span' . $attributoLang . '>' . $testo . '</span>'
                : $testo;
            if ($voce['srExtra'] !== '') {
                $contenutoLink .= '<span class="sr-only">' . escapeHtml($voce['srExtra']) . '</span>';
            }
            $attributoClasseLink = $voce['classeLink'] !== '' ? ' class="' . escapeHtml($voce['classeLink']) . '"' : '';
            $righeMenu[] = '                    <li' . $attributoClasseLi . '>'
                . '<a href="' . escapeHtml($voce['url']) . '"' . $attributoClasseLink . '>'
                . $contenutoLink . '</a></li>';
        }
    }

    // Percorso breadcrumb (l'ultimo elemento non è mai un link circolare).
    $righeBreadcrumb = [];
    $totaleBreadcrumb = count($breadcrumb);
    foreach ($breadcrumb as $indice => $voce) {
        $testo = escapeHtml($voce['etichetta']);
        $attributoLang = isset($voce['lang']) && $voce['lang'] !== ''
            ? ' lang="' . escapeHtml($voce['lang']) . '"'
            : '';
        $isUltimo = ($indice === $totaleBreadcrumb - 1);

        if ($isUltimo || !isset($voce['url']) || $voce['url'] === '') {
            $righeBreadcrumb[] = '                        <li><span' . $attributoLang . ' aria-current="page">'
                . $testo . '</span></li>';
        } else {
            $contenutoLink = $attributoLang !== ''
                ? '<span' . $attributoLang . '>' . $testo . '</span>'
                : $testo;
            $righeBreadcrumb[] = '                        <li><a href="' . escapeHtml($voce['url']) . '">'
                . $contenutoLink . '</a></li>';
        }
    }

    return str_replace(
        ['{{LOGO}}', '{{MENU_VOCI}}', '{{BREADCRUMB}}'],
        [$logoHtml, implode("\n", $righeMenu), implode("\n", $righeBreadcrumb)],
        $templateHeader
    );
}

/**
 * Restituisce il pulsante CTA per pubblicare un diario, adattato allo stato di login.
 */
function renderizzaCtaPubblica(): string
{
    if (utenteAutenticato() !== null) {
        return '<a href="nuovoViaggio.php" class="btn-secondary">Pubblica un nuovo diario</a>';
    }
    return '<a href="login.php" class="btn-secondary">Accedi per pubblicare il tuo diario</a>';
}

/**
 * Restituisce il blocco <footer> da template/footer.html.
 */
function renderizzaFooter(): string
{
    $templateFooter = file_get_contents(__DIR__ . '/../template/footer.html');
    return $templateFooter !== false ? $templateFooter : '';
}
