<?php
require 'config.php';

// se l'utente ha già una sessione attiva, lo reindirizza direttamente al feed
if (isset($_SESSION['utente_id'])) {
    header('Location: index.php');
    exit;
}

$messaggio = '';
$errore = false;

// controlla parametro GET =1 (da registrazione.php) per mostrare messaggio di registrazione completata
if (isset($_GET['registrato'])) {
    $messaggio = 'Registrazione completata! Ora puoi effettuare il login.';
}

// gestione invio del form di login con metodo POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $messaggio = 'Inserisci username e password.';
        $errore = true;
    } else {
        // Prepara la query per selezionare l'utente dal database
        $istruzione = $connessione->prepare('SELECT id, username, password_hash FROM utenti WHERE username = :username');
        $istruzione->execute([':username' => $username]);
        $utenteTrovato = $istruzione->fetch(); // fetch() pesca i dati del risultato della query dal db (per portarli in php)

        // confronta la password in chiaro inserita con l'hash salvato nel db tramite password_verify()
        if ($utenteTrovato && password_verify($password, $utenteTrovato['password_hash'])) {
            // salva per mantenere la sessione attiva l'id e lo username dell'utente loggato
            $_SESSION['utente_id'] = (int) $utenteTrovato['id'];
            $_SESSION['username'] = $utenteTrovato['username'];

            // scrittura dei dati di sessione su disco e reindirizzamento alla pagina principale del feed
            session_write_close();
            header('Location: index.php');
            exit;
        } else {
            $messaggio = 'Credenziali non valide.';
            $errore = true;
        }
    }
}

require 'header.php';
?>


<!--
    INTERFACCIA HTML DEL LOGIN (Modulo 5)
-->

<div class="header-feed">
    <h1>Accedi a r/FortniteCommunity</h1>
</div>

<div class="form-card">
    <?php if ($messaggio): ?>
        <div class="messaggio <?= $errore ? 'errore' : '' ?>"><?= htmlspecialchars($messaggio) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php">
        <label for="username">Nome utente</label>
        <input type="text" id="username" name="username" placeholder="Il tuo username" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="La tua password" required>

        <div class="form-footer">
            <button type="submit" class="pulsante">Accedi</button>
            <a href="registrazione.php" class="pulsante secondario">Non hai un account? Registrati</a>
        </div>
    </form>
</div>

<?php require 'footer.php'; ?>