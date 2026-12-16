<?php
// imposta la cartella /tmp del container per salvare i file di sessione su Docker
ini_set('session.save_path', '/tmp'); 

// attiva sessione solo se non è già attiva
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// recupera credenziali db da .yaml
$host = getenv('MYSQL_HOST') ?: 'db'; // valore di default db se la variabile non è impostata
$nomeDb = getenv('MYSQL_DATABASE');
$utente = getenv('MYSQL_USER');
$password = getenv('MYSQL_PASSWORD');

try {
    // crea l'oggetto PDO per connettersi a MySQL usando charset utf8mb4 (supporta accenti ed emoji)
    $connessione = new PDO(
        "mysql:host=$host;dbname=$nomeDb;charset=utf8mb4",
        $utente,
        $password,
        [
            // eccezione (PDOException) in caso di errore SQL
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            // imposta array associativi come formato predefinito per i risultati delle query
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Errore di connessione al database: ' . $e->getMessage());
}

// controlla se l'utente è autenticato; in caso contrario reindirizza al login
function richiediLogin(): void
{
    if (!isset($_SESSION['utente_id'])) {
        header('Location: login.php');
        exit;
    }
}