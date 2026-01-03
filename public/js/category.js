document.addEventListener('DOMContentLoaded', () => {
    const categoryId = window.location.pathname.split('/').pop();
    const container = document.getElementById('posts-container');
    const paginationEl = document.getElementById('pagination');

    async function loadPosts(sort) {
        const res = await fetch(`/api/category/${categoryId}/posts?sort=${sort}`);
        const html = await res.text();
        container.innerHTML = html;
    }

    // Сортировка
    document.querySelectorAll('.sort-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const sort = btn.dataset.sort;
            loadPosts(sort);
            document.querySelectorAll('.sort-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });
});