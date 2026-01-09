<?php
session_start();
require_once '../classes/MatchSport.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$matchObj = new MatchSport();
$pendingMatches = $matchObj->getPendingMatches();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body{
            font-family:Arial,sans-serif;
            background:#f4f4f4;
            padding:30px;
        }
        h2{color:#1b3f65ff;margin-bottom:20px}
        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }
        th,td{
            padding:10px;
            border:1px solid #ddd;
            text-align:center;
        }
        th{background:#1b3f65ff;color:white}
        .btn{
            padding:6px 10px;
            text-decoration:none;
            color:white;
            border-radius:4px;
        }
        .ok{background:green}
        .no{background:red}
    </style>
</head>
<body>

<h2>Matchs en attente de validation</h2>

<?php if (empty($pendingMatches)): ?>
    <p>Aucun match en attente.</p>
<?php else: ?>
<table>
    <tr>
        <th>Équipes</th>
        <th>Date</th>
        <th>Lieu</th>
        <th>Organisateur</th>
        <th>Action</th>
    </tr>
    <?php foreach ($pendingMatches as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['equipe_d']) ?> vs <?= htmlspecialchars($m['equipe_e']) ?></td>
            <td><?= $m['date_match'] ?></td>
            <td><?= htmlspecialchars($m['lieu']) ?></td>
            <td><?= htmlspecialchars($m['organisateur']) ?></td>
            <td>
                <a class="btn ok" href="validate_match.php?id=<?= $m['id'] ?>&action=valide">Valider</a>
                <a class="btn no" href="validate_match.php?id=<?= $m['id'] ?>&action=refuse">Refuser</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>

</body>
</html>
