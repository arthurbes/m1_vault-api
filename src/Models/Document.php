<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Class Document
 *
 * Represents a secure document within the Secure Vault.
 *
 * @package App\Models
 */
class Document
{
    /**
     * Document ID.
     * @var string
     */
    private string $id;

    /**
     * User ID who owns the document.
     * @var string
     */
    private string $ownerId;

    /**
     * Display name of the document.
     * @var string
     */
    private string $filename;

    /**
     * The physical path on the internal server storage.
     * @var string
     */
    private string $internalStoragePath;

    /**
     * Document constructor.
     *
     * @param string $id
     * @param string $ownerId
     * @param string $filename
     * @param string $internalStoragePath
     */
    public function __construct(string $id, string $ownerId, string $filename, string $internalStoragePath)
    {
        $this->id = $id;
        $this->ownerId = $ownerId;
        $this->filename = $filename;
        $this->internalStoragePath = $internalStoragePath;
    }

    /**
     * Retrieves the document ID.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * Retrieves the owner ID.
     *
     * @return string
     */
    public function getOwnerId(): string
    {
        return $this->ownerId;
    }

    /**
     * Retrieves the filename.
     *
     * @return string
     */
    public function getFilename(): string
    {
        return $this->filename;
    }

    /**
     * Retrieves the internal storage path.
     *
     * @return string
     */
    public function getInternalStoragePath(): string
    {
        return $this->internalStoragePath;
    }

    /**
     * Converts the document model into an array representation for JSON serialization.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'owner_id' => $this->ownerId,
            'filename' => $this->filename,
            'internal_storage_path' => $this->internalStoragePath,
        ];
    }
}
