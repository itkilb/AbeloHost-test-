
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">

    <meta
            name="viewport"
            content="width=device-width, initial-scale=1"
    >

    <title>
        {block name="title"}Блог{/block}
    </title>

    <link rel="stylesheet" href="/assets/css/app.css">

    {block name="styles"}{/block}
</head>
<body>
<a href="#main-content" class="skip-link">Перейти к содержимому</a>

{include file="components/header.tpl"}

<main id="main-content" class="container">
    {block name="content"}{/block}
</main>

{include file="components/footer.tpl"}

{block name="scripts"}{/block}

</body>
</html>
