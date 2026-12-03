<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Client\ConnectionException;

class BookApiController extends Controller
{
    public function lookup(Request $request)
    {
        // Authorization
        Gate::authorize('create', Book::class);

        // Validate request
        $data = $request->validate([
            'isbn' => 'required|string|max:30',
        ]);

        // Remove spaces and hyphens
        $isbn = strtoupper(
            preg_replace('/[\s-]/', '', $data['isbn'])
        );

        // Validate ISBN
        if (!$this->isValidIsbn($isbn)) {
            return response()->json([
                'message' => 'Enter a valid ISBN-10 or ISBN-13.',
            ], 422);
        }

        try {

            $key = 'ISBN:' . $isbn;

            // Connect to Open Library API
            $response = Http::acceptJson()
                ->connectTimeout(3)
                ->timeout(8)
                ->get(
                    config(
                        'services.openlibrary.url',
                        'https://openlibrary.org/api/books'
                    ),
                    [
                        'bibkeys' => $key,
                        'format' => 'json',
                        'jscmd' => 'data',
                    ]
                );

            // Handle unsuccessful API response
            if (!$response->successful()) {
                return response()->json([
                    'message' =>
                        'Open Library is unavailable. Enter details manually.',
                ], 503);
            }

            $book = $response->json($key);

            // Check if book exists
            if (!is_array($book) || empty($book['title'])) {
                return response()->json([
                    'message' =>
                        'Book not found. Enter details manually.',
                ], 404);
            }

            // Extract publication year
            preg_match(
                '/\b[12][0-9]{3}\b/',
                $book['publish_date'] ?? '',
                $year
            );

            // Return book information
            return response()->json([

                'isbn' => $isbn,

                'title' => $book['title'] ?? '',

                'author' => implode(
                    ', ',
                    array_column(
                        $book['authors'] ?? [],
                        'name'
                    )
                ),

                'publisher' => implode(
                    ', ',
                    array_column(
                        $book['publishers'] ?? [],
                        'name'
                    )
                ),

                'publication_year' => $year[0] ?? '',

            ]);

        } catch (ConnectionException $e) {

            return response()->json([
                'message' =>
                    'Connection timed out. Please try again or enter details manually.',
            ], 503);

        }
    }

    /*
    |--------------------------------------------------------------------------
    | ISBN Validation
    |--------------------------------------------------------------------------
    */

    private function isValidIsbn(string $isbn): bool
    {
        // ISBN-10 validation
        if (preg_match('/^[0-9]{9}[0-9X]$/', $isbn)) {

            $sum = 0;

            for ($i = 0; $i < 10; $i++) {

                $digit = $isbn[$i] === 'X'
                    ? 10
                    : (int) $isbn[$i];

                $sum += $digit * (10 - $i);
            }

            return $sum % 11 === 0;
        }

        // ISBN-13 validation
        if (preg_match('/^[0-9]{13}$/', $isbn)) {

            $sum = 0;

            for ($i = 0; $i < 13; $i++) {

                $sum += (int) $isbn[$i]
                    * ($i % 2 === 0 ? 1 : 3);
            }

            return $sum % 10 === 0;
        }

        return false;
    }
}
