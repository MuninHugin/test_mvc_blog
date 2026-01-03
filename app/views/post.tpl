{extends file="layout.tpl"}

{block name="page_content"}
    <p class="home-link"><a href="/">Главная</a> / {$post.title}</p>
    <article class="post-article">
        <h1>{$post.title}</h1>
        <p class="post-views"><strong>Просмотров:</strong> {$post.views}</p>
        {if $post.image}
            <div class="post-banner">
                <img src="{$post.image}" alt="{$post.title}">
            </div>
        {/if}
        <div class="post-content">{$post.content}</div>
        <p><strong>Дата публикации:</strong> {$post.created_at|date_format:"%d.%m.%Y"}</p>
    </article>

    {if count($similar)}
        <hr class="post-separator">
        <h2>Похожие статьи</h2>
        <div class="cat-container">
        {foreach $similar as $post}
            <article class="cat-container__item">
                <a href="/post/{$post.id}" class="cat-container__item-img" style="background-image: url({$post.image})"></a>
                <div class="cat-container__item-content">
                    <h3><a href="/post/{$post.id}">{$post.title}</a></h3>
                    <p>{$post.description}</p>
                </div>
            </article>
        {/foreach}
        </div>
    {/if}
{/block}