document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('[data-like-button]');
    if (!buttons.length) {
        return;
    }

    const counts = readStorage('practiceBlog.likes.counts');
    const liked = readStorage('practiceBlog.likes.liked');

    buttons.forEach((button) => {
        const postId = button.dataset.postId;
        const initialCount = Number(button.dataset.initialLikes || 0);
        const countNode = button.querySelector('[data-like-count]');

        if (!postId || !countNode) {
            return;
        }

        if (typeof counts[postId] !== 'number') {
            counts[postId] = initialCount;
        }

        syncButton(button, countNode, counts[postId], Boolean(liked[postId]));

        button.addEventListener('click', () => {
            if (liked[postId]) {
                return;
            }

            liked[postId] = true;
            counts[postId] = Number(counts[postId] || 0) + 1;

            writeStorage('practiceBlog.likes.counts', counts);
            writeStorage('practiceBlog.likes.liked', liked);
            syncAll(postId, counts[postId], true);
        });
    });
});

function syncAll(postId, count, isLiked) {
    document.querySelectorAll(`[data-like-button][data-post-id="${postId}"]`).forEach((button) => {
        const countNode = button.querySelector('[data-like-count]');
        if (!countNode) {
            return;
        }

        syncButton(button, countNode, count, isLiked);
    });
}

function syncButton(button, countNode, count, isLiked) {
    countNode.textContent = count;
    button.classList.toggle('is-liked', isLiked);
}

function readStorage(key) {
    try {
        return JSON.parse(localStorage.getItem(key) || '{}');
    } catch (error) {
        return {};
    }
}

function writeStorage(key, value) {
    localStorage.setItem(key, JSON.stringify(value));
}
