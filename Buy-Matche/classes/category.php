<?php
class Category {
    private $id;
    private $nom;
    private $prix;

    public function __construct($id, $nom, $prix) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prix = $prix;
    }
    public function getNom() {
        return $this->nom;
    }
    public function getPrix() {
        return $this->prix;
    }
}
