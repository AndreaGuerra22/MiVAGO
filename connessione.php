<?php
require_once __DIR__ . '/config/credenziali.php';

$connessione = null;
$erroreConnessione = '';

try {
    $connessione = new mysqli($host, $user, $password, $db);
    $connessione->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    $erroreConnessione = $e->getMessage();
}