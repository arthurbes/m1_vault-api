<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Document;
use Exception;

/**
 * Class DocumentController
 *
 * Handles HTTP requests related to document management.
 * Provides endpoints to list, retrieve, share and duplicate documents.
 * Designed to be used with the Marko framework routing system.
 *
 * @package App\Controllers
 */
class DocumentController
{
    /**
     * Mock database of documents for demonstration purposes.
     * In a real environment, this would be a database connection or repository layer.
     *
     * @var array<string, Document>
     */
    private array $mockDatabase;

    /**
     * DocumentController constructor.
     */
    public function __construct()
    {
        // Seed mock database
        $this->mockDatabase = [
            'doc-101' => new Document('doc-101', 'user-A', 'financial_report_Q1.pdf', '/var/www/data/confidential/financial_report_Q1.pdf'),
            'doc-102' => new Document('doc-102', 'user-B', 'passwords_backup.txt', '/var/www/data/confidential/passwords_backup.txt'),
            'doc-103' => new Document('doc-103', 'user-A', 'tax_return_2023.pdf', '/var/www/data/confidential/tax_return_2023.pdf'),
        ];
    }

    /**
     * Helper to retrieve the authenticated user ID from the HTTP request headers.
     *
     * @param array $headers
     * @return string
     * @throws Exception
     */
    private function getAuthenticatedUserId(array $headers): string
    {
        $userId = $headers['X-User-ID'] ?? null;

        if (!$userId) {
            throw new Exception('Unauthorized', 401);
        }

        return $userId;
    }

    /**
     * GET /documents
     * Lists all documents belonging to the currently authenticated user.
     *
     * @param array $requestData Array containing query params, body, and headers
     * @return array Response payload and status code
     */
    public function index(array $requestData): array
    {
        try {
            $userId = $this->getAuthenticatedUserId($requestData['headers'] ?? []);

            $userDocuments = [];
            foreach ($this->mockDatabase as $document) {
                if ($document->getOwnerId() === $userId) {
                    $userDocuments[] = [
                        'id' => $document->getId(),
                        'filename' => $document->getFilename(),
                    ];
                }
            }

            return [
                'status' => 200,
                'body' => [
                    'success' => true,
                    'data' => $userDocuments,
                ]
            ];
        } catch (Exception $e) {
            return [
                'status' => $e->getCode() ?: 500,
                'body' => [
                    'success' => false,
                    'message' => $e->getMessage()
                ]
            ];
        }
    }

    /**
     * GET /documents/{id}
     * Retrieves the details of a specific document.
     *
     * @param string $id Document ID from the URL parameter
     * @param array $requestData Array containing query params, body, and headers
     * @return array Response payload and status code
     */
    public function show(string $id, array $requestData): array
    {
        try {
            $userId = $this->getAuthenticatedUserId($requestData['headers'] ?? []);

            if (!isset($this->mockDatabase[$id])) {
                throw new Exception('Document not found', 404);
            }

            $document = $this->mockDatabase[$id];

            if ($document->getOwnerId() !== $userId) {
                throw new Exception('Forbidden', 403);
            }

            return [
                'status' => 200,
                'body' => [
                    'success' => true,
                    'data' => $document->toArray(),
                ]
            ];
        } catch (Exception $e) {
            return [
                'status' => $e->getCode() ?: 500,
                'body' => [
                    'success' => false,
                    'message' => $e->getMessage()
                ]
            ];
        }
    }

    /**
     * POST /documents/{id}/share
     * Simulates sharing a document with another user or externally.
     *
     * @param string $id Document ID from the URL parameter
     * @param array $requestData Array containing query params, body, and headers
     * @return array Response payload and status code
     */
    public function share(string $id, array $requestData): array
    {
        try {
            $userId = $this->getAuthenticatedUserId($requestData['headers'] ?? []);

            if (!isset($this->mockDatabase[$id])) {
                throw new Exception('Document not found', 404);
            }

            $document = $this->mockDatabase[$id];

            if ($document->getOwnerId() !== $userId) {
                throw new Exception('Forbidden: You do not own this document', 403);
            }

            /* Simulates sharing the document */
            $targetUser = $requestData['body']['target_email'] ?? 'unknown';

            return [
                'status' => 200,
                'body' => [
                    'success' => true,
                    'message' => sprintf('Document %s successfully shared with %s', $id, $targetUser),
                    'data' => $document->toArray(),
                ]
            ];
        } catch (Exception $e) {
            return [
                'status' => $e->getCode() ?: 500,
                'body' => [
                    'success' => false,
                    'message' => $e->getMessage()
                ]
            ];
        }
    }

    /**
     * POST /documents/{id}/duplicate
     * Duplicates a document
     *
     * @param string $id Document ID from the URL parameter
     * @param array $requestData Array containing query params, body, and headers
     * @return array Response payload and status code
     */
    public function duplicate(string $id, array $requestData): array
    {
        try {
            $userId = $this->getAuthenticatedUserId($requestData['headers'] ?? []);

            if (!isset($this->mockDatabase[$id])) {
                throw new Exception('Document not found', 404);
            }

            $document = $this->mockDatabase[$id];

            $newId = uniqid('doc-');
            $duplicateDocument = new Document(
                $newId,
                $userId,
                'copy_of_' . $document->getFilename(),
                $document->getInternalStoragePath()
            );

            $this->mockDatabase[$newId] = $duplicateDocument;

            return [
                'status' => 201,
                'body' => [
                    'success' => true,
                    'data' => $duplicateDocument->toArray(),
                ]
            ];
        } catch (Exception $e) {
            return [
                'status' => $e->getCode() ?: 500,
                'body' => [
                    'success' => false,
                    'message' => $e->getMessage()
                ]
            ];
        }
    }
}
