<?php
// Page d'accueil du forum (publique).
// Liste tous les articles avec l'auteur et la date.
// Un membre connecte voit Modifier / Supprimer sur ses propres articles.

require_once(__DIR__ . '/db/connex.php');

$sql = "SELECT forum.*, utilisateur.nom_utilisateur
        FROM forum
        INNER JOIN utilisateur ON forum.id_utilisateur = utilisateur.id
        ORDER BY forum.date_publication DESC";
$result = mysqli_query($connex, $sql);

$title = "Accueil";
include(__DIR__ . '/header.php');
?>

<h1 class="titre-page">Articles du forum</h1>

<?php if (isset($_GET['succes'])): ?>
    <p class="message message-succes">Operation effectuee avec succes.</p>
<?php endif; ?>

<?php if (mysqli_num_rows($result) == 0): ?>
    <p class="message">Aucun article pour le moment.</p>
<?php else: ?>
    <?php foreach ($result as $row): ?>
        <article class="carte-article">
            <h2><?= htmlspecialchars($row['titre']) ?></h2>
            <p class="meta">
                Par <strong><?= htmlspecialchars($row['nom_utilisateur']) ?></strong>
                le <?= date('d/m/Y', strtotime($row['date_publication'])) ?>
                à <?= date('H:i', strtotime($row['date_publication'])) ?>
            </p>
            <p class="corps-article"><?= htmlspecialchars($row['article']) ?></p>

            <?php if (isset($_SESSION['id']) && $_SESSION['id'] == $row['id_utilisateur']): ?>
                <div class="actions-article">
                    <a href="article-edit.php?id=<?= $row['id'] ?>" class="bouton-petit">Modifier</a>
                    <form action="article-delete.php" method="post" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <input type="submit" value="Supprimer" class="bouton-petit bouton-danger"
                               onclick="return confirm('Supprimer cet article ?');">
                    </form>
                </div>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
<?php endif; ?>

<?php include(__DIR__ . '/footer.php'); ?>
