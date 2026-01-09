<?php
class Seance {
    private $pdo;
    private $id;
    private $id_coach;
    private $date;
    private $heure;
    private $duree;
    private $statut;

    public function __construct($pdo, $id_coach, $date, $heure, $duree, $statut = 'disponible') {
        $this->pdo = $pdo;
        $this->id_coach = $id_coach;
        $this->date = $date;
        $this->heure = $heure;
        $this->duree = $duree;
        $this->statut = $statut;
    }

    public function creer() {
        $sql = "INSERT INTO seances (id_coach, date, heure, duree, statut)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $this->id_coach,
            $this->date,
            $this->heure,
            $this->duree,
            $this->statut
        ]);
    }


    public function modifier($id) {
        $sql = "UPDATE seances 
                SET date = ?, heure = ?, duree = ?, statut = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $this->date,
            $this->heure,
            $this->duree,
            $this->statut,
            $id
        ]);
    }

    public function supprimer($id) {
        $sql = "DELETE FROM seances WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    // récupérer toutes les séances d'un coach
    public static function getAllByCoach($pdo, $id_coach) {
        $sql = "SELECT * FROM seances WHERE id_coach = ? ORDER BY date, heure";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_coach]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // récupérer une séance par son id
    public static function getById($pdo, $id) {
        $sql = "SELECT * FROM seances WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // changer le statut (disponible / reservee)
    public function changerStatut($id, $statut) {
        $sql = "UPDATE seances SET statut = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$statut, $id]);
    }
}
