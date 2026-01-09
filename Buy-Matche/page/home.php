<?php
session_start();
require_once '../classes/MatchSport.php';

$matchObj = new MatchSport();
$matches = $matchObj->getAllValidated();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des matchs</title>
</head>

<body>
    <h2>Matchs disponibles</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Équipes</th>
            <th>Date</th>
            <th>Lieu</th>
            <th>Action</th>
        </tr>
        <?php foreach ($matches as $m): ?>
            <tr>
                <td><?= $m['id'] ?></td>
                <td><?= $m['equipe_d'] ?> vs <?= $m['equipe_e'] ?></td>
                <td><?= $m['date_match'] ?></td>
                <td><?= $m['lieu'] ?></td>
                <td>
                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'acheteur'): ?>
                        <a href="../pages/buy_ticket.php?match_id=<?= $m['id'] ?>">Acheter billet</a>
                    <?php else: ?>
                        <a href="../auth/login.php">Se connecter pour acheter</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>