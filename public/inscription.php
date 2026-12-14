<?php
$titrePage = 'Inscription';
require __DIR__ . '/../src/bdd/connexion.php';
require __DIR__ . '/../src/inclusions/entete.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["nom"]) && isset($_POST["prenom"]) && isset($_POST["email"]) && isset($_POST["mot_de_passe"])) {
        $nom = trim($_POST["nom"]);
        $prenom = trim($_POST["prenom"]);
        $email = trim($_POST["email"]);
        $motDePasse = $_POST["mot_de_passe"];

        if ($nom == "" || $prenom == "" || $email == "" || $motDePasse == "") {
            $message = "Tous les champs sont obligatoires.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Adresse email invalide.";
        } else {
            $sql = "SELECT id_compte FROM compte WHERE email = ?";
            $requete = $pdo->prepare($sql);
            $requete->execute([$email]);
            $compte = $requete->fetch(PDO::FETCH_ASSOC);

            if ($compte) {
                $message = "Cette adresse email est déjà utilisée.";
            } else {
                $motDePasseHash = password_hash($motDePasse, PASSWORD_DEFAULT);
                $sql = "INSERT INTO compte (nom, prenom, email, mot_de_passe) VALUES (?, ?, ?, ?)";
                $requete = $pdo->prepare($sql);
                $requete->execute([$nom, $prenom, $email, $motDePasseHash]);
                $message = "Inscription réussie. Vous pouvez vous connecter.";
            }
        }
    }
}
?>
    <main class="container py-5">
        <h1>Inscription</h1>

        <?php if ($message != ""): ?>
            <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form action="inscription.php" method="post">
            <p>
                <label for="nom">Nom :</label><br>
                <input type="text" id="nom" name="nom" required>
            </p>
            <p>
                <label for="prenom">Prénom :</label><br>
                <input type="text" id="prenom" name="prenom" required>
            </p>
            <p>
                <label for="email">Email :</label><br>
                <input type="email" id="email" name="email" required>
            </p>
            <p>
                <label for="mot_de_passe">Mot de passe :</label><br>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required>
            </p>
            <button class="btn btn-primary" type="submit">S'inscrire</button>
        </form>
    </main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>