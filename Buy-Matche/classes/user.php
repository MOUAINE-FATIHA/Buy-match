<?php
require_once __DIR__ . '/../config/database.php';

abstract class User
{
    protected int $id;
    protected string $nom;
    protected string $email;
    protected string $password;
    protected string $role;
    protected bool $active;

    protected PDO $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function isActive(): bool
    {
        return $this->active;
    }
    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setPassword(string $password): void
    {
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }

    public function register(): bool
    {
        $sql = "INSERT INTO users (nom, email, password, role) 
                VALUES (:nom, :email, :password, :role)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nom' => $this->nom,
            ':email' => $this->email,
            ':password' => $this->password,
            ':role' => $this->role
        ]);
    }

    public function login(string $email, string $password): array|false {
    $sql = "SELECT * FROM users WHERE email = :email AND active = 1";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([':email' => $email]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}
    abstract public function getDashboard(): string;
}
