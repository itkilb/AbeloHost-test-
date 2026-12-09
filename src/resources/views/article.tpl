{extends file="layouts/base.tpl"}

{block name="title"}{$article.title} — DevBlog{/block}

{block name="content"}
    <article class="article">
        <h1>{$article.title}</h1>
        <img src="{$article.image}" alt="{$article.title}" class="article__image">
        <p class="article__description">{$article.description}</p>
        <p>
            <time datetime="{$article.published_at|date_format:'%Y-%m-%dT%H:%M:%S'}">
                {$article.published_at|date_format:'%d.%m.%Y'}
            </time>
            <span>Просмотров: {$article.views}</span>
        </p>
        <ul aria-label="Категории статьи">
            {foreach $categories as $category}
                <li><a href="/category/{$category.id}">{$category.name}</a></li>
            {/foreach}
        </ul>
        <div class="article__content" style="white-space: pre-wrap">{$article.content}</div>
    </article>

    {if $relatedArticles}
        <section aria-labelledby="related-title">
            <h2 id="related-title">Похожие статьи</h2>
            <div class="article-grid">
                {foreach $relatedArticles as $relatedArticle}
                    {include file="components/article-card.tpl" article=$relatedArticle}
                {/foreach}
            </div>
        </section>
    {/if}
{/block}
