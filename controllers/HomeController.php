<?php
/**
 * Homepage + static informational pages.
 */

declare(strict_types=1);

function home_index(): void
{
    $isAnonymous = !function_exists('th_auth_user') || th_auth_user() === null;
    if ($isAnonymous) {
        th_public_cache_headers(600);
    }

    $siteUrl = th_url('/');
    $jsonLd  = [
        '@context' => 'https://schema.org',
        '@type'    => 'WebSite',
        'name'     => th_config('app.name', 'Toyaab Handle'),
        'url'      => $siteUrl,
        'description' => 'Claim your unique @handle on Toyaab and build a clean, fast public digital identity page.',
        'potentialAction' => [
            '@type'       => 'SearchAction',
            'target'      => th_url('/search') . '?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];

    th_view('home', [
        'title'       => 'Toyaab Handle - Claim your digital identity',
        'description' => 'Claim your unique @handle on Toyaab and build a clean, fast public digital identity page with your bio and links.',
        'canonical'   => $siteUrl,
        'og_type'     => 'website',
        'twitter_card'=> 'summary',
        'json_ld'     => $jsonLd,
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
