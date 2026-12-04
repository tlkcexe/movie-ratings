<?php
require_once 'includes/functions.php';
require_admin();

$pageTitle = 'Βαθμολογίες Ταινιών - Διαχείριση';
$heading = 'Βαθμολογίες Ταινιών - Σελίδα διαχειριστή';
$movies = get_movies();

include 'includes/header.php';
?>
        <h2>Υπάρχουσες ταινίες</h2>

        <?php if ($movies): ?>
            <table>
                <tr>
                    <th>Τίτλος</th>
                    <th>Έτος</th>
                    <th>Περιγραφή</th>
                    <th>Ενέργειες</th>
                </tr>
                <?php foreach ($movies as $movie): ?>
                    <tr>
                        <td><?= e($movie['title']) ?></td>
                        <td><?= e($movie['year']) ?></td>
                        <td><?= e(mb_strimwidth($movie['description'], 0, 80, '...')) ?></td>
                        <td>
                            <form action="delete.php" method="post" class="inline">
                                <input type="hidden" name="id" value="<?= $movie['id'] ?>">
                                <button type="submit" class="link-danger">Διαγραφή</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p class="empty">Δεν υπάρχουν ταινίες. Πρόσθεσε την πρώτη με τη φόρμα παρακάτω.</p>
        <?php endif; ?>

        <h2>Προσθήκη νέας ταινίας</h2>
        <form action="add-movie.php" method="post">
            <p><label>Τίτλος:<br>
                <input type="text" name="title" maxlength="100" required></label></p>
            <p><label>Έτος:<br>
                <input type="number" name="year" min="1888" max="2100" required></label></p>
            <p><label>Περιγραφή:<br>
                <textarea name="description" rows="5" cols="50" maxlength="1000" required></textarea></label></p>
            <p><input type="submit" value="Προσθήκη ταινίας"></p>
        </form>
<?php include 'includes/footer.php'; ?>
