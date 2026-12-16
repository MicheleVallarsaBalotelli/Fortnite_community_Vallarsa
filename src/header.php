<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>r/FortniteCommunity</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
    <nav>
        <div class="logo">
            <a href="index.php" style="padding: 0; background: none; display: flex; align-items: center; gap: 8px; font-size: 1.15rem; font-weight: 800; color: #FFFFFF;">
                <span>r/</span> FortniteCommunity
            </a>
        </div>

        <a href="index.php">Feed</a>

        <?php if (isset($_SESSION['utente_id'])): ?>
            <a href="elimina.php">Gestisci Post</a>
            <a href="inserisci.php" class="btn-crea">+ Crea Post</a>
            <span class="post-badge" style="padding: 6px 12px; font-size: 0.85rem;">
                u/<?= htmlspecialchars($_SESSION['username']) ?>
            </span>
            <a href="logout.php" class="pulsante rosso" style="padding: 6px 14px; font-size: 0.85rem;">Logout</a>
        <?php else: ?>
            <a href="login.php" class="pulsante secondario" style="padding: 6px 16px;">Accedi</a>
            <a href="registrazione.php" class="btn-crea" style="padding: 6px 16px;">Registrati</a>
        <?php endif; ?>
    </nav>
    <main>

    <!--
    file viene incluso all'inizio di tutte le pagine per evitare di duplicare la struttura HTML di base
    (<head>, foglio di stile stile.css, <body> e apertura di <main>)
    Contiene inoltre la barra di navigazione dinamica: controllando $_SESSION['utente_id'], mostra "Accedi" e "Registrati"
    agli utenti ospiti, oppure i link alle funzioni riservate ("Gestisci Post", "+ Crea Post"), lo username e il "Logout"
    agli utenti autenticati.
-->