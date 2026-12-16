<?php
require 'config.php';
richiediLogin();
require 'Loadout.php';

$utenteCorrenteId = (int) $_SESSION['utente_id'];
$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0); // Ottieni l'ID del loadout da modificare da GET o POST
$loadout = Loadout::trovaPerId($connessione, $id); // trova il loadout tramite la sua chiave primaria id

// Se il loadout non esiste o non appartiene all'utente corrente, reindirizza alla pagina principale
if (!$loadout || $loadout->utenteId !== $utenteCorrenteId) {
    header('Location: index.php');
    exit;
}

$messaggio = '';
$errore = false;

// gestisce l'invio del form con i dati aggiornati tramite metodo POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $armi = trim($_POST['armi'] ?? '');
    $strategia = trim($_POST['strategia'] ?? '');

    // controlla che nessun campo sia stato svuotato
    if ($nome === '' || $armi === '' || $strategia === '') {
        $messaggio = 'Tutti i campi sono obbligatori.';
        $errore = true;
    } else {
        // aggiorna i dati del loadout con i nuovi valori
        $loadout->nome = $nome;
        $loadout->armi = $armi;
        $loadout->strategia = $strategia;
        $loadout->aggiorna($connessione, $utenteCorrenteId);

        header('Location: index.php');
        exit;
    }
}

require 'header.php';
?>

<!--
    STRUTTURAINTERFACCIA HTML DELLA MODIFICA DEL LOADOUT
-->
    
<div class="header-feed">
    <h1>Modifica il tuo Loadout</h1>
    <a href="elimina.php" class="pulsante secondario">← Annulla</a>
</div>

<div class="form-card">
    <?php if ($messaggio): ?>
        <div class="messaggio <?= $errore ? 'errore' : '' ?>"><?= htmlspecialchars($messaggio) ?></div>
    <?php endif; ?>

    <form method="post" action="modifica.php">
        <input type="hidden" name="id" value="<?= $loadout->id ?>">

        <label for="nome">Titolo del Loadout</label>
        <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($loadout->nome) ?>" maxlength="100" required>

        <label for="armi">Armi e Oggetti</label>
        <textarea id="armi" name="armi" required><?= htmlspecialchars($loadout->armi) ?></textarea>

        <label for="strategia">Strategia</label>
        <textarea id="strategia" name="strategia" required><?= htmlspecialchars($loadout->strategia) ?></textarea>

        <div class="form-footer">
            <button type="submit" class="pulsante">Salva modifiche</button>
            <a href="elimina.php" class="pulsante secondario">Annulla</a>
        </div>
    </form>
</div>

<?php require 'footer.php'; ?>