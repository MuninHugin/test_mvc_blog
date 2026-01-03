<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title|default:'Блог'}</title>
    <link rel="stylesheet" href="/css/main.css">
</head>
<body>
<header class="header"></header>
<main class="main">
    {block name="page_content"}{/block}
</main>
{block name="scripts"}{/block}
<footer class="footer"></footer>
</body>
</html>