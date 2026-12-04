<?php
require_once 'includes/functions.php';
require_admin();
require_post();

$title = trim($_POST['title'] ?? '');
$year = filter_var($_POST['year'] ?? '', FILTER_VALIDATE_INT);
$description = trim($_POST['description'] ?? '');

if ($title === '' || $description === '' || $year === false || $year < 1888 || $year > 2100) {
    set_flash('error', 'Συμπλήρωσε σωστά τον τίτλο, το έτος και την περιγραφή.');
    redirect('admin.php');
}

add_movie(mb_substr($title, 0, 100), $year, mb_substr($description, 0, 1000));
set_flash('success', 'Η ταινία προστέθηκε.');
redirect('admin.php');
