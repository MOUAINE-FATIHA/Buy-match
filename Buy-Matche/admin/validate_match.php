<?php
session_start();
require_once '../classes/MatchSport.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
if (!isset($_GET['id'], $_GET['action'])) {
    header("Location: dashboard.php");
    exit;
}
$id = (int) $_GET['id'];
$action = $_GET['action'];
if (!in_array($action, ['valide', 'refuse'])) {
    header("Location: dashboard.php");
    exit;
}

$match = new MatchSport();
$match->validateMatch($id, $action);
header("Location: dashboard.php");
exit;