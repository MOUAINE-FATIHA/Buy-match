<?php
session_start();
require_once '../classes/matchSport.php';
$matchObj = new MatchSport();
$lieu = $_GET['lieu'] ?? '';

if (!empty($lieu)) {
    $matches = array_filter(
        $matchObj->getValidMatches(),
        fn($m) => stripos($m['lieu'], $lieu) !== false
    );
} else {
    $matches = $matchObj->getValidMatches();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Matchs disponibles</title>
    <style>
        body{
            font-family:Arial,sans-serif;
            background:#f4f4f4;
            padding:30px;
        }
        h2{
            color:#1b3f65ff;
            margin-bottom:20px;
        }
        .filter{
            margin-bottom:20px;
        }
        input{
            padding:8px;
            width:250px;
        }
        button{
            padding:8px 12px;
            background:#1b3f65ff;
            color:white;
            border:none;
            cursor:pointer;
        }
        .card{
            background:white;
            padding:15px;
            margin-bottom:15px;
            border-radius:6px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        .teams{
            font-weight:bold;
        }
        a{
            text-decoration:none;
            color:#d2a812;
        }
    </style>
</head>
<body>

<h2>Les matchs disponibles</h2>
<div class="filter">
    <form method="GET">
        <input type="text" name="lieu" placeholder="Filtrer par lieu" value="<?= htmlspecialchars($lieu) ?>">
        <button type="submit">Filtrer</button>
    </form>
</div>

<?php if (empty($matches)): ?>
    <p>Aucun match disponible.</p>
<?php else: ?>
    <?php foreach ($matches as $m): ?>
        <div class="card">
            <div>
                <div class="teams">
                    <?= htmlspecialchars($m['equipe_d']) ?> vs <?= htmlspecialchars($m['equipe_e']) ?>
                </div>
                <div>
                    <?= htmlspecialchars($m['lieu']) ?><br>
                    <?= date('d/m/Y H:i', strtotime($m['date_match'])) ?>
                </div>
            </div>
            <div>
                <a href="match_details.php?id=<?= $m['id'] ?>">Voir détails</a>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>
