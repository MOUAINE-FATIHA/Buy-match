<?php
session_start();
require_once '../config/database.php';
require_once '../vendor/autoload.php';
require_once '../classes/ticket.php';
require_once '../classes/Mailer.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'acheteur') {
    header("Location: ../auth/login.php");
    exit;
}
if (!isset($_GET['id'])) {
    header("Location: matchs.php");
    exit;
}

$matchId = (int) $_GET['id'];
$userId  = $_SESSION['user']['id'];
$db = new Database();
$conn = $db->getConnection();

$error = "";
$success = "";

$sql = "SELECT COUNT(*) FROM billets WHERE user_id = :user AND match_id = :match";
$stmt = $conn->prepare($sql);
$stmt->execute([':user' => $userId, ':match' => $matchId]);
$nbBillets = $stmt->fetchColumn();

if ($nbBillets >= 4) {
    die("Vous avez atteint la limite de 4 billets pour ce match.");
}

$sql = "SELECT * FROM categories WHERE match_id = :id AND places_disponibles > 0";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $matchId]);
$categories = $stmt->fetchAll();

if (empty($categories)) {
    die("Aucune catégorie disponible.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $categorieId = (int) $_POST['categorie_id'];
    $numeroPlace = (int) $_POST['numero_place'];

    try {
        $conn->beginTransaction();

        $sql = "SELECT COUNT(*) FROM billets WHERE match_id = :match AND numero_place = :place";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':match' => $matchId, ':place' => $numeroPlace]);
        if ($stmt->fetchColumn() > 0) {
            throw new Exception("Cette place est déjà réservée.");
        }

        $sql = "SELECT places_disponibles FROM categories WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $categorieId]);
        $cat = $stmt->fetch();
        if (!$cat || $cat['places_disponibles'] <= 0) {
            throw new Exception("Catégorie non disponible.");
        }
        $codeQr = uniqid("TICKET_");
        $sql = "INSERT INTO billets (user_id, match_id, categorie_id, numero_place, code_qr)
                VALUES (:user, :match, :cat, :place, :qr)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':user' => $userId,
            ':match' => $matchId,
            ':cat' => $categorieId,
            ':place' => $numeroPlace,
            ':qr' => $codeQr
        ]);

        $sql = "UPDATE categories SET places_disponibles = places_disponibles - 1 WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $categorieId]);

        $conn->commit();
        $lastId = $conn->lastInsertId();
        $ticket = new Ticket();
        $pdfPath = $ticket->generatePDF($lastId);

        $mailer = new Mailer();
        $mailer->sendTicket($_SESSION['user']['email'], $_SESSION['user']['nom'], $pdfPath);

        $success = "Billet acheté avec succès ! Un email vous a été envoyé avec votre ticket.";
    } catch (Exception $e) {
        $conn->rollBack();
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Achat billet</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 30px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h2 {
            color: #1b3f65ff;
            margin-bottom: 15px
        }

        select,
        input,
        button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
        }

        button {
            background: #1b3f65ff;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
        }

        .success {
            color: green;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Acheter un billet</h2>

        <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
        <?php if ($success): ?><div class="success"><?= $success ?></div><?php endif; ?>

        <form method="POST">
            <label>Catégorie</label>
            <select name="categorie_id" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>">
                        <?= htmlspecialchars($cat['nom']) ?> — <?= number_format($cat['prix'], 2) ?> MAD
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Numéro de place</label>
            <input type="number" name="numero_place" min="1" required>

            <button type="submit">Confirmer l'achat</button>
        </form>
    </div>

</body>

</html>