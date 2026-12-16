<?php

class Loadout
{
    public ?int $id;
    public ?int $utenteId;
    public string $autore;
    public string $nome;
    public string $armi;
    public string $strategia;
    public ?string $dataInserimento;
    public int $votiPositivi;
    public int $votiNegativi;
    public ?int $votoUtente;

    // Costruttore che accetta l'array associativo restituito da PDO
    public function __construct(array $dati = [])
    {
        $this->id = isset($dati['id']) ? (int) $dati['id'] : null;
        $this->utenteId = isset($dati['utente_id']) ? (int) $dati['utente_id'] : null;
        $this->autore = $dati['autore'] ?? 'Sconosciuto';
        $this->nome = $dati['nome'] ?? '';
        $this->armi = $dati['armi'] ?? '';
        $this->strategia = $dati['strategia'] ?? '';
        $this->dataInserimento = $dati['data_inserimento'] ?? null;
        $this->votiPositivi = isset($dati['voti_positivi']) ? (int) $dati['voti_positivi'] : 0;
        $this->votiNegativi = isset($dati['voti_negativi']) ? (int) $dati['voti_negativi'] : 0;
        $this->votoUtente = isset($dati['voto_utente']) ? (int) $dati['voto_utente'] : null;
    }

    // Restituisce tutti i loadout con autore, totale voti e voto dell'utente collegato
    public static function tutti(PDO $connessione, ?int $utenteCorrenteId = null): array
    {
        $sql = 'SELECT loadout.*,
                       utenti.username AS autore,
                       COALESCE(SUM(CASE WHEN voti.valore = 1 THEN 1 ELSE 0 END), 0) AS voti_positivi,
                       COALESCE(SUM(CASE WHEN voti.valore = -1 THEN 1 ELSE 0 END), 0) AS voti_negativi,
                       MAX(CASE WHEN voti.utente_id = :utente_corrente THEN voti.valore ELSE NULL END) AS voto_utente
                FROM loadout
                JOIN utenti ON loadout.utente_id = utenti.id
                LEFT JOIN voti ON loadout.id = voti.loadout_id
                GROUP BY loadout.id, utenti.username
                ORDER BY loadout.data_inserimento DESC';

        $istruzione = $connessione->prepare($sql);
        $istruzione->execute([':utente_corrente' => $utenteCorrenteId]);
        $righe = $istruzione->fetchAll();

        $elenco = [];
        foreach ($righe as $riga) {
            $elenco[] = new Loadout($riga);
        }
        return $elenco;
    }

    // Restituisce solo i loadout appartenenti a uno specifico utente
    public static function tuttiPerUtente(PDO $connessione, int $utenteId): array
    {
        $sql = 'SELECT loadout.*, utenti.username AS autore
                FROM loadout
                JOIN utenti ON loadout.utente_id = utenti.id
                WHERE loadout.utente_id = :utente_id
                ORDER BY loadout.data_inserimento DESC';
        $istruzione = $connessione->prepare($sql);
        $istruzione->execute([':utente_id' => $utenteId]);
        $righe = $istruzione->fetchAll();

        $elenco = [];
        foreach ($righe as $riga) {
            $elenco[] = new Loadout($riga);
        }
        return $elenco;
    }

    // Trova un singolo loadout per ID
    public static function trovaPerId(PDO $connessione, int $id): ?Loadout
    {
        $sql = 'SELECT loadout.*, utenti.username AS autore
                FROM loadout
                JOIN utenti ON loadout.utente_id = utenti.id
                WHERE loadout.id = :id';
        $istruzione = $connessione->prepare($sql);
        $istruzione->execute([':id' => $id]);
        $riga = $istruzione->fetch();

        return $riga ? new Loadout($riga) : null;
    }

    // Inserisce il loadout associandolo all'utente_id
    public function inserisci(PDO $connessione): bool
    {
        $istruzione = $connessione->prepare(
            'INSERT INTO loadout (utente_id, nome, armi, strategia) VALUES (:utente_id, :nome, :armi, :strategia)'
        );
        return $istruzione->execute([
            ':utente_id' => $this->utenteId,
            ':nome' => $this->nome,
            ':armi' => $this->armi,
            ':strategia' => $this->strategia,
        ]);
    }

    // Aggiorna solo se il post appartiene all'utente specificato
    public function aggiorna(PDO $connessione, int $utenteId): bool
    {
        $istruzione = $connessione->prepare(
            'UPDATE loadout
             SET nome = :nome, armi = :armi, strategia = :strategia
             WHERE id = :id AND utente_id = :utente_id'
        );
        return $istruzione->execute([
            ':nome' => $this->nome,
            ':armi' => $this->armi,
            ':strategia' => $this->strategia,
            ':id' => $this->id,
            ':utente_id' => $utenteId,
        ]);
    }

    // Elimina solo se il post appartiene all'utente specificato
    public static function elimina(PDO $connessione, int $id, int $utenteId): bool
    {
        $istruzione = $connessione->prepare(
            'DELETE FROM loadout WHERE id = :id AND utente_id = :utente_id'
        );
        return $istruzione->execute([
            ':id' => $id,
            ':utente_id' => $utenteId,
        ]);
    }
}