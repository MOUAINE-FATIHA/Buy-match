<?php
$sql = "
SELECT s.id, s.date, s.heure, s.duree, c.discipline
FROM seances s
JOIN coaches c ON s.id_coach = c.id
WHERE s.statut = 'disponible'
ORDER BY s.date, s.heure
";
$stmt = $pdo->query($sql);
$seances = $stmt->fetchAll();
?>

<h2>Séances disponibles</h2>

<?php if (empty($seances)): ?>
<p>Aucune séance disponible</p>
<?php else: ?>
<table>
<tr>
    <th>Discipline</th>
    <th>Date</th>
    <th>Heure</th>
    <th>Durée</th>
    <th>Action</th>
</tr>
<?php foreach ($seances as $s): ?>
<tr>
    <td><?= htmlspecialchars($s['discipline']) ?></td>
    <td><?= $s['date'] ?></td>
    <td><?= $s['heure'] ?></td>
    <td><?= $s['duree'] ?> min</td>
    <td>
        <form method="POST" action="reserver_seance.php">
            <input type="hidden" name="id_seance" value="<?= $s['id'] ?>">
            <button>Réserver</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
