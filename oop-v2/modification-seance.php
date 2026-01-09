<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Seance.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'coach') {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
$errors = [];
$messages = [];
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: coach-seances.php');
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM seances WHERE id = ? AND id_coach = ?");
$stmt->execute([$id, $user['id']]);
$seance = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$seance) {
    header('Location: coach-seances.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'] ?? '';
    $heure = $_POST['heure'] ?? '';
    $duree = (int)($_POST['duree'] ?? 0);

    if (!$date || !$heure || !$duree) {
        $errors[] = "Tous les champs sont obligatoires.";
    } else {
        $s = new Seance($pdo, $user['id'], $date, $heure, $duree, $seance['statut']);
        if ($s->modifier($id)) {
            $messages[] = "Séance mise à jour avec succès !";
            $stmt->execute([$id, $user['id']]);
            $seance = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $errors[] = "Erreur lors de la mise à jour de la séance.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier une séance</title>
<style>
    body { 
        font-family: Arial, sans-serif; 
        background:#f4f4f4; 
        margin:0; 
        padding:0; 
    }
    .container { 
        max-width: 500px; 
        margin:50px auto; 
        background:white; 
        padding:20px; 
        border-radius:8px; 
    }
    h2 { 
        color:#1b3f65ff; 
    }
    input { 
        padding:8px; 
        margin:5px 0; 
        width:100%; 
        border-radius:4px; 
        border:1px solid #aaa; 
    }
    button, a.button { 
        padding:8px 12px; 
        background:#1b3f65ff; 
        color:white; 
        text-decoration:none; 
        border:none; 
        border-radius:4px; 
        cursor:pointer; 
    }
    button:hover, a.button:hover { 
        background:#032d5aff; 
    }
    .messages { 
        color:green; 
        margin-bottom:10px; 
    }
    .errors { 
        color:red; 
    margin-bottom:10px; 
    }
</style>
</head>
<body>
<div class="container">
    <h2>Modifier la séance #<?= $seance['id'] ?></h2>

    <?php if ($messages): ?>
        <div class="messages">
            <?php foreach($messages as $msg) echo "<p>$msg</p>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="errors">
            <?php foreach($errors as $err) echo "<p>$err</p>"; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>Date :</label>
        <input type="date" name="date" value="<?= htmlspecialchars($seance['date']) ?>" required>

        <label>Heure :</label>
        <input type="time" name="heure" value="<?= htmlspecialchars($seance['heure']) ?>" required>

        <label>Durée:</label>
        <input type="number" name="duree" value="<?= htmlspecialchars($seance['duree']) ?>" required>

        <button type="submit">Mettre à jour</button>
    </form>

    <a href="coach-seances.php" class="button">Retour aux séances</a>
</div>
</body>
</html>
