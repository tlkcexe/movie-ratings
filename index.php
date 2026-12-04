<?php
require_once 'includes/functions.php';

$pageTitle = 'Βαθμολογίες Ταινιών';
$heading = 'Βαθμολογίες Ταινιών';
$movies = get_movies();

include 'includes/header.php';
?>
        <h2>Ταινίες</h2>

        <?php if (!$movies): ?>
            <p class="empty">Δεν υπάρχουν ταινίες ακόμα. Ο διαχειριστής μπορεί να προσθέσει την πρώτη από τη σελίδα Διαχείριση.</p>
        <?php endif; ?>

        <?php foreach ($movies as $movie): ?>
            <?php $comments = get_comments($movie['id']); ?>
            <article id="movie-<?= $movie['id'] ?>">
                <h3><?= e($movie['title']) ?> (<?= e($movie['year']) ?>)</h3>
                <p><?= nl2br(e($movie['description'])) ?></p>

                <h4>Σχόλια (<?= count($comments) ?>)</h4>
                <?php if ($comments): ?>
                    <ul>
                        <?php foreach ($comments as $comment): ?>
                            <li><strong><?= e($comment['author']) ?>:</strong> <?= e($comment['comment']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>Δεν υπάρχουν σχόλια ακόμα. Γράψε το πρώτο.</p>
                <?php endif; ?>

                <form action="add-comment.php" method="post">
                    <input type="hidden" name="movie_id" value="<?= $movie['id'] ?>">
                    <p><label>Όνομα:<br>
                        <input type="text" name="author" maxlength="50" required></label></p>
                    <p><label>Σχόλιο:<br>
                        <textarea name="comment" rows="3" cols="40" maxlength="500" required></textarea></label></p>
                    <p><input type="submit" value="Υποβολή σχολίου"></p>
                </form>
            </article>
        <?php endforeach; ?>
<?php include 'includes/footer.php'; ?>
