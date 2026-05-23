<?php

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "uses()" function to bind a different classes or traits.
|
*/

// uses(Tests\TestCase::class)->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

class Request
{
    private \App\Controllers\DocumentController $controller;

    public function __construct()
    {
        $this->controller = new \App\Controllers\DocumentController();
    }

    /**
     * Helper to simulate an HTTP request to the DocumentController.
     * This mocks the Marko framework request lifecycle for testing purposes.
     *
     * @param string $method
     * @param string $path
     * @param array $headers
     * @param array $body
     * @return array Response from the controller
     */
    public function simulateRequest(string $method, string $path, array $headers = [], array $body = []): array
    {
        $requestData = [
            'headers' => $headers,
            'body' => $body
        ];

        // Simple router simulation for our endpoints
        if ($method === 'GET' && $path === '/documents') {
            return $this->controller->index($requestData);
        }

        if ($method === 'GET' && preg_match('#^/documents/([^/]+)$#', $path, $matches)) {
            return $this->controller->show($matches[1], $requestData);
        }

        if ($method === 'POST' && preg_match('#^/documents/([^/]+)/share$#', $path, $matches)) {
            return $this->controller->share($matches[1], $requestData);
        }

        if ($method === 'POST' && preg_match('#^/documents/([^/]+)/duplicate$#', $path, $matches)) {
            return $this->controller->duplicate($matches[1], $requestData);
        }

        return [
            'status' => 404,
            'body' => [
                'success' => false,
                'message' => 'Not Found'
            ]
        ];
    }
}
