<?php
$host = 'localhost';
$dbname = 'utilisateurs';
$user = 'root';
$pass = '';

$connexion = mysqli_connect($host, $user, $pass, $dbname);

if (!$connexion) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

$prenom    = $_POST['prenom'];
$nom       = $_POST['nom'];
$email     = $_POST['email'];
$adresse   = $_POST['adresse'];
$telephone = $_POST['tel'];
$mdp       = $_POST['mdp'];

// Vérification conformité mot de passe (CNIL)
// Au moins 8 caractères, 1 majuscule, 1 minuscule, 1 chiffre, 1 caractère spécial
if (strlen($mdp) < 8) {
    die("Erreur : le mot de passe doit contenir au moins 8 caractères.");
}
if (!preg_match('/[A-Z]/', $mdp)) {
    die("Erreur : le mot de passe doit contenir au moins une majuscule.");
}
if (!preg_match('/[a-z]/', $mdp)) {
    die("Erreur : le mot de passe doit contenir au moins une minuscule.");
}
if (!preg_match('/[0-9]/', $mdp)) {
    die("Erreur : le mot de passe doit contenir au moins un chiffre.");
}
if (!preg_match('/[^a-zA-Z0-9]/', $mdp)) {
    die("Erreur : le mot de passe doit contenir au moins un caractère spécial.");
}

// Hash du mot de passe avant insertion
$mdp = password_hash($mdp, PASSWORD_BCRYPT);

// Requête d'insertion
$sql = "INSERT INTO Utilisateurs (prenom, nom, email, adresse, tel, mdp)
        VALUES ('$prenom', '$nom', '$email', '$adresse', '$telephone', '$mdp')";

$resultat = mysqli_query($connexion, $sql);

if ($resultat) {
    echo "Utilisateur enregistré !";
} else {
    echo "Erreur : " . mysqli_error($connexion);
}

// Fermeture de la connexion
mysqli_close($connexion);
?>