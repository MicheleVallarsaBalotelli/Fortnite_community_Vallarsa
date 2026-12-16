<?php
// legge le variabili d'ambiente passate da compose.yaml
$host = getenv('MYSQL_HOST') ?: 'db'; // direttamnete all'else
$nomeDb = getenv('MYSQL_DATABASE');
$utente = getenv('MYSQL_USER');
$password = getenv('MYSQL_PASSWORD');

try {
    $connessione = new PDO(
        "mysql:host=$host;dbname=$nomeDb;charset=utf8mb4",
        $utente,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Errore di connessione al database: ' . $e->getMessage());
}

// controlla se l'utente è autenticato, in caso contrario reindirizza al login
function richiediLogin(): void
{
    if (!isset($_SESSION['utente_id'])) {
        header('Location: login.php');
        exit;
    }
}