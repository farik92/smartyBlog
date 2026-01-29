{extends file='layouts/base.tpl'}

{block name='content'}
    <article class="post-full">
        <div class="post-hero">
            <img class="post-hero__image" src="{$post.image|escape}" alt="{$post.title|escape}">
        </div>
        <h1 class="post-title">{$post.title|escape}</h1>
        <p class="post-meta">
            {$post.published_at|escape} · Views: {$post.views|escape}
        </p>
        <p class="post-description">{$post.description|escape}</p>
        <div class="post-body">{$post.body_html nofilter}</div>
        <div class="post-categories">
            {foreach $categories as $category}
                <a class="post-category" href="/category/{$category.slug|escape}">{$category.name|escape}</a>
            {/foreach}
        </div>
    </article>

    <section class="related">
        <h2 class="related__title">Related posts</h2>
        {$relatedHtml nofilter}
    </section>
{/block}
