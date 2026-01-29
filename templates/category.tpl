{extends file='layouts/base.tpl'}

{block name='content'}
    <section class="category-page">
        <header class="category-header">
            <h1 class="category-title">{$category.name|escape}</h1>
            <p class="category-description">{$category.description|escape}</p>
        </header>

        <div class="sort-bar">
            <span class="sort-bar__label">Sort by:</span>
            <a href="?sort=date" class="sort-bar__link {if $sort == 'date'}is-active{/if}">Newest</a>
            <a href="?sort=views" class="sort-bar__link {if $sort == 'views'}is-active{/if}">Most views</a>
        </div>

        <div class="post-grid category-posts">
            {if $posts|@count == 0}
                <p class="category-empty">No posts in this category yet.</p>
            {else}
                {foreach $posts as $post}
                    {include file='partials/post_card.tpl' post=$post}
                {/foreach}
            {/if}
        </div>

        {include file='partials/pagination.tpl' pagination=$pagination}
    </section>
{/block}
