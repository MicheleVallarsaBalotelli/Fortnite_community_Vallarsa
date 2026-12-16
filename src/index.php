<?php
require 'config.php';
require 'Loadout.php';

$utenteCorrenteId = isset($_SESSION['utente_id']) ? (int) $_SESSION['utente_id'] : null;
$elencoLoadout = Loadout::tutti($connessione, $utenteCorrenteId); // recupera tutti i loadout dal database, come array di oggetti

require 'header.php';


/*
 * se l'utente è autenticato, abilita i pulsanti per votare e mostra
 * i tasti "modifica" ed "elimina" esclusivamente sui post pubblicati dall'utente stesso
 */
?>

<div class="header-feed">
    <h1>Post recenti in r/FortniteCommunity</h1>
    <?php if ($utenteCorrenteId !== null): ?>
        <a href="inserisci.php" class="pulsante">+ Nuovo Loadout</a>
    <?php endif; ?>
</div>

<?php if (empty($elencoLoadout)): ?>
    <div class="post-card">
        <p>Nessun loadout presente nel feed. <a href="inserisci.php" style="color: #4FBCFF;">Pubblica il primo post!</a></p>
    </div>
<?php else: ?>
    <div class="feed">
        <?php foreach ($elencoLoadout as $loadout): ?>
            <article class="post-card" id="post-<?= $loadout->id ?>">
                <div class="post-meta">
                    <span class="post-badge">LOADOUT</span>
                    <span>• Pubblicato da <strong style="color: #D7DADC;">u/<?= htmlspecialchars($loadout->autore) ?></strong></span>
                    <span>• <?= htmlspecialchars($loadout->dataInserimento) ?></span>
                </div>

                <h2 class="post-titolo"><?= htmlspecialchars($loadout->nome) ?></h2>

                <div class="post-sezione">
                    <div class="post-sezione-label">🎒 Arsenale / Armi</div>
                    <p class="post-contenuto"><?= nl2br(htmlspecialchars($loadout->armi)) ?></p>
                </div>

                <div class="post-sezione">
                    <div class="post-sezione-label">🧠 Strategia di gioco</div>
                    <p class="post-contenuto"><?= nl2br(htmlspecialchars($loadout->strategia)) ?></p>
                </div>

                <div class="post-azioni">
                    <!-- Barra Voti (Pollice su / Pollice giù) -->
                    <div class="voti-gruppo">
                        <?php if ($utenteCorrenteId !== null): ?>
                            <form method="post" action="vota.php" style="margin: 0;">
                                <input type="hidden" name="loadout_id" value="<?= $loadout->id ?>">
                                <input type="hidden" name="valore" value="1">
                                <button type="submit" class="btn-voto up <?= $loadout->votoUtente === 1 ? 'attivo' : '' ?>" title="Pollice su">
                                    👍 <span><?= $loadout->votiPositivi ?></span>
                                </button>
                            </form>

                            <form method="post" action="vota.php" style="margin: 0;">
                                <input type="hidden" name="loadout_id" value="<?= $loadout->id ?>">
                                <input type="hidden" name="valore" value="-1">
                                <button type="submit" class="btn-voto down <?= $loadout->votoUtente === -1 ? 'attivo' : '' ?>" title="Pollice giù">
                                    👎 <span><?= $loadout->votiNegativi ?></span>
                                </button>
                            </form>
                        <?php else: ?>
                            <a href="login.php" class="btn-voto" title="Accedi per votare">
                                👍 <span><?= $loadout->votiPositivi ?></span>
                            </a>
                            <a href="login.php" class="btn-voto" title="Accedi per votare">
                                👎 <span><?= $loadout->votiNegativi ?></span>
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Pulsanti di modifica ed eliminazione visibili SOLO all'autore -->
                    <?php if ($utenteCorrenteId !== null && $utenteCorrenteId === $loadout->utenteId): ?>
                        <div style="margin-left: auto; display: flex; gap: 8px;">
                            <a href="modifica.php?id=<?= $loadout->id ?>" class="pulsante secondario">✏️ Modifica</a>
                            <form method="post" action="elimina.php" onsubmit="return confirm('Vuoi davvero eliminare questo tuo loadout?');" style="margin: 0;">
                                <input type="hidden" name="id" value="<?= $loadout->id ?>">
                                <button type="submit" class="pulsante rosso">🗑️ Elimina</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require 'footer.php'; ?>