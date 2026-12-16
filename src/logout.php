<?php
require 'config.php';

$_SESSION = []; // svuota l'array associativo $_SESSION per eliminare tutte le variabili di sessione
session_destroy();

header('Location: index.php'); // reindirizza alla pagina principale del feed
exit;