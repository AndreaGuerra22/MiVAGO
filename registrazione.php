<?php
declare(strict_types=1);

/**
 * Pagina di registrazione per nuovi utenti (registrazione.php).
 * - Se l'utente è già autenticato, reindirizza alla pagina richiesta o alla home.
 * - Valida lato server username, password e conferma secondo le stesse regole di registrazione.js.
 * - Verifica l'unicità dello username, salva l'hash con password_hash() e ruolo fisso 'user'.
 * - Effettua l'accesso automatico con rigenerazione della sessione e redirect PRG.
 */

require_once __DIR__ . '/connessione.php';
require_once __DIR__ . '/includes/funzioni.php';

avviaSessione();

// Se l'utente è già autenticato, reindirizza direttamente.
if (utenteAutenticato() !== null) {
    $destinazione = 'index.php';
    if (
        isset($_SESSION['redirect_dopo_login'])
        && is_string($_SESSION['redirect_dopo_login'])
        && in_array($_SESSION['redirect_dopo_login'], PAGINE_RITORNO_CONSENTITE, true)
    ) {
        $destinazione = $_SESSION['redirect_dopo_login'];
        unset($_SESSION['redirect_dopo_login']);
    }
    if ($connessione !== null) {
        $connessione->close();
    }
    header('Location: ' . $destinazione);
    exit;
}

$usernameInserito = '';
$erroreGenerale = '';
$erroreUsername = '';
$errorePassword = '';
$erroreConferma = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInserito = isset($_POST['username']) && is_string($_POST['username'])
        ? trim($_POST['username'])
        : '';
    $passwordInserita = isset($_POST['password']) && is_string($_POST['password'])
        ? $_POST['password']
        : '';
    $confermaInserita = isset($_POST['conferma']) && is_string($_POST['conferma'])
        ? $_POST['conferma']
        : '';

    // Validazione username (3-50 caratteri ASCII: lettere, numeri, punto, trattino, underscore).
    if (!preg_match('/^[A-Za-z0-9_.\-]{3,50}$/', $usernameInserito)) {
        $erroreUsername = 'Il nome utente deve avere da 3 a 50 caratteri: lettere senza accenti, numeri, punto, trattino o trattino basso.';
    }

    // Validazione password (almeno 8 caratteri, massimo 72 byte per compatibilità bcrypt).
    if (mb_strlen($passwordInserita, 'UTF-8') < 8) {
        $errorePassword = 'La password deve avere almeno 8 caratteri.';
    } elseif (strlen($passwordInserita) > 72) {
        $errorePassword = 'La password può contenere al massimo 72 caratteri.';
    }

    // Validazione conferma password.
    if ($confermaInserita === '' || $confermaInserita !== $passwordInserita) {
        $erroreConferma = 'Le due password devono essere uguali.';
    }

    $erroriCampi = array_filter([$erroreUsername, $errorePassword, $erroreConferma], static fn (string $e): bool => $e !== '');

    if (!empty($erroriCampi)) {
        $erroreGenerale = 'Controlla i campi segnalati: ' . count($erroriCampi) . '.';
    } elseif ($connessione === null) {
        error_log('MiVago - connessione al database fallita in registrazione.php: ' . $erroreConnessione);
        $erroreGenerale = 'Servizio temporaneamente non disponibile. Riprova tra qualche minuto.';
    } else {
        try {
            // Verifica unicità dello username.
            $stmtCheck = $connessione->prepare('SELECT 1 FROM utente WHERE username = ? LIMIT 1');
            $stmtCheck->bind_param('s', $usernameInserito);
            $stmtCheck->execute();
            $resCheck = $stmtCheck->get_result();
            $esiste = $resCheck !== false && $resCheck->fetch_row() !== null;
            $stmtCheck->close();

            if ($esiste) {
                $erroreUsername = 'Questo nome utente è già in uso. Scegline un altro.';
                $erroreGenerale = 'Controlla i campi segnalati: 1.';
            } else {
                $passwordHash = password_hash($passwordInserita, PASSWORD_DEFAULT);
                $sqlInsert = "INSERT INTO utente (username, password_hash, ruolo, data_registrazione) VALUES (?, ?, 'user', CURDATE())";
                $stmtInsert = $connessione->prepare($sqlInsert);
                $stmtInsert->bind_param('ss', $usernameInserito, $passwordHash);
                $stmtInsert->execute();
                $idNuovoUtente = (int) $connessione->insert_id;
                $stmtInsert->close();

                // Accesso automatico post-registrazione con rigenerazione sessione.
                session_regenerate_id(true);
                $_SESSION['id_utente'] = $idNuovoUtente;
                $_SESSION['username'] = $usernameInserito;
                $_SESSION['ruolo'] = 'user';

                $destinazione = 'index.php';
                if (
                    isset($_SESSION['redirect_dopo_login'])
                    && is_string($_SESSION['redirect_dopo_login'])
                    && in_array($_SESSION['redirect_dopo_login'], PAGINE_RITORNO_CONSENTITE, true)
                ) {
                    $destinazione = $_SESSION['redirect_dopo_login'];
                    unset($_SESSION['redirect_dopo_login']);
                }

                $connessione->close();
                header('Location: ' . $destinazione);
                exit;
            }
        } catch (mysqli_sql_exception $e) {
            if ((int) $e->getCode() === 1062) {
                $erroreUsername = 'Questo nome utente è già in uso. Scegline un altro.';
                $erroreGenerale = 'Controlla i campi segnalati: 1.';
            } else {
                error_log('MiVago - errore DB in registrazione.php: ' . $e->getMessage());
                $erroreGenerale = 'Si è verificato un errore durante la registrazione. Riprova.';
            }
        } catch (Throwable $e) {
            error_log('MiVago - errore in registrazione.php: ' . $e->getMessage());
            $erroreGenerale = 'Si è verificato un errore durante la registrazione. Riprova.';
        }
    }
}

if ($connessione !== null) {
    $connessione->close();
}

$template = file_get_contents(__DIR__ . '/registrazione.html');
if ($template === false) {
    http_response_code(500);
    echo 'Errore interno nel caricamento del template.';
    exit;
}

$header = renderizzaHeader('registrazione', [
    ['etichetta' => 'Home', 'url' => 'index.php', 'lang' => 'en'],
    ['etichetta' => 'Registrati'],
]);
$footer = renderizzaFooter();

echo str_replace(
    [
        '{{HEADER}}',
        '[errore]',
        '[username]',
        '[errore-username]',
        '[errore-password]',
        '[errore-conferma]',
        '{{FOOTER}}',
    ],
    [
        $header,
        escapeHtml($erroreGenerale),
        escapeHtml($usernameInserito),
        escapeHtml($erroreUsername),
        escapeHtml($errorePassword),
        escapeHtml($erroreConferma),
        $footer,
    ],
    $template
);
