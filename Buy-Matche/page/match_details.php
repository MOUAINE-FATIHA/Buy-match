<?php
session_start();

require_once '../classes/matchSport.php';
require_once '../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: matchs.php");
    exit;
}
$matchId = (int) $_GET['id'];
$matchObj = new MatchSport();
$match = $matchObj->getMatchById($matchId);

if (!$match) {
    echo "<h2>Match introuvable ou non disponible.</h2>";
    exit;
}

$db = new Database();
$conn = $db->getConnection();

$sql = "SELECT * FROM categories WHERE match_id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $matchId]);
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du match</title>
    <style>
        body{
            font-family:Arial,sans-serif;
            background:#f4f4f4;
            padding:30px;
        }
        .container{
            max-width:700px;
            margin:auto;
            background:white;
            padding:25px;
            border-radius:8px;
        }
        h2{
            color:#1b3f65ff;
            margin-bottom:15px;
        }
        .teams{
            font-size:20px;
            font-weight:bold;
            margin-bottom:10px;
        }
        .info{
            margin-bottom:10px;
        }
        .category{
            border:1px solid #ddd;
            padding:10px;
            margin-bottom:10px;
            border-radius:6px;
        }
        .buy{
            margin-top:20px;
        }
        button{
            background:#1b3f65ff;
            color:white;
            padding:10px;
            border:none;
            cursor:pointer;
            width:100%;
        }
        .login-msg{
            color:red;
            margin-top:15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Détails du match</h2>

    <div class="teams">
        <?= htmlspecialchars($match['equipe_d']) ?> vs <?= htmlspecialchars($match['equipe_e']) ?>
    </div>

    <div class="info">Lieu : <?= htmlspecialchars($match['lieu']) ?></div>
    <div class="info">Date : <?= date('d/m/Y H:i', strtotime($match['date_match'])) ?></div>
    <div class="info">Durée : <?= $match['duree'] ?> min</div>

    <h3>Catégories</h3>
    <?php foreach ($categories as $cat): ?>
        <div class="category">
            <strong><?= htmlspecialchars($cat['nom']) ?></strong><br>
            Prix : <?= number_format($cat['prix'], 2) ?> MAD<br>
            Places disponibles : <?= $cat['places_disponibles'] ?>
        </div>
    <?php endforeach; ?>

    <div class="buy">
        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'acheteur'): ?>
            <a href="buy_ticket.php?id=<?= $matchId ?>">
                <button>Acheter un billet</button>
            </a>
        <?php else: ?>
            <div class="login-msg">
                Connectez-vous en tant qu'acheteur pour acheter un billet.
            </div>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
