<section class="category-block">
    <div class="category-info">
        <div class="category-info__text">
            <h2 class="category-info__title">{$block.category.name|escape}</h2>
            <p class="category-info__description">{$block.category.description|escape}</p>
        </div>
        <a class="category-info__action" href="/category/{$block.category.slug|escape}">All posts</a>
    </div>
    <div class="post-grid category-block__posts">
        {foreach $block.posts as $post}
            {include file='partials/post_card.tpl' post=$post}
        {/foreach}
    </div>
</section>
