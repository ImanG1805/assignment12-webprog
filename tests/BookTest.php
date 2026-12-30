<?php

use App\Book;
use PHPUnit\Framework\TestCase;

class BookTest extends TestCase
{
    public function test_summarize_book(): void
    {
        $raw = [
            'docs' => [
                [
                    'title' => 'Harry Potter',
                    'author_name' => ['J. K. Rowling'],
                    'first_publish_year' => 1997
                ]
            ]
        ];

        $this->assertSame(
            [
                [
                    'title' => 'Harry Potter',
                    'author' => 'J. K. Rowling',
                    'year' => 1997
                ]
            ],
            Book::summarize($raw)
        );
    }

    public function test_empty_result(): void
    {
        $this->assertSame(
            [],
            Book::summarize(['docs' => []])
        );
    }
}