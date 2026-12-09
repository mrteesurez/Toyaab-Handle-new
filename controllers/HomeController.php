<?php
/**
 * Homepage + static informational pages.
 */

declare(strict_types=1);

function home_index(): void
{
    th_view('home', [
        'title'       => 'Toyaab Handle - Claim your digital identity',
        'description' => 'Claim your unique @handle on Toyaab and build a public digital identity page.',
    ]);
}

/** Simple health check used during development and deployment. */
function home_health(): void
{
    $payload = [
        'app'      => th_config('app.name'),
        'status'   => 'ok',
        'database' => th_db_available() ? 'connected' : 'unavailable',
        'time'     => gmdate('c'),
    ];

    if (th_config('app.debug')) {
        $payload['env'] = th_config('app.env');
        $payload['php'] = PHP_VERSION;
    }

    th_json($payload);
}
