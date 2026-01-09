<?php
require_once 'User.php';
class Organisateur extends User {
    public function __construct() {
        parent::__construct();
        $this->role = 'organisateur';
    }

    public function getDashboard(): string {
        return "../organizer/create_match.php";
    }
}

