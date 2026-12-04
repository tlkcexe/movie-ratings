<?php
require_once 'includes/functions.php';

if (is_admin()) {
    redirect('admin.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (hash_equals(ADMIN_USERNAME, $username) && hash_equals(ADMIN_PASSWORD, $password)) {
        session_regenerate_id(true);
        $_SESSION['is_admin'] = true;
        redirect('admin.php');
    }
    set_flash('error', 'Λάθος όνομα χρήστη ή κωδικός.');
    redirect('login.php');
}

$pageTitle = 'Βαθμολογίες Ταινιών - Σύνδεση';
$heading = 'Σύνδεση διαχειριστή';

include 'includes/header.php';
?>
        <h2>Σύνδεση</h2>
        <form action="login.php" method="post">
            <p><label>Όνομα χρήστη:<br>
                <input type="text" name="username" required></label></p>
            <p><label>Κωδικός:<br>
                <input type="password" name="password" required></label></p>
            <p><input type="submit" value="Σύνδεση"></p>
        </form>
<?php include 'includes/footer.php'; ?>
