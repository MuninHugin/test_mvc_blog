{extends file="layout.tpl"}

{block name="page_content"}
    <p class="home-link"><a href="/">Главная</a> / {$category.name}</p>
    <h1>{$category.name}</h1>
    <h3>{$category.description}</h3>

    <div class="sort-buttons">
        Сортировка:
        <button data-sort="date" class="sort-btn{if $sort == 'date'} active{/if}">По дате</button>
        <button data-sort="views" class="sort-btn{if $sort == 'views'} active{/if}">По просмотрам</button>
    </div>

    <div id="posts-container" class="posts-container">
        {include file="posts_list.tpl"}
    </div>
{/block}

{block name="scripts"}
    <script src="/js/category.js"></script>
{/block}