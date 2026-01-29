{if $pagination.pages > 1}
    <nav class="pagination" aria-label="Pagination">
        {if $pagination.page > 1}
            <a href="?page={$pagination.page - 1}&sort={$sort|escape}" class="page pagination__link">&larr; Prev</a>
        {/if}
        <span class="pagination__status">Page {$pagination.page} of {$pagination.pages}</span>
        {if $pagination.page < $pagination.pages}
            <a href="?page={$pagination.page + 1}&sort={$sort|escape}" class="page pagination__link">Next &rarr;</a>
        {/if}
    </nav>
{/if}
