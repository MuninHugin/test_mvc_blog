{extends file="layout.tpl"}

{block name="page_content"}
    <h1>Категории</h1>
    {foreach $categories as $cat}
        <section class="home-section">
            <h2>{$cat.name}</h2>
            <p class="cat-description">{$cat.description}</p>
            <div class="cat-container">
            {foreach $cat.latest_posts as $post}
                <article class="cat-container__item">
                    <a href="/post/{$post.id}" class="cat-container__item-img" style="background-image: url({$post.image})"></a>
                    <div class="cat-container__item-content">
                        <h3><a href="/post/{$post.id}">{$post.title}</a></h3>
                        <p>{$post.description}</p>
                    </div>
                </article>
            {/foreach}
            </div>
            <a href="/category/{$cat.id}" class="cat-link">Все статьи &rarr;</a>
        </section>
    {/foreach}
{/block}