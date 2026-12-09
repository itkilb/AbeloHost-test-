
<article class="article-card">
    <a
            href="/article/{$article.id}"
            class="article-card__image-link"
    >
        <img
                src="{$article.image}"
                alt="{$article.title}"
                class="article-card__image"
                loading="lazy"
        >
    </a>

    <div class="article-card__body">
        <h3 class="article-card__title">
            <a href="/article/{$article.id}">
                {$article.title}
            </a>
        </h3>

        <p class="article-card__description">
            {$article.description}
        </p>

        <div class="article-card__meta">
            <time datetime="{$article.published_at|date_format:'%Y-%m-%dT%H:%M:%S'}">
                {$article.published_at|date_format:"%d.%m.%Y"}
            </time>

            <span class="article-card__views">
                Просмотров: {$article.views}
            </span>
        </div>
    </div>
</article>
