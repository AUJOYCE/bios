<?php

class Utilisateur
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /* ===================== CRÉER UTILISATEUR ===================== */
    public function creerUtilisateur(array $data): array
    {
        // Vérifier email
        $stmt = $this->pdo->prepare("SELECT id FROM abnywny WHERE mail = ?");
        $stmt->execute([$data['mail'] ?? null]);

        if ($stmt->rowCount() > 0) {
            return ["success" => false, "message" => "Email déjà utilisé"];
        }

        // UID & KD
        $uid = $this->genererUIDUnique();
        $kd  = strtoupper(substr(md5(uniqid()), 0, 10));

        if (empty($data['password'])) {
            return ["success" => false, "message" => "Mot de passe requis"];
        }

        // Hash mot de passe (double compatibilité)
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO abnywny
        (kd, uid, nom1, nom2, dnaiss, mail, phon, gndr, kvalid, pys, cni, prfss,
         adrs, adrnais, avtrlnk, akbg, password, stt, st2, tm)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $kd,
            $uid,
            $data['nom1'] ?? null,
            $data['nom2'] ?? null,
            $data['dnaiss'] ?? 0,
            $data['mail'] ?? null,
            $data['phon'] ?? null,
            $data['gndr'] ?? 321,
            $data['kvalid'] ?? null,
            $data['pys'] ?? null,
            $data['cni'] ?? null,
            $data['prfss'] ?? null,
            $data['adrs'] ?? null,
            $data['adrnais'] ?? null,
            $data['avtrlnk'] ?? null,
            $hash,          // akbg
            $hash,          // password (compatibilité)
            $data['stt'] ?? 4785,
            $data['st2'] ?? 9685,
            time()
        ]);

        return ["success" => true, "uid" => $uid];
    }

    /* ===================== LECTURE ===================== */
    public function getTousUtilisateurs(): array
    {
        return $this->pdo
            ->query("SELECT uid, nom1, nom2, mail, stt FROM abnywny ORDER BY nom1")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUtilisateur(string $uid): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM abnywny WHERE uid = ? LIMIT 1");
        $stmt->execute([$uid]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getUtilisateurParNom(string $nom1, string $nom2): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM abnywny WHERE nom1 = ? AND nom2 = ? LIMIT 1"
        );
        $stmt->execute([$nom1, $nom2]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /* ===================== MODIFICATION ===================== */
    public function modifierUtilisateur(string $uid, array $data): bool
    {
        $fields = [];
        $params = [];

        $colonnes = [
            'nom1','nom2','mail','phon','gndr','kvalid','pys',
            'cni','prfss','adrs','adrnais','dnaiss'
        ];

        foreach ($colonnes as $col) {
            if (array_key_exists($col, $data)) {
                $fields[] = "$col = ?";
                $params[] = $data[$col];
            }
        }

        // Changement mot de passe éventuel
        if (!empty($data['password'])) {
            $hash = password_hash($data['password'], PASSWORD_DEFAULT);
            $fields[] = "akbg = ?";
            $fields[] = "password = ?";
            $params[] = $hash;
            $params[] = $hash;
        }

        if (empty($fields)) {
            return false;
        }

        $params[] = $uid;
        $sql = "UPDATE abnywny SET " . implode(', ', $fields) . " WHERE uid = ?";
        return $this->pdo->prepare($sql)->execute($params);
    }

    /* ===================== MOT DE PASSE ===================== */
    public function changerMotDePasse(string $uid, string $password): bool
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare(
            "UPDATE abnywny SET akbg = ?, password = ? WHERE uid = ?"
        );
        return $stmt->execute([$hash, $hash, $uid]);
    }

    /* ===================== CONNEXION ===================== */
    public function connecter(string $mail, string $password): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM abnywny WHERE mail = ? LIMIT 1");
        $stmt->execute([$mail]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return null;
        }

        // Priorité à akbg, fallback password
        if (
            (!empty($user['akbg']) && password_verify($password, $user['akbg'])) ||
            (!empty($user['password']) && password_verify($password, $user['password']))
        ) {
            return $user;
        }

        return null;
    }

    /* ===================== STATUT ===================== */
    public function changerStatut(string $uid, int $stt, ?int $st2 = null): bool
    {
        if ($st2 === null) {
            return $this->pdo
                ->prepare("UPDATE abnywny SET stt = ? WHERE uid = ?")
                ->execute([$stt, $uid]);
        }

        return $this->pdo
            ->prepare("UPDATE abnywny SET stt = ?, st2 = ? WHERE uid = ?")
            ->execute([$stt, $st2, $uid]);
    }

    /* ===================== PHOTO ===================== */
    public function changerPhoto(string $uid, string $lien): bool
    {
        return $this->pdo
            ->prepare("UPDATE abnywny SET avtrlnk = ? WHERE uid = ?")
            ->execute([$lien, $uid]);
    }

    /* ===================== ANNIVERSAIRES ===================== */
    public function getAnniversaire(?int $mois = null): array
    {
        if ($mois !== null) {
            $stmt = $this->pdo->prepare(
                "SELECT uid, nom1, nom2, dnaiss
                 FROM abnywny
                 WHERE MONTH(FROM_UNIXTIME(dnaiss)) = ?"
            );
            $stmt->execute([$mois]);
        } else {
            $stmt = $this->pdo->query(
                "SELECT uid, nom1, nom2, dnaiss FROM abnywny"
            );
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ===================== UID ===================== */
    private function genererUIDUnique(): string
    {
        do {
            $uid = bin2hex(random_bytes(4));
            $stmt = $this->pdo->prepare("SELECT id FROM abnywny WHERE uid = ?");
            $stmt->execute([$uid]);
        } while ($stmt->rowCount() > 0);

        return $uid;
    }
}
