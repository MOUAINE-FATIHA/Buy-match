<?php
require_once __DIR__ . '/../config/database.php';

class MatchSport
{
    private int $id;
    private int $organisateur_id;
    private string $equipe_d;
    private string $equipe_e;
    private ?string $logo_d;
    private ?string $logo_e;
    private string $date_match;
    private string $lieu;
    private int $duree;
    private int $total_places;
    private string $statut;

    private PDO $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
        $this->duree = 90;
        $this->statut = 'en_attente';
    }
    public function setOrganisateurId(int $id): void
    {
        $this->organisateur_id = $id;
    }

    public function setEquipeD(string $nom): void
    {
        $this->equipe_d = $nom;
    }

    public function setEquipeE(string $nom): void
    {
        $this->equipe_e = $nom;
    }

    public function setLogoD(?string $logo): void
    {
        $this->logo_d = $logo;
    }

    public function setLogoE(?string $logo): void
    {
        $this->logo_e = $logo;
    }

    public function setDateMatch(string $date): void
    {
        $this->date_match = $date;
    }

    public function setLieu(string $lieu): void
    {
        $this->lieu = $lieu;
    }

    public function setTotalPlaces(int $places): void
    {
        if ($places > 2000) {
            throw new Exception("Nombre de places dépasse la limite");
        }
        $this->total_places = $places;
    }

    public function create(): int
    {
        $sql = "INSERT INTO matchs 
                (organisateur_id, equipe_d, equipe_e, logo_d, logo_e, date_match, lieu, duree, total_places, statut)
                VALUES 
                (:org, :ed, :ee, :ld, :le, :date, :lieu, :duree, :places, :statut)";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':org'=> $this->organisateur_id,
            ':ed'=> $this->equipe_d,
            ':ee'=> $this->equipe_e,
            ':ld'=> $this->logo_d,
            ':le'=> $this->logo_e,
            ':date'=> $this->date_match,
            ':lieu'=> $this->lieu,
            ':duree'=> $this->duree,
            ':places'=> $this->total_places,
            ':statut'=> $this->statut
        ]);

        return (int)$this->conn->lastInsertId();
    }

    public function addCategories(int $matchId, array $categories): bool
    {
        $sql = "INSERT INTO categories (match_id, nom, prix, places_disponibles)
                VALUES (:match, :nom, :prix, :places)";
        $stmt = $this->conn->prepare($sql);

        foreach ($categories as $cat) {
            $stmt->execute([
                ':match'  => $matchId,
                ':nom'    => $cat['nom'],
                ':prix'   => $cat['prix'],
                ':places' => $cat['places']
            ]);
        }
        return true;
    }
    public function getPendingMatches(): array
    {
        $sql = "SELECT m.*, u.nom AS organisateur
                FROM matchs m
                JOIN users u ON m.organisateur_id = u.id
                WHERE m.statut = 'en_attente'
                ORDER BY m.created_at DESC";

        return $this->conn->query($sql)->fetchAll();
    }

    public function validateMatch(int $id, string $statut): bool
    {
        $sql = "UPDATE matchs SET statut = :statut WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':statut' => $statut,
            ':id' => $id
        ]);
    }

    public function getValidMatches(): array
    {
        $sql = "SELECT * FROM matchs 
                WHERE statut = 'valide' AND date_match >= NOW()
                ORDER BY date_match ASC";

        return $this->conn->query($sql)->fetchAll();
    }

    public function getMatchById(int $id): array|false
    {
        $sql = "SELECT * FROM matchs WHERE id = :id AND statut = 'valide'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
}
