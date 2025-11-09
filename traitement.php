<?php
session_start();

// Paramètres de connexion à la base (adaptés à votre WAMP)
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "cdwfs_iuc";

// Connexion MySQLi
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Échec de connexion : " . $conn->connect_error);
}

// Fonction de nettoyage des données
function clean_input($data) {
    return htmlspecialchars(trim($data));
}

// Récupération des données du formulaire
$nom = isset($_POST['nom']) ? clean_input($_POST['nom']) : '';
$prenom = isset($_POST['prenom']) ? clean_input($_POST['prenom']) : '';
$sexe = isset($_POST['sexe']) ? clean_input($_POST['sexe']) : '';
$email = isset($_POST['email']) ? clean_input($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// Vérification simple des champs obligatoires
if (empty($nom) || empty($sexe) || empty($email) || empty($password)) {
    $_SESSION['erreur'] = "Merci de remplir tous les champs obligatoires.";
    header("Location: inscription.php");
    exit();
}

// Hachage du mot de passe pour sécurité
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Préparation de la requête d'insertion
$stmt = $conn->prepare("INSERT INTO utilisateurs (nom, prenom, sexe, email, password) VALUES (?, ?, ?, ?, ?)");

$stmt->bind_param("sssss", $nom, $prenom, $sexe, $email, $password);

if ($stmt->execute()) {
    $_SESSION['success'] = "Inscription réussie !";
    header("Location: index.php");
    exit();
} else {
    // Gestion d'erreur spécifique
    if ($conn->errno == 1062) { // Duplicate email
        $_SESSION['erreur'] = "Cette adresse email est déjà utilisée.";
    } else {
        $_SESSION['erreur'] = "Erreur lors de l'inscription : " . $conn->error;
    }
    header("Location: inscription.php");
    exit();
}

$stmt->close();
$conn->close();
?>
