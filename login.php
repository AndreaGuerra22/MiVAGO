<?php
declare(strict_types=1);

/**
 * Pagina di autenticazione unica per utenti registrati e amministratori (login.php).
 * Verifica le credenziali contro la tabella `utente` usando password_verify(),
 * rigenera l'identificativo di sessione e reindirizza alla pagina richiesta.
 */

require_once __DIR__ . '/connessione.php';
require_once __DIR__ . '/includes/funzioni.php';

avviaSessione();

// Se l'utente è già autenticato, reindirizza direttamente alla destinazione o alla home.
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
$erroreHtml = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInserito = isset($_POST['username']) && is_string($_POST['username'])
        ? trim($_POST['username'])
        : '';
    $passwordInserita = isset($_POST['password']) && is_string($_POST['password'])
        ? $_POST['password']
        : '';

    if ($usernameInserito === '' || $passwordInserita === '') {
        $erroreHtml = '<p id="errore-login" class="errore" role="alert">Inserisci nome utente e password.</p>';
    } elseif ($connessione === null) {
        error_log('MiVago - connessione al database fallita in login.php: ' . $erroreConnessione);
        $erroreHtml = '<p id="errore-login" class="errore" role="alert">Servizio temporaneamente non disponibile. Riprova tra qualche minuto.</p>';
    } else {
        try {
            $sql = 'SELECT id_utente, username, password_hash, ruolo FROM utente WHERE username = ? LIMIT 1';
            $stmt = $connessione->prepare($sql);
            $stmt->bind_param('s', $usernameInserito);
            $stmt->execute();
            $res = $stmt->get_result();
            $utente = $res ? $res->fetch_assoc() : null;
            $stmt->close();

            if ($utente !== null && password_verify($passwordInserita, (string) $utente['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['id_utente'] = (int) $utente['id_utente'];
                $_SESSION['username'] = (string) $utente['username'];
                $_SESSION['ruolo'] = (string) $utente['ruolo'];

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

            $erroreHtml = '<p id="errore-login" class="errore" role="alert">Nome utente o password non corretti.</p>';
        } catch (Throwable $e) {
            error_log('MiVago - errore query login: ' . $e->getMessage());
            $erroreHtml = '<p id="errore-login" class="errore" role="alert">Si è verificato un errore durante l’accesso. Riprova.</p>';
        }
    }
}

if ($connessione !== null) {
    $connessione->close();
}

$template = file_get_contents(__DIR__ . '/login.html');
if ($template === false) {
    http_response_code(500);
    echo 'Errore interno nel caricamento del template.';
    exit;
}

$header = renderizzaHeader('login', [
    ['etichetta' => 'Home', 'url' => 'index.php', 'lang' => 'en'],
    ['etichetta' => 'Login', 'lang' => 'en'],
]);
$footer = renderizzaFooter();

echo str_replace(
    ['{{HEADER}}', '[errore]', '[username]', '{{FOOTER}}'],
    [$header, $erroreHtml, escapeHtml($usernameInserito), $footer],
    $template
);
