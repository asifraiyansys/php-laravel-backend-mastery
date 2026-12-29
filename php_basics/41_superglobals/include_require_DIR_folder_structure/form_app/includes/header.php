<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?? 'App' ?> - <?= $config['app_name'] ?></title>
</head>
<body>
    <header>
        <h1><?= $config['app_name'] ?></h1>
        <nav>
            <a href="/index.php">Home</a> |
            <a href="/pages/about.php">About</a> |
            <a href="/get.php">GET</a> |
            <a href="/post.php">POST</a>
        </nav>
        <hr>
    </header>