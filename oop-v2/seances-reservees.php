<?php
$id_user = $_SESSION['user']['id'];

$sql = "
SELECT s.date, s.heure, u.nom, u.prenom
FROM seances s
JOIN reservations r ON r.id_seance = s.id
JOIN sportifs sp ON r.id_sportif = sp.id
JOIN users u ON sp.id_user = u.id
JOIN coaches c ON s.id_coach = c.id
WHERE c.id_user = ?
ORDER BY s.date, s.heure
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_user]);
$seances = $stmt->fetchAll();
?>

<h2>Mes séances réservées</h2>
<?php if (empty($seances)): ?>
<p>Aucune séance réservée</p>
<?php else: ?>
<table>
<tr>
    <th>Date</th>
    <th>Heure</th>
    <th>Sportif</th>
</tr>
<?php foreach ($seances as $s): ?>
<tr>
    <td><?= $s['date'] ?></td>
    <td><?= $s['heure'] ?></td>
    <td><?= htmlspecialchars($s['nom'].' '.$s['prenom']) ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
