<?php

namespace App;

class Book
{
    public static function summarize(array $raw): array
    {
        $books = [];

        foreach ($raw['docs'] ?? [] as $book) {
            $books[] = [
                'title' => $book['title'] ?? 'Unknown',
                'author' => $book['author_name'][0] ?? 'Unknown',
                'year' => $book['first_publish_year'] ?? 'Unknown'
            ];
        }

        return $books;
    }
}