{extends file="layouts/base.tpl"}

{block name="title"}{$category.name} — DevBlog{/block}

{block name="content"}
    <div class="page-intro">
        <div class="eyebrow">Категория</div>
        <h1>{$category.name}</h1>
        <p>{$category.description}</p>
    </div>
    <p class="category-count">Статей: {$total}</p>

    <form class="sort-form" method="get" action="/category/{$category.id}">
        <label for="sort">Сортировка</label>
        <select id="sort" name="sort">
            <option value="date"{if $sort == 'date'} selected{/if}>По дате публикации</option>
            <option value="views"{if $sort == 'views'} selected{/if}>По просмотрам</option>
        </select>
        <button type="submit">Применить</button>
    </form>

    <div class="article-grid">
        {foreach $articles as $article}
            {include file="components/article-card.tpl" article=$article}
        {foreachelse}
            <p>В этой категории пока нет опубликованных статей.</p>
        {/foreach}
    </div>

    {if $totalPages > 1}
        <nav class="pagination" aria-label="Страницы статей">
            {if $page > 1}
                <a href="/category/{$category.id}?sort={$sort}&amp;page=1">Первая</a>
                <a href="/category/{$category.id}?sort={$sort}&amp;page={$page - 1}" rel="prev">Назад</a>
            {/if}
            {foreach $pages as $number}
                {if $number == $page}
                    <span aria-current="page">{$number}</span>
                {else}
                    <a href="/category/{$category.id}?sort={$sort}&amp;page={$number}">{$number}</a>
                {/if}
            {/foreach}
            {if $page < $totalPages}
                <a href="/category/{$category.id}?sort={$sort}&amp;page={$page + 1}" rel="next">Далее</a>
                <a href="/category/{$category.id}?sort={$sort}&amp;page={$totalPages}">Последняя</a>
            {/if}
        </nav>
    {/if}
{/block}
