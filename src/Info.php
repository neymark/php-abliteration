<?php

/**
 * abliteration - PHP wrapper for abliteration.org catalog API
 *
 * Status: namespace-reservation stub. A real PHP client is planned; for now
 * use the HTTP API directly or the Node.js CLI:
 *
 *   npm install -g @abliteration/cli
 *   abl login
 *   abl models --method M4 --limit 5
 *
 * The HTTP API is documented at https://abliteration.org/api and requires
 * no client: a Bearer token in the Authorization header is all it needs.
 */

declare(strict_types=1);

namespace Abliteration;

/**
 * Placeholder for the PHP client. See https://abliteration.org/api for the
 * current API surface. A real client will land in a future release.
 */
final class Info
{
    /** Package version, matches composer.json. */
    public const VERSION = '0.0.1';

    /** URL of the machine-readable OpenAPI specification. */
    public const OPENAPI_URL = 'https://abliteration.org/api/v1/openapi.json';

    /** URL of the human-readable API documentation. */
    public const DOCS_URL = 'https://abliteration.org/api';

    /** Suggested install command for the working (Node.js) CLI. */
    public const CLI_INSTALL = 'npm install -g @abliteration/cli';
}
