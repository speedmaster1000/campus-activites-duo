<?php
$titrePage = 'Activité';
require __DIR__ . '/../src/bdd/connexion.php';
require __DIR__ . '/../src/inclusions/entete.php';

$activite = false;
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (isset($_GET["id"]) && (int) $_GET["id"] > 0) {
        $id = (int) $_GET["id"];
        $sql = "SELECT * FROM activite WHERE id = ?";
        $requete = $pdo->prepare($sql);
        $requete->execute([$id]);
        $activite = $requete->fetch(PDO::FETCH_ASSOC);

        if (!$activite) {
            $message = "Activité introuvable.";
        }
    } else {
        $message = "Identifiant invalide.";
    }
}
?>
    <main class="container py-5">
        <?php if ($message != ""): ?>
            <p><?= $message ?></p>
        <?php else: ?>
            <div class="card">
                <div class="card-body">
                    <h1><?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?></h1>
                    <p><?= htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-0"><strong><?= date('d/m/Y à H\hi', strtotime($activite['date_activite'])) ?></strong></p>
                    <p class="mb-0"><?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?> · <?= (int) $activite['capacite'] ?> places</p>
                </div>
            </div>
        <?php endif; ?>
        <p><a class="btn btn-primary" href="activites.php">Retour au catalogue</a></p>
    </main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>