<?php
$hote    = '127.0.0.1';
$nom_bdd  = 'ciel2627-team01';
$utilisateur  = 'root';
$mot_de_passe  = '';

try {
    $pdo = new PDO(
        "mysql:host={$hote};dbname={$nom_bdd};charset=utf8mb4",
        $utilisateur,
        $mot_de_passe
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>