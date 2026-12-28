<?php
declare(strict_types=1);

/**
 * Termina la sessione dell'utente autenticato e reindirizza alla home page.
 */

require_once __DIR__ . '/includes/funzioni.php';

avviaSessione();

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        (bool) $params['secure'],
        (bool) $params['httponly']
    );
}

session_destroy();

header('Location: index.php');
exit;
