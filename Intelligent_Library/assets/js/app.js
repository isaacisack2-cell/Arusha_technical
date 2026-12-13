document.addEventListener('DOMContentLoaded', () => {
    const bellBtn = document.getElementById('notifBell');
    const dropdown = document.getElementById('notifDropdown');

    if (bellBtn && dropdown) {
        bellBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdown.classList.toggle('active');
        });

        document.addEventListener('click', (e) => {
            if (!dropdown.contains(e.target) && e.target !== bellBtn) {
                dropdown.classList.remove('active');
            }
        });
    }

    // LIVE SEARCH FILTER KWA AJILI YA BOOK CARDS
    const searchInput = document.getElementById('bookSearchInput');
    const bookCards = document.querySelectorAll('.book-card[data-searchable="true"]');
    const noResultsMsg = document.getElementById('noSearchResults');

    if (searchInput && bookCards.length > 0) {
        searchInput.addEventListener('input', () => {
            const query = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;

            bookCards.forEach((card) => {
                const title = (card.dataset.title || '').toLowerCase();
                const author = (card.dataset.author || '').toLowerCase();
                const tag = (card.dataset.tag || '').toLowerCase();

                const matches =
                    query === '' ||
                    title.includes(query) ||
                    author.includes(query) ||
                    tag.includes(query);

                if (matches) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (noResultsMsg) {
                noResultsMsg.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        });
    }

    // MARK NOTIFICATION(S) AS READ VIA FETCH
    const badgeEl = document.getElementById('unreadBadgeCount');
    const markAllBtn = document.getElementById('markAllReadBtn');

    function updateBadgeCount(unreadCount) {
        if (!badgeEl) return;
        const count = Number(unreadCount) || 0;
        badgeEl.textContent = String(count);
        badgeEl.style.display = count > 0 ? 'inline-block' : 'none';
    }

    function markItemAsReadInUi(itemEl) {
        if (!itemEl) return;
        itemEl.classList.remove('unread');
        itemEl.classList.add('read');
        const btn = itemEl.querySelector('.mark-read-btn');
        if (btn) {
            btn.disabled = true;
            btn.textContent = '✓ Read';
            btn.classList.add('is-read-btn');
        }
    }

    async function sendMarkReadRequest(payload) {
        const response = await fetch('mark_notification_read.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json();
        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Imeshindwa kusasisha notification.');
        }
        return result;
    }

    document.querySelectorAll('.mark-read-btn').forEach((btn) => {
        btn.addEventListener('click', async (e) => {
            e.stopPropagation();
            const itemEl = btn.closest('.notif-item');
            const notifId = itemEl ? Number(itemEl.dataset.notifId) : 0;
            if (!notifId) return;

            btn.disabled = true;
            btn.textContent = '...';

            try {
                const res = await sendMarkReadRequest({ notification_id: notifId });
                markItemAsReadInUi(itemEl);
                updateBadgeCount(res.unread_count);
            } catch (err) {
                btn.disabled = false;
                btn.textContent = 'Mark read';
                console.error(err);
            }
        });
    });

    if (markAllBtn) {
        markAllBtn.addEventListener('click', async (e) => {
            e.stopPropagation();
            markAllBtn.disabled = true;

            try {
                const res = await sendMarkReadRequest({ mark_all: true });
                document.querySelectorAll('.notif-item').forEach((item) => {
                    markItemAsReadInUi(item);
                });
                updateBadgeCount(res.unread_count);
            } catch (err) {
                markAllBtn.disabled = false;
                console.error(err);
            }
        });
    }
});