<?php

declare(strict_types=1);

namespace App;

use App\Controllers\DocumentController;

/**
 * Class Routes
 *
 * Mock routing definition for the Marko framework.
 * Maps incoming HTTP requests to their corresponding controller methods.
 *
 * @package App
 */
class Routes
{
    /**
     * Define the application routes.
     *
     * @return array
     */
    public static function define(): array
    {
        return [
            // GET /documents - Lists documents for the authenticated user
            [
                'method' => 'GET',
                'path' => '/documents',
                'handler' => [DocumentController::class, 'index']
            ],

            // GET /documents/{id} - Gets details of a specific document
            [
                'method' => 'GET',
                'path' => '/documents/{id}',
                'handler' => [DocumentController::class, 'show']
            ],

            // POST /documents/{id}/share - Simulates sharing a document
            [
                'method' => 'POST',
                'path' => '/documents/{id}/share',
                'handler' => [DocumentController::class, 'share']
            ],

            // POST /documents/{id}/duplicate - Duplicates a document
            [
                'method' => 'POST',
                'path' => '/documents/{id}/duplicate',
                'handler' => [DocumentController::class, 'duplicate']
            ]
        ];
    }
}
