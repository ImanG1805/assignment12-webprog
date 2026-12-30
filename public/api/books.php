<?php

require __DIR__ . '/../../vendor/autoload.php';

use App\Book;
use App\OpenLibraryClient;

header('Content-Type: application/json');

$query = $_GET['q'] ?? 'Harry Potter';

try {
    $raw = (new OpenLibraryClient())->search($query);

    echo json_encode(Book::summarize($raw));

} catch (Throwable $e) {
    http_response_code(502);

    echo json_encode([
        'error' => 'Could not load books.'
    ]);
}