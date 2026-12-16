SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS utenti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    data_registrazione TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS loadout (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utente_id INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    armi TEXT NOT NULL,
    strategia TEXT NOT NULL,
    data_inserimento TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utente_id) REFERENCES utenti(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS voti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utente_id INT NOT NULL,
    loadout_id INT NOT NULL,
    valore TINYINT NOT NULL, -- 1 = Pollice su, -1 = Pollice giù
    UNIQUE KEY voto_unico_utente_post (utente_id, loadout_id),
    FOREIGN KEY (utente_id) REFERENCES utenti(id) ON DELETE CASCADE,
    FOREIGN KEY (loadout_id) REFERENCES loadout(id) ON DELETE CASCADE
);

INSERT INTO utenti (username, password_hash) VALUES
('Ninja', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO loadout (utente_id, nome, armi, strategia) VALUES
(1, 'Rush Aggressivo', 'Fucile a pompa, SMG, Medikit', 'Atterra nelle zone calde, cerca subito uno scontro ravvicinato e usa le costruzioni per proteggerti.'),
(1, 'Cecchino Fantasma', 'Fucile da cecchino, Pistola, Pozioni scudo', 'Resta sulle colline, evita i combattimenti ravvicinati e spara dalla distanza.');