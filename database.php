<?php
// config/database.php

$host = '127.0.0.1';      // Adresse du serveur DB
$db   = 'site_etudiant';  // Nom de la base de données que tu as créée
$user = 'root';           // Nom d'utilisateur DB (par défaut root)
$pass = '';               // Mot de passe DB (vide par défaut sur Termux)
$charset = 'utf8mb4';     // Encodage

// DSN pour PDO
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Options PDO pour la sécurité et les erreurs
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Afficher les erreurs
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Résultat sous forme de tableau associatif
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Désactive l’émulation des requêtes préparées
];

try {
    // Connexion PDO
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // En cas d’erreur, on stoppe l’exécution et affiche le message
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>
