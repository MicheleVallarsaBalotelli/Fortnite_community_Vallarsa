<?php
require 'config.php';

// Se già loggato, torna al feed
if (isset($_SESSION['utente_id'])) {
    header('Location: index.php');
    exit;
}

$messaggio = '';
$errore = false;

if (isset($_GET['registrato'])) {
    $messaggio = 'Registrazione completata! Ora puoi effettuare il login.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $messaggio = 'Inserisci username e password.';
        $errore = true;
    } else {
        $istruzione = $connessione->prepare('SELECT id, username, password_hash FROM utenti WHERE username = :username');
        $istruzione->execute([':username' => $username]);
        $utenteTrovato = $istruzione->fetch();

        // Modulo 6: verifica tramite password_verify()
        if ($utenteTrovato && password_verify($password, $utenteTrovato['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['utente_id'] = (int) $utenteTrovato['id'];
            $_SESSION['username'] = $utenteTrovato['username'];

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