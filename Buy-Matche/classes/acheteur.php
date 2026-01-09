<?php
require_once 'User.php';
class Acheteur extends User {
    public function __construct() {
        parent::__construct();
        $this->role = 'acheteur';
    }

    public function getDashboard(): string {
        return "../pages/home.php";
    }
}
