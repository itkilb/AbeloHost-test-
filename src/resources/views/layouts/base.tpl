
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

    {block name="styles"}{/block}
</head>
<body>

{include file="components/header.tpl"}

<main class="container">
    {block name="content"}{/block}
</main>

{include file="components/footer.tpl"}

{block name="scripts"}{/block}

</body>
</html>
