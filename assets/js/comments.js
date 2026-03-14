document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('[data-comment-form]');
    const list = document.getElementById('comments-list');
    const status = document.querySelector('[data-comment-status]');

    if (!form || !list || !status) {
        return;
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        status.textContent = 'Отправляем комментарий...';

        try {
            const response = await fetch(`${window.APP_CONFIG.basePath}/add_comment.php`, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'fetch',
                },
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Не удалось добавить комментарий.');
            }

            const emptyState = list.querySelector('[data-comment-empty]');
            if (emptyState) {
                emptyState.remove();
            }

            list.insertAdjacentHTML('afterbegin', `
                <article class="comment-card">
                    <div class="comment-card__meta">
                        <strong>${escapeHtml(data.comment.author_name)}</strong>
                        <span>${escapeHtml(data.comment.created_at)}</span>
                    </div>
                    <p>${data.comment.content}</p>
                </article>
            `);

            form.reset();
            status.textContent = data.message;
        } catch (error) {
            status.textContent = error.message;
        }
    });
});

function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
