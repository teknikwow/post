document.querySelectorAll('[data-chat-messages]').forEach((container) => {
    const endpoint = container.dataset.endpoint;
    const status = container.parentElement.querySelector('[data-chat-status]');
    let lastId = Number(container.dataset.afterId || 0);
    let isLoading = false;

    const appendMessage = (message) => {
        if (message.id <= lastId) {
            return;
        }

        const emptyState = container.querySelector('.chat-empty');
        if (emptyState) {
            emptyState.remove();
        }

        const wasAtBottom = container.scrollHeight - container.scrollTop - container.clientHeight < 40;
        const article = document.createElement('article');
        article.classList.add('chat-message', message.sender === 'admin' ? 'chat-message-admin' : 'chat-message-customer');
        article.dataset.messageId = String(message.id);

        const header = document.createElement('div');
        const name = document.createElement('strong');
        name.textContent = message.sender_name;
        const time = document.createElement('time');
        const parsedDate = new Date(String(message.created_at).replace(' ', 'T'));
        time.textContent = Number.isNaN(parsedDate.getTime()) ? message.created_at : parsedDate.toLocaleString('id-ID');
        header.append(name, time);

        const content = document.createElement('p');
        content.textContent = message.message;
        article.append(header, content);
        container.append(article);
        lastId = Number(message.id);

        if (wasAtBottom) {
            container.scrollTop = container.scrollHeight;
        }
    };

    const refreshMessages = async () => {
        if (isLoading) {
            return;
        }
        isLoading = true;
        try {
            const response = await fetch(`${endpoint}?after=${lastId}`, {
                cache: 'no-store',
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });
            if (!response.ok) {
                throw new Error('Chat refresh failed');
            }

            const result = await response.json();
            result.messages.forEach(appendMessage);
            status.textContent = 'Pesan diperbarui otomatis.';
        } catch {
            status.textContent = 'Pesan belum dapat diperbarui. Muat ulang halaman untuk mencoba kembali.';
        } finally {
            isLoading = false;
        }
    };

    window.setInterval(refreshMessages, 5000);
});
