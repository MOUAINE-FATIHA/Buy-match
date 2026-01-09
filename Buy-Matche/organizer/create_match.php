<?php
session_start();

require_once '../classes/matchSport.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'organisateur') {
    header("Location: ../auth/login.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $match = new MatchSport();
        $match->setOrganisateurId($_SESSION['user']['id']);
        $match->setEquipeD(trim($_POST['equipe_d']));
        $match->setEquipeE(trim($_POST['equipe_e']));
        $match->setDateMatch($_POST['date_match']);
        $match->setLieu(trim($_POST['lieu']));
        $match->setTotalPlaces((int)$_POST['total_places']);

        $uploadDir = "../uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $logoD = null;
        if (!empty($_FILES['logo_d']['name'])) {
            $logoD = uniqid() . "_" . $_FILES['logo_d']['name'];
            move_uploaded_file($_FILES['logo_d']['tmp_name'], $uploadDir . $logoD);
        }

        $logoE = null;
        if (!empty($_FILES['logo_e']['name'])) {
            $logoE = uniqid() . "_" . $_FILES['logo_e']['name'];
            move_uploaded_file($_FILES['logo_e']['tmp_name'], $uploadDir . $logoE);
        }

        $match->setLogoD($logoD);
        $match->setLogoE($logoE);

        $categories = [];
        for ($i = 0; $i < count($_POST['cat_nom']); $i++) {
            if (!empty($_POST['cat_nom'][$i])) {
                $categories[] = [
                    'nom' => $_POST['cat_nom'][$i],
                    'prix' => $_POST['cat_prix'][$i],
                    'places' => $_POST['cat_places'][$i],
                ];
            }
        }

        if (count($categories) === 0) {
            throw new Exception("Au moins une catégorie est requise");
        }

        $matchId = $match->create();
        $match->addCategories($matchId, $categories);

        $success = "Match créé avec succès (en attente de validation admin)";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un match</title>
    <style>
        body{
            font-family:Arial,sans-serif;
            background:#1b3f65ff;
            padding:40px;
        }
        .container{
            max-width:700px;
            margin:auto;
            background:#fff;
            padding:30px;
            border-radius:8px;
        }
        h2{
            color:#1b3f65ff;
            margin-bottom:20px;
        }
        input{
            width:100%;
            padding:10px;
            margin:8px 0;
        }
        button{
            background:#1b3f65ff;
            color:#fff;
            border:none;
            padding:12px;
            width:100%;
            cursor:pointer;
            margin-top:15px;
        }
        .error{color:red;margin-bottom:10px}
        .success{color:green;margin-bottom:10px}
        .cat{
            border:1px solid #ddd;
            padding:10px;
            margin-bottom:10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Créer un événement sportif</h2>

    <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
    <?php if ($success): ?><div class="success"><?= $success ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="equipe_d" placeholder="Équipe domicile" required>
        <input type="text" name="equipe_e" placeholder="Équipe extérieure" required>

        <label>Logo équipe domicile</label>
        <input type="file" name="logo_d">

        <label>Logo équipe extérieure</label>
        <input type="file" name="logo_e">

        <input type="datetime-local" name="date_match" required>
        <input type="text" name="lieu" placeholder="Lieu" required>
        <input type="number" name="total_places" placeholder="Total places (max 2000)" max="2000" required>

        <h3>Catégories</h3>

        <?php for ($i = 0; $i < 3; $i++): ?>
            <div class="cat">
                <input type="text" name="cat_nom[]" placeholder="Nom catégorie">
                <input type="number" step="0.01" name="cat_prix[]" placeholder="Prix">
                <input type="number" name="cat_places[]" placeholder="Places disponibles">
            </div>
        <?php endfor; ?>

        <button type="submit">Créer le match</button>
    </form>
</div>

</body>
</html>
