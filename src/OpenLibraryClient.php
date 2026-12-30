<?php

namespace App;

class OpenLibraryClient
{
    public function search(string $query): array
    {
        $url = 'https://openlibrary.org/search.json?q='
            . urlencode($query)
            . '&limit=5&fields=title,author_name,first_publish_year';

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 20,
                'header' => "User-Agent: BookFinder/1.0\r\n"
            ]
        ]);

        $response = file_get_contents($url, false, $context);

        if ($response === false) {
            throw new \RuntimeException('API request failed.');
        }

        return json_decode($response, true, 512, JSON_THROW_ON_ERROR);
    }
}