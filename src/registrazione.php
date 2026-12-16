<?php
require 'config.php';

// Se già loggato, torna al feed
if (isset($_SESSION['utente_id'])) {
    header('Location: index.php');
    exit;
}

$messaggio = '';
$errore = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confermaPassword = $_POST['conferma_password'] ?? '';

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
        // Verifica che lo username non esista già
        $controllo = $connessione->prepare('SELECT id FROM utenti WHERE username = :username');
        $controllo->execute([':username' => $username]);

        if ($controllo->fetch()) {
            $messaggio = 'Questo nome utente è già stato scelto.';
            $errore = true;
        } else {
            // Modulo 6: hashing sicuro con PASSWORD_DEFAULT
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $istruzione = $connessione->prepare(
                'INSERT INTO utenti (username, password_hash) VALUES (:username, :password_hash)'
            );
            $istruzione->execute([
                ':username' => $username,
                ':password_hash' => $hash,
            ]);

            header('Location: login.php?registrato=1');
            exit;
        }
    }
}

require 'header.php';
?>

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