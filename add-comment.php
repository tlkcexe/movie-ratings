<?php
require_once 'includes/functions.php';
require_post();

$movieId = filter_var($_POST['movie_id'] ?? '', FILTER_VALIDATE_INT);
$author = trim($_POST['author'] ?? '');
$comment = trim($_POST['comment'] ?? '');

if ($movieId === false || !movie_exists($movieId)) {
    set_flash('error', 'Η ταινία δεν βρέθηκε.');
    redirect('index.php');
}

if ($author === '' || $comment === '') {
    set_flash('error', 'Συμπλήρωσε όνομα και σχόλιο.');
    redirect("index.php#movie-$movieId");
}

add_comment($movieId, mb_substr($author, 0, 50), mb_substr($comment, 0, 500));
set_flash('success', 'Το σχόλιό σου προστέθηκε.');
redirect("index.php#movie-$movieId");
