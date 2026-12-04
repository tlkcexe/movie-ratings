<?php
// Κοινές συναρτήσεις της εφαρμογής.
// Η αποθήκευση γίνεται προς το παρόν σε αρχεία JSON (φάκελος data/).
// Στο στάδιο MySQL θα αντικατασταθούν μόνο οι συναρτήσεις αυτού του αρχείου.

session_start();
date_default_timezone_set('Europe/Athens');
require_once __DIR__ . '/config.php';

const DATA_DIR = __DIR__ . '/../data';

/* ---------- Βοηθητικά ---------- */

// Ασφαλής εκτύπωση κειμένου στη σελίδα (προστασία από XSS)
function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/* ---------- Αυθεντικοποίηση διαχειριστή ---------- */

function is_admin(): bool
{
    return !empty($_SESSION['is_admin']);
}

function require_admin(): void
{
    if (!is_admin()) {
        redirect('login.php');
    }
}

function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('index.php');
    }
}

/* ---------- Ανάγνωση και αποθήκευση αρχείων JSON ---------- */

function read_data(string $name): array
{
    $file = DATA_DIR . "/$name.json";
    if (!file_exists($file)) {
        return [];
    }
    $data = json_decode(file_get_contents($file), true);
    return is_array($data) ? $data : [];
}

function write_data(string $name, array $data): void
{
    $json = json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents(DATA_DIR . "/$name.json", $json, LOCK_EX);
}

function next_id(array $rows): int
{
    $ids = array_column($rows, 'id');
    return $ids ? max($ids) + 1 : 1;
}

/* ---------- Ταινίες ---------- */

// Φθίνουσα σειρά δημοσίευσης (οι νεότερες πρώτα)
function get_movies(): array
{
    $movies = read_data('movies');
    usort($movies, fn($a, $b) => $b['id'] <=> $a['id']);
    return $movies;
}

function movie_exists(int $id): bool
{
    foreach (read_data('movies') as $movie) {
        if ($movie['id'] === $id) {
            return true;
        }
    }
    return false;
}

function add_movie(string $title, int $year, string $description): void
{
    $movies = read_data('movies');
    $movies[] = [
        'id' => next_id($movies),
        'title' => $title,
        'year' => $year,
        'description' => $description,
        'created_at' => date('Y-m-d H:i:s'),
    ];
    write_data('movies', $movies);
}

// Διαγράφει την ταινία μαζί με τα σχόλιά της
function delete_movie(int $id): void
{
    $movies = array_filter(read_data('movies'), fn($m) => $m['id'] !== $id);
    write_data('movies', $movies);

    $comments = array_filter(read_data('comments'), fn($c) => $c['movie_id'] !== $id);
    write_data('comments', $comments);
}

/* ---------- Σχόλια ---------- */

// Τα παλαιότερα σχόλια πρώτα
function get_comments(int $movieId): array
{
    $comments = array_filter(read_data('comments'), fn($c) => $c['movie_id'] === $movieId);
    return array_values($comments);
}

function add_comment(int $movieId, string $author, string $comment): void
{
    $comments = read_data('comments');
    $comments[] = [
        'id' => next_id($comments),
        'movie_id' => $movieId,
        'author' => $author,
        'comment' => $comment,
        'created_at' => date('Y-m-d H:i:s'),
    ];
    write_data('comments', $comments);
}
