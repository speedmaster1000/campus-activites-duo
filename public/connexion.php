<?php
if (!isset($_SESSION)) {
    session_start();
}
$titrePage = 'Connexion';
require __DIR__ . '/../src/bdd/connexion.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["email"]) && isset($_POST["mot_de_passe"])) {
        $email = trim($_POST["email"]);
        $motDePasse = $_POST["mot_de_passe"];

        $sql = "SELECT * FROM compte WHERE email = ?";
        $requete = $pdo->prepare($sql);
        $requete->execute([$email]);
        $compte = $requete->fetch(PDO::FETCH_ASSOC);

        if ($compte && password_verify($motDePasse, $compte["mot_de_passe"])) {
            $_SESSION["compte_id"] = $compte["id_compte"];
            $_SESSION["prenom"] = $compte["prenom"];
            $_SESSION["nom"] = $compte["nom"];
            header("Location: activites.php");
            exit;
        } else {
            $message = "Email ou mot de passe incorrect.";
        }
    }
}

require __DIR__ . '/../src/inclusions/entete.php';
?>
    <main class="container py-5">
        <h1>Connexion</h1>

        <?php if ($message != ""): ?>
            <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form action="connexion.php" method="post">
            <p>
                <label for="email">Email :</label><br>
                <input type="email" id="email" name="email" required>
            </p>
            <p>
                <label for="mot_de_passe">Mot de passe :</label><br>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required>
            </p>
            <button class="btn btn-primary" type="submit">Se connecter</button>
        </form>
    </main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>