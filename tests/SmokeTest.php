<?php

declare(strict_types=1);

/**
 * SmokeTest.php
 *
 * Validates the 'happy path' functionality of the Secure Vault API.
 * Ensuring a user can list and read their documents correctly.
 */

it('can list user documents', function () {
    $request = new Request();

    $headers = ['X-User-ID' => 'user-A'];

    $response = $request->simulateRequest('GET', '/documents', $headers);

    expect($response['status'])->toBe(200)
        ->and($response['body']['success'])->toBeTrue()
        ->and($response['body']['data'])->toBeArray()
        ->and($response['body']['data'])->toHaveCount(2); // user-A has 2 docs in mock DB

    $firstDoc = $response['body']['data'][0];
    expect($firstDoc['id'])->toBe('doc-101')
        ->and($firstDoc['filename'])->toBe('financial_report_Q1.pdf');
});

it('can retrieve details of a document', function () {
    $request = new Request();

    $headers = ['X-User-ID' => 'user-A'];
    $documentId = 'doc-101';

    $response = $request->simulateRequest('GET', '/documents/' . $documentId, $headers);

    expect($response['status'])->toBe(200)
        ->and($response['body']['success'])->toBeTrue()
        ->and($response['body']['data']['id'])->toBe('doc-101')
        ->and($response['body']['data']['filename'])->toBe('financial_report_Q1.pdf');
});

it('can share a document', function () {
    $request = new Request();

    $headers = ['X-User-ID' => 'user-B'];
    $documentId = 'doc-102';
    $body = ['target_email' => 'partner@example.com'];

    $response = $request->simulateRequest('POST', '/documents/' . $documentId . '/share', $headers, $body);

    expect($response['status'])->toBe(200)
        ->and($response['body']['success'])->toBeTrue()
        ->and($response['body']['message'])->toContain('successfully shared')
        ->and($response['body']['data']['id'])->toBe('doc-102')
        ->and($response['body']['data']['filename'])->toBe('passwords_backup.txt');
});

it('can duplicate a document', function () {
    $request = new Request();

    $headers = ['X-User-ID' => 'user-A'];
    $documentId = 'doc-101';

    $response = $request->simulateRequest('POST', '/documents/' . $documentId . '/duplicate', $headers);

    expect($response['status'])->toBe(201)
        ->and($response['body']['success'])->toBeTrue()
        ->and($response['body']['data']['id'])->not->toBe('doc-101')
        ->and($response['body']['data']['owner_id'])->toBe('user-A')
        ->and($response['body']['data']['filename'])->toContain('copy_of_');
});

it('cannot duplicate an unexistent document', function () {
    $request = new Request();

    $headers = ['X-User-ID' => 'user-A'];
    $documentId = 'doc-999';

    $response = $request->simulateRequest('POST', '/documents/' . $documentId . '/duplicate', $headers);

    expect($response['status'])->toBe(404)
        ->and($response['body']['success'])->toBeFalse()
        ->and($response['body']['message'])->toContain('Document not found');
});

it('cannot access a document without user id', function () {
    $request = new Request();

    $headers = [];
    $documentId = 'doc-101';

    $response = $request->simulateRequest('GET', '/documents/' . $documentId, $headers);

    expect($response['status'])->toBe(401)
        ->and($response['body']['success'])->toBeFalse()
        ->and($response['body']['message'])->toContain('Unauthorized');
});
