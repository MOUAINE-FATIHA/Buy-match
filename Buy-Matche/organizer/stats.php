<?php
session_start();
require_once '../classes/MatchSport.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'organisateur') {
    header("Location: ../auth/login.php");
    exit;
}

$match = new MatchSport();
$stats = $match->getStats($_SESSION['user']['id']);
if (!$stats) {
    $stats = [];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Statistiques</title>

<style>
        *{
        font-family:Arial
        }
        body{
        background:#1b3f65ff;
        padding:30px
        }
        table{
        width:100%;
        background:#fff;
        border-collapse:collapse
        }
        th,td{
        padding:10px;
        border:1px solid #ccc;
        text-align:center
        }
        th{
        background:#1b3f65ff;
        color:#fff
        }
    </style>

</head>
<body>

<h2 style="color:white">Statistiques de mes matchs</h2>

<?php if(count($stats)=== 0): ?>
    <p class="no-data">Aucun match ou aucune vente pour le moment.</p>
<?php else: ?>

<table>
<tr>
    <th>Match</th>
    <th>Billets vendus</th>
    <th>Chiffre d'affaires</th>
</tr>

<?php foreach($stats as $s): ?>
<tr>
    <td><?= htmlspecialchars($s['equipe_d']) ?> vs <?= htmlspecialchars($s['equipe_e']) ?></td>
    <td><?= $s['billets_vendus'] ?></td>
    <td><?= $s['chiffre_affaires'] ?></td>
</tr>
<?php endforeach; ?>

</table>
<?php endif; ?>

</body>
</html>
