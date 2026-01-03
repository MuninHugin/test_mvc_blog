{foreach $posts as $post}
<article class="post-list">
    <div class="post-list__img">
        <a href="/post/{$post.id}"><img src="{$post.image}" alt="{$post.title}"></a>
    </div>
    <div class="post-list__content">
        <h2><a href="/post/{$post.id}">{$post.title}</a></h2>
        <p>{$post.description}</p>
        <small><strong>Просмотров:</strong> {$post.views} | {$post.created_at|date_format:"%d.%m.%Y"}</small>
    </div>
</article>
{/foreach}