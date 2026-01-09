<?php
session_start();
require_once '../classes/Acheteur.php';
require_once '../classes/Organisateur.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($role === 'organisateur') {
        $user = new Organisateur();
    } else {
        $user = new Acheteur();
    }

    $user->setNom($nom);
    $user->setEmail($email);
    $user->setPassword($password);

    if ($user->register()) {
        $success = "Inscription réussie. Connectez-vous.";
    } else {
        $error = "Erreur lors de l'inscription";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
        body{background:#1b3f65ff;display:flex;justify-content:center;align-items:center;height:100vh}
        .container{background:#fff;padding:35px;width:360px;border-radius:8px;box-shadow:0 0 15px rgba(0,0,0,.15);text-align:center}
        h2{margin-bottom:20px;color:#1b3f65ff}
        input,select{width:100%;padding:12px;margin:8px 0;border-radius:6px;border:1px solid #aaa}
        button{width:100%;padding:12px;margin-top:12px;border:none;background:#1b3f65ff;color:#fff;font-size:16px;border-radius:6px;cursor:pointer}
        button:hover{background:#032d5aff}
        .error{color:red;margin-bottom:10px}
        .success{color:green;margin-bottom:10px}
        a{color:#d2a812;text-decoration:none}
    </style>
</head>
<body>

<div class="container">
    <h2>Inscription</h2>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nom" placeholder="Nom complet" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mot de passe" required>

        <select name="role" required>
            <option value="acheteur">Acheteur</option>
            <option value="organisateur">Organisateur</option>
        </select>

        <button type="submit">S'inscrire</button>
    </form>

    <p style="margin-top:12px">
        Déjà inscrit ? <a href="login.php">Connexion</a>
    </p>
</div>

</body>
</html>
