<div class="post-grid related__posts">
    {if $related|@count == 0}
        <p class="related__empty">No related posts yet.</p>
    {else}
        {foreach $related as $post}
            {include file='partials/post_card.tpl' post=$post}
        {/foreach}
    {/if}
</div>
