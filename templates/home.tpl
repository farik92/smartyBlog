{extends file='layouts/base.tpl'}

{block name='content'}
    <section class="home">
        {if $categoryBlocks|@count == 0}
            <p class="home__empty">No posts published yet.</p>
        {else}
            <div class="home__categories">
                {foreach $categoryBlocks as $block}
                    {include file='partials/category_block.tpl' block=$block}
                {/foreach}
            </div>
        {/if}
    </section>
{/block}
