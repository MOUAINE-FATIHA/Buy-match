<?php
session_start();
require_once '../classes/acheteur.php';
require_once '../classes/organisateur.php';
require_once '../classes/admin.php';
$error="";



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email= trim($_POST['email'] ?? '');
    $password =$_POST['password'] ?? '';
    if (!empty($email) && !empty($password)){
        $userObj = new Acheteur();
        $user = $userObj->login($email, $password);
        if ($user) {
            $_SESSION['user'] = [
                'id'   => $user['id'],
                'nom'  => $user['nom'],
                'role' => $user['role']
            ];
            switch ($user['role']) {
                case 'admin':
                    header("Location: ../admin/dashboard.php");
                    break;
                case 'organisateur':
                    header("Location: ../organizer/create_match.php");
                    break;
                default: header("Location: ../page/home.php");
            }exit;
        } else {
            $error = "Email ou password est incorrect";
        }
        } else {
            $error = "tous les champs sont obliguatoire";
        }}?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial,sans-serif;
        }
        body{
            background:#1b3f65ff;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }
        .container{
            background:white;
            padding:35px;
            width:360px;
            border-radius:8px;
            box-shadow:0 0 15px rgba(0,0,0,0.15);
            text-align:center;
        }
        h2{
            margin-bottom:20px;
            color:#1b3f65ff;
        }
        input{
            width:100%;
            padding:12px;
            margin:8px 0;
            border-radius:6px;
            border:1px solid #aaa;
        }
        button{
            width:100%;
            padding:12px;
            margin-top:12px;
            border:none;
            background:#1b3f65ff;
            color:white;
            font-size:16px;
            border-radius:6px;
            cursor:pointer;
        }
        button:hover{
            background:#032d5aff;
        }
        .error{
            color:red;
            margin-bottom:10px;
            font-size:14px;
        }
        a{
            text-decoration:none;
            color:#d2a812;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Connexion</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit">Se connecter</button>
    </form>

    <p style="margin-top:12px">
        Pas de compte ? <a href="register.php">Créer un compte</a>
    </p>
</div>

</body>
</html>
