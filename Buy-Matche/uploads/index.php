<?php
session_start();
if (isset($_SESSION['user'])) {
    switch ($_SESSION['user']['role']) {
        case 'admin':
            header("Location: ../admin/dashboard.php");
            exit;

        case 'organisateur':
            header("Location: ../organizer/create_match.php");
            exit;

        case 'acheteur':
            header("Location: ../pages/home.php");
            exit;
    }
}
header("Location: ../pages/home.php");
exit;
