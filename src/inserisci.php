<?php
require 'config.php';
richiediLogin();
require 'Loadout.php';

// variabili per gestione errori e messaggi di conferma
$messaggio = '';
$errore = false;

// gestione della richiesta POST per inserire un nuovo loadout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // recupera i dati inviati dall'utente
    $nome = trim($_POST['nome'] ?? '');
    $armi = trim($_POST['armi'] ?? '');
    $strategia = trim($_POST['strategia'] ?? '');

    // controllo campi obbligatori 
    if ($nome === '' || $armi === '' || $strategia === '') {
        $messaggio = 'Compila tutti i campi prima di pubblicare.';
        $errore = true;
    } else {
        // crea un nuovo oggetto Loadout e lo associa all'id dell'utente loggato alla sessione
        $nuovoLoadout = new Loadout([
            'utente_id' => $_SESSION['utente_id'],
            'nome' => $nome,
            'armi' => $armi,
            'strategia' => $strategia,
        ]);
        // inserisce il nuovo loadout nel database
        $nuovoLoadout->inserisci($connessione);

        // reindirizza l'utente alla pagina principale dopo l'inserimento
        header('Location: index.php');
        exit;
    }
}

require 'header.php';
?>

<div class="header-feed">
    <h1>Crea un post in r/FortniteCommunity</h1>
    <a href="elimina.php" class="pulsante secondario">I miei post</a>
</div>

<div class="form-card">
    <?php if ($messaggio): ?>
        <div class="messaggio <?= $errore ? 'errore' : '' ?>"><?= htmlspecialchars($messaggio) ?></div>
    <?php endif; ?>

    <form method="post" action="inserisci.php">
        <label for="nome">Titolo del Loadout</label>
        <input type="text" id="nome" name="nome" placeholder="Es. Rush Aggressivo Zero Build" maxlength="100" required>

        <label for="armi">Armi e Oggetti</label>
        <textarea id="armi" name="armi" placeholder="Elenca le armi principali, cure e mobilità..." required></textarea>

        <label for="strategia">Strategia</label>
        <textarea id="strategia" name="strategia" placeholder="Spiega come giocare questo loadout in partita..." required></textarea>

        <div class="form-footer">
            <button type="submit" class="pulsante">Pubblica Post</button>
            <a href="index.php" class="pulsante secondario">Annulla</a>
        </div>
    </form>
</div>

<?php require 'footer.php'; ?>
