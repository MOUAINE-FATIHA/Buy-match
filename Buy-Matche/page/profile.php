<?php
session_start();
require_once '../classes/Ticket.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}
$ticketObj = new Ticket();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil</title>
</head>

<body>
    <h2>Profil de <?= $_SESSION['user']['nom'] ?></h2>
    <p>Email: <?= $_SESSION['user']['email'] ?? '' ?></p>
    <p>Role: <?= $_SESSION['user']['role'] ?></p>

    <h3>Historique des billets</h3>
        <table border="1" cellpadding="5">
            <tr>
                <th>Match</th>
                <th>Date</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Numéro Place</th>
                <th>Date Achat</th>
            </tr>
            <!-- <?php foreach ($history as $b): ?>
                <tr>
                    <td><?= $b['equipe_d'] ?> vs <?= $b['equipe_e'] ?></td>
                    <td><?= $b['date_match'] ?></td>
                    <td><?= $b['categorie'] ?></td>
                    <td><?= $b['prix'] ?> €</td>
                    <td><?= $b['numero_place'] ?></td>
                    <td><?= $b['date_achat'] ?></td>
                </tr>
            <?php endforeach; ?> -->
        </table>
</body>

</html>