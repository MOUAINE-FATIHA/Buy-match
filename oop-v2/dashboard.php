<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Seance.php';
require_once '../classes/Coach.php';
require_once '../classes/Sportif.php';
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
$role = $user['role'];
$messages = [];
if ($role === 'sportif' && isset($_GET['reserver'])) {
    $id_seance = (int)$_GET['reserver'];
    $res = Seance::reserver($pdo, $id_seance);

    if ($res) {
        $stmt = $pdo->prepare("INSERT INTO reservations (id_seance, id_sportif) VALUES (?, ?)");
        $stmt->execute([$id_seance, $user['id']]);
        $messages[] = "Séance réservée avec succès !";
    } else {
        $messages[] = "Impossible de réserver cette séance.";
    }
}

if ($role === 'coach') {
    $seances = Seance::seancesCoach($pdo, $user['id']);
} else {
    $seances = Seance::seancesDisponibles($pdo);
    $stmt = $pdo->prepare("SELECT r.*, s.date, s.heure, s.duree, c.discipline 
                           FROM reservations r 
                           JOIN seances s ON r.id_seance = s.id 
                           JOIN coaches c ON s.id_coach = c.id 
                           WHERE r.id_sportif = ?");
    $stmt->execute([$user['id']]);
    $mes_reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<style>
    body { 
        font-family: Arial, sans-serif; 
        background:#f4f4f4; 
        margin:0; 
        padding:0; 
    }
    .container { 
        max-width: 900px; 
        margin:50px auto; 
        background:white; 
        padding:20px; 
        border-radius:8px; 
    }
    h2 { 
        color:#1b3f65ff; 
        margin-bottom:20px; 
    }
    table { 
        width:100%; 
        border-collapse: collapse; 
        margin-bottom:20px; 
    }
    table, th, td { 
        border:1px solid #ccc; 
    }
    th, td { 
        padding:10px; 
        text-align:left; 
    }
    th { 
        background:#1b3f65ff; 
        color:white; 
    }
    a.button { 
        padding:5px 10px; 
        background:#1b3f65ff; 
        color:white; 
        text-decoration:none; 
        border-radius:4px;
     }
    a.button:hover { 
        background:#032d5aff; 
    }
    .messages { 
        margin-bottom:15px; 
    color:green; 
    }
</style>
</head>
<body>
<div class="container">
    <h2>Bienvenue</h2>

    <?php if ($messages): ?>
        <div class="messages">
            <?php foreach($messages as $msg): ?>
                <p><?= $msg ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($role === 'coach'): ?>
        <h3>Mes séances</h3>
        <table>
            <tr>
                <th>ID</th><th>Date</th><th>Heure</th><th>Durée</th><th>Statut</th>
            </tr>
            <?php foreach($seances as $s): ?>
            <tr>
                <td><?= $s['id'] ?></td>
                <td><?= $s['date'] ?></td>
                <td><?= $s['heure'] ?></td>
                <td><?= $s['duree'] ?> min</td>
                <td><?= $s['statut'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <h3>Séances disponibles</h3>
        <table>
            <tr>
                <th>ID</th><th>Coach</th><th>Discipline</th><th>Date</th><th>Heure</th><th>Durée</th><th>Action</th>
            </tr>
            <?php foreach($seances as $s): ?>
            <tr>
                <td><?= $s['id'] ?></td>
                <td><?= $s['id_coach'] ?></td>
                <td><?= $s['discipline'] ?></td>
                <td><?= $s['date'] ?></td>
                <td><?= $s['heure'] ?></td>
                <td><?= $s['duree'] ?> min</td>
                <td><a class="button" href="?reserver=<?= $s['id'] ?>">Réserver</a></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <h3>Mes réservations</h3>
        <table>
            <tr>
                <th>ID</th><th>Date</th><th>Heure</th><th>Durée</th><th>Discipline</th>
            </tr>
            <?php foreach($mes_reservations as $r): ?>
            <tr>
                <td><?= $r['id_seance'] ?></td>
                <td><?= $r['date'] ?></td>
                <td><?= $r['heure'] ?></td>
                <td><?= $r['duree'] ?> min</td>
                <td><?= $r['discipline'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <a href="logout.php" class="button">Se déconnecter</a>
</div>
</body>
</html>
