<article class="post-card">
    <a class="post-card__link" href="/post/{$post.slug|escape}">
        {if $post.image}
            <div class="post-thumb">
                <img class="post-thumb__image" src="{$post.image|escape}" alt="{$post.title|escape}">
            </div>
        {/if}
        <h3 class="post-card__title">{$post.title|escape}</h3>
        <p class="post-card__description">{$post.description|escape}</p>
        <span class="post-card__meta">{$post.published_at|escape}</span>
        <span class="post-card__more">Continue reading</span>
    </a>
</article>
