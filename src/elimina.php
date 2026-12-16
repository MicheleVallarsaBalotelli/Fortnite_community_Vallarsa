<?php
require 'config.php';
richiediLogin();
require 'Loadout.php';

$utenteCorrenteId = (int) $_SESSION['utente_id'];

// Eliminazione verificando il proprietario lato server
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    Loadout::elimina($connessione, (int) $_POST['id'], $utenteCorrenteId);

    header('Location: elimina.php');
    exit;
}

// Carica esclusivamente i post dell'utente loggato
$elencoLoadout = Loadout::tuttiPerUtente($connessione, $utenteCorrenteId);

require 'header.php';
?>

<div class="header-feed">
    <h1>I miei Loadout (u/<?= htmlspecialchars($_SESSION['username']) ?>)</h1>
    <a href="inserisci.php" class="pulsante secondario">+ Nuovo Post</a>
</div>

<?php if (empty($elencoLoadout)): ?>
    <div class="post-card">
        <p>Non hai ancora pubblicato nessun loadout.</p>
    </div>
<?php else: ?>
    <div class="feed">
        <?php foreach ($elencoLoadout as $loadout): ?>
            <article class="post-card">
                <div class="post-meta">
                    <span class="post-badge">TUO POST</span>
                    <span>• <?= htmlspecialchars($loadout->dataInserimento) ?></span>
                </div>

                <h2 class="post-titolo"><?= htmlspecialchars($loadout->nome) ?></h2>
                <p class="post-contenuto"><?= nl2br(htmlspecialchars($loadout->armi)) ?></p>

                <div class="post-azioni">
                    <a href="modifica.php?id=<?= $loadout->id ?>" class="pulsante secondario">✏️ Modifica</a>

                    <form method="post" onsubmit="return confirm('Vuoi davvero eliminare questo loadout?');" style="margin: 0;">
                        <input type="hidden" name="id" value="<?= $loadout->id ?>">
                        <button type="submit" class="pulsante rosso">🗑️ Elimina</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require 'footer.php'; ?>