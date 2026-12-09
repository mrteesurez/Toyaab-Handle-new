<?php /** Shared page head + site header. Expects $title and $description. */ ?>
<?php $thUser = function_exists('th_auth_user') ? th_auth_user() : null; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <meta property="og:site_name" content="<?= e((string) th_config('app.name', 'Toyaab Handle')) ?>">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:type" content="<?= e((string) ($og_type ?? 'website')) ?>">
    <meta name="twitter:card" content="<?= e((string) ($twitter_card ?? (!empty($og_image) ? 'summary_large_image' : 'summary'))) ?>">
    <meta name="twitter:title" content="<?= e($title) ?>">
    <meta name="twitter:description" content="<?= e($description) ?>">
<?php if (!empty($robots)): ?>
    <meta name="robots" content="<?= e($robots) ?>">
<?php endif; ?>
<?php if (!empty($canonical)): ?>
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
<?php endif; ?>
<?php if (!empty($profile_username)): ?>
    <meta property="profile:username" content="<?= e($profile_username) ?>">
<?php endif; ?>
<?php if (!empty($og_image)): ?>
    <meta property="og:image" content="<?= e($og_image) ?>">
    <meta name="twitter:image" content="<?= e($og_image) ?>">
<?php if (!empty($og_image_alt)): ?>
    <meta property="og:image:alt" content="<?= e($og_image_alt) ?>">
    <meta name="twitter:image:alt" content="<?= e($og_image_alt) ?>">
<?php endif; ?>
<?php endif; ?>
<?php if (!empty($json_ld) && is_array($json_ld)): ?>
    <script type="application/ld+json"><?= json_encode($json_ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?></script>
<?php endif; ?>
    <link rel="icon" href="<?= e(th_asset('/assets/images/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(th_asset('/assets/css/main.css')) ?>">
<?php if (!empty($discovery_styles)): ?>
    <link rel="stylesheet" href="<?= e(th_asset('/assets/css/discovery.css')) ?>">
<?php endif; ?>
<?php if (!empty($admin_styles)): ?>
    <link rel="stylesheet" href="<?= e(th_asset('/assets/css/admin.css')) ?>">
<?php endif; ?>
</head>
<body>
<header class="site-header">
    <a class="brand" href="/">
        <span class="brand-mark">@</span>
        <span class="brand-name">Toyaab <strong>Handle</strong></span>
    </a>
    <nav class="site-nav">
        <a href="/search">Find a handle</a>
        <?php if ($thUser !== null): ?>
            <?php if (!empty($thUser['username'])): ?>
                <a href="<?= e(th_handle_url($thUser['username_display'])) ?>">@<?= e($thUser['username_display']) ?></a>
            <?php else: ?>
                <a href="/claim">Claim your handle</a>
            <?php endif; ?>
            <a href="/dashboard">Dashboard</a>
            <?php if (function_exists('th_is_admin') && th_is_admin($thUser)): ?>
                <a href="/admin">Admin</a>
            <?php endif; ?>
            <form class="nav-form" method="post" action="/logout">
                <?= th_csrf_field() ?>
                <button class="btn" type="submit">Sign out</button>
            </form>
        <?php else: ?>
            <a href="/login">Sign in</a>
            <a class="btn btn-primary" href="/register">Claim your handle</a>
        <?php endif; ?>
    </nav>
</header>
<main class="site-main">
