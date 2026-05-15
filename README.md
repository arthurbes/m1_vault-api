# Secure Vault API (Vulnerable Target)

**⚠️ IMPORTANT: This repository contains intentionally vulnerable code. It was developed as a hands-on lab for security challenges and DOES NOT reflect the actual coding skills of the author or proper production practices. Do not use this in production environments! ⚠️**

## About the Project

The **Vault API** is a simplified document management service. It exposes endpoints to list, view, share, and duplicate confidential user files. The project is built on PHP and the Marko micro-framework, using a simple architecture designed to serve as a target for automated security testing and vulnerability analysis.

## Tech Stack

- **Language:** PHP 8.5+
- **Framework:** Marko Framework (0.6.0)
- **Testing:** Pest PHP
- **Infrastructure:** Docker (Containerized environment provided in the repository)

## Available Endpoints

The system expects authentication via the `X-User-ID` header.

- `GET /documents` - Lists the authenticated user's documents.
- `GET /documents/{id}` - Retrieves details of a specific document (validates ownership).
- `POST /documents/{id}/share` - Simulates sharing a document with third parties (validates ownership).
- `POST /documents/{id}/duplicate` - Duplicates a document into the user's "Vault".

## Intentional Vulnerabilities (Spoilers!)

To allow security tests (and challenge authors) to work, this system contains purposely built architectural flaws:

1. **Insecure Direct Object Reference (IDOR):** The duplication endpoint (`POST /documents/{id}/duplicate`) fails to validate if the requesting user is the true owner of the source document. This allows an attacker to copy someone else's document into their own account.
2. **Sensitive Data Leakage:** The duplication flow will leak internal system storage paths and metadata (e.g., `/var/www/data/confidential/...`) in the API response when the copied object is inspected.

## How to Run and Test

Install dependencies (development/testing environment):

```bash
composer install
```

Run the validation test suite using Pest:

```bash
composer test
# or
./vendor/bin/pest
```

To use the application via Docker (which provides an isolated environment to run tests or explore via terminal):

```bash
# Build the image
docker build -t vault-api .

# Run the test suite inside the container
docker run --rm vault-api vendor/bin/pest

# Or enter the container interactively to use curl or explore
docker run -it vault-api
```
