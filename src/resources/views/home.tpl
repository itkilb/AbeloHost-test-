
{extends file="layouts/base.tpl"}

{block name="title"}
    Главная — DevBlog
{/block}

{block name="content"}

    <h1 class="page-title">Последние статьи</h1>

    {foreach $categories as $category}

        <section class="category-section">

            <div class="category-section__header">
                <h2 class="category-section__title">
                    {$category.name}
                </h2>

                <a
                        href="/category/{$category.id}"
                        class="category-section__link"
                >
                    Все статьи
                </a>
            </div>

            <p class="category-section__description">
                {$category.description}
            </p>

            <div class="article-grid">
                {foreach $category.articles as $article}

                    {include
                    file="components/article-card.tpl"
                    article=$article
                    }

                {/foreach}
            </div>

        </section>

        {foreachelse}

        <p class="empty-state">
            Пока нет опубликованных статей.
        </p>

    {/foreach}

{/block}
