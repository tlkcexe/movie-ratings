<?php
require_once 'includes/functions.php';
require_admin();
require_post();

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || !movie_exists($id)) {
    set_flash('error', 'Η ταινία δεν βρέθηκε.');
    redirect('admin.php');
}

delete_movie($id);
set_flash('success', 'Η ταινία διαγράφηκε.');
redirect('admin.php');
