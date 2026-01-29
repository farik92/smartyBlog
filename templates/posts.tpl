{extends file='layouts/base.tpl'}

{block name='content'}
    <section class="posts-page">
        <header class="posts-page__header">
            <h1 class="posts-page__title">All posts</h1>
            <p class="posts-page__subtitle">A complete list of blog posts.</p>
        </header>

        <div class="sort-bar">
            <span class="sort-bar__label">Sort by:</span>
            <a href="?sort=date" class="sort-bar__link {if $sort == 'date'}is-active{/if}">Newest</a>
            <a href="?sort=views" class="sort-bar__link {if $sort == 'views'}is-active{/if}">Most views</a>
        </div>

        <div class="post-grid posts-page__grid">
            {if $posts|@count == 0}
                <p class="posts-page__empty">No posts yet.</p>
            {else}
                {foreach $posts as $post}
                    {include file='partials/post_card.tpl' post=$post}
                {/foreach}
            {/if}
        </div>

        {include file='partials/pagination.tpl' pagination=$pagination}
    </section>
{/block}
