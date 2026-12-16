<?php
require 'config.php';

// se già loggato, torna al feed
if (isset($_SESSION['utente_id'])) {
    header('Location: index.php');
    exit;
}

$messaggio = '';
$errore = false;

// gestione invio del form di registrazione con metodo POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confermaPassword = $_POST['conferma_password'] ?? '';

    // validazione dei campi del form
    if ($username === '' || $password === '' || $confermaPassword === '') {
        $messaggio = 'Compila tutti i campi.';
        $errore = true;
    } elseif ($password !== $confermaPassword) {
        $messaggio = 'Le password non coincidono.';
        $errore = true;
    } elseif (strlen($password) < 4) {
        $messaggio = 'La password deve contenere almeno 4 caratteri.';
        $errore = true;
    } else {
        // verifica che username non esista già
        $controllo = $connessione->prepare('SELECT id FROM utenti WHERE username = :username');
        $controllo->execute([':username' => $username]);

        // fetch() restituisce una riga se l'utente esiste già, altrimenti false
        if ($controllo->fetch()) {
            $messaggio = 'Questo nome utente è già stato scelto.';
            $errore = true;
        } else {

            // Modulo 6: trasforma la password in chiaro in un hash crittografico sicuro prima di salvarla
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // inserisce il nuovo utente nel database
            $istruzione = $connessione->prepare(
                'INSERT INTO utenti (username, password_hash) VALUES (:username, :password_hash)'
            );
            $istruzione->execute([
                ':username' => $username,
                ':password_hash' => $hash,
            ]);

            // reindirizza alla pagina di login con parametro GET per mostrare messaggio di registrazione completata
            header('Location: login.php?registrato=1');
            exit;
        }
    }
}

require 'header.php';
?>

<!--
    STRUTTURA INTERFACCIA HTML DELLA REGISTRAZIONE
-->
    
<div class="header-feed">
    <h1>Registrati a r/FortniteCommunity</h1>
</div>

<div class="form-card">
    <?php if ($messaggio): ?>
        <div class="messaggio <?= $errore ? 'errore' : '' ?>"><?= htmlspecialchars($messaggio) ?></div>
    <?php endif; ?>

    <form method="post" action="registrazione.php">
        <label for="username">Nome utente (univoco)</label>
        <input type="text" id="username" name="username" maxlength="50" placeholder="Scegli il tuo username" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Inserisci una password" required>

        <label for="conferma_password">Conferma Password</label>
        <input type="password" id="conferma_password" name="conferma_password" placeholder="Ripeti la password" required>

        <div class="form-footer">
            <button type="submit" class="pulsante">Crea Account</button>
            <a href="login.php" class="pulsante secondario">Hai già un account? Accedi</a>
        </div>
    </form>
</div>

<?php require 'footer.php'; ?>