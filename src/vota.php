<?php
require 'config.php';
richiediLogin();

// accetta solo richieste inviate tramite form POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// recupera id sessione e dati inviati tramite POST
$utenteId = (int) $_SESSION['utente_id'];
$loadoutId = (int) ($_POST['loadout_id'] ?? 0);
$valore = (int) ($_POST['valore'] ?? 0);

// accetta solo 1 (pollice su) o -1 (pollice giù)
if ($loadoutId <= 0 || ($valore !== 1 && $valore !== -1)) {
    header('Location: index.php');
    exit;
}

// controlla se il loadout esiste
$checkPost = $connessione->prepare('SELECT id FROM loadout WHERE id = :id');
$checkPost->execute([':id' => $loadoutId]);
if (!$checkPost->fetch()) {
    header('Location: index.php');
    exit;
}

// controlla se l'utente ha già votato questo post
$istruzione = $connessione->prepare(
    'SELECT id, valore FROM voti WHERE utente_id = :utente_id AND loadout_id = :loadout_id'
);
$istruzione->execute([
    ':utente_id' => $utenteId,
    ':loadout_id' => $loadoutId,
]);
$votoEsistente = $istruzione->fetch();

if (!$votoEsistente) {
    // nessun voto precedente: inserisce il nuovo voto
    $inserisci = $connessione->prepare(
        'INSERT INTO voti (utente_id, loadout_id, valore) VALUES (:utente_id, :loadout_id, :valore)'
    );
    $inserisci->execute([
        ':utente_id' => $utenteId,
        ':loadout_id' => $loadoutId,
        ':valore' => $valore,
    ]);
} elseif ((int) $votoEsistente['valore'] === $valore) {
    // stesso voto cliccato di nuovo: rimuove il voto
    $rimuovi = $connessione->prepare('DELETE FROM voti WHERE id = :id');
    $rimuovi->execute([':id' => $votoEsistente['id']]);
} else {
    // voto opposto cliccato: aggiorna il voto precedente
    $aggiorna = $connessione->prepare('UPDATE voti SET valore = :valore WHERE id = :id');
    $aggiorna->execute([
        ':valore' => $valore,
        ':id' => $votoEsistente['id'],
    ]);
}

header('Location: index.php#post-' . $loadoutId);
exit;