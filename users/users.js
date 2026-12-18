(() => {
    const base = new URL('.', document.currentScript.src);
    const content = document.getElementById('crm-content');
    const notice = document.getElementById('um-feedback');
    if (!content || !notice) return;
    let requestNumber = 0;
    function feedback(message = '', error = false) {
        notice.textContent = message;
        notice.classList.toggle('um-error', error);
    }
    async function loadUsers(view = 'list', message = '') {
        const request = ++requestNumber;
        feedback();
        try {
            const endpoint = view === 'new' ? 'new.php' : 'list.php';
            const response = await fetch(new URL(endpoint, base), {cache: 'no-store'});
            const html = await response.text();
            if (request !== requestNumber) return;
            if (!response.ok) throw new Error(html);
            content.innerHTML = html;
            feedback(message);
        } catch (error) {
            if (request === requestNumber) feedback(error.message || 'Unable to load users.', true);
        }
    }
    document.addEventListener('click', event => {
        const link = event.target.closest('[data-user-view]');
        if (!link) return;
        event.preventDefault();
        loadUsers(link.dataset.userView);
    });
    document.addEventListener('submit', async event => {
        if (event.target.id !== 'um-new-user') return;
        event.preventDefault();
        const form = event.target;
        const button = form.querySelector('button[type="submit"]');
        const request = requestNumber;
        button.disabled = true;
        feedback();
        try {
            const response = await fetch(new URL('create.php', base), {method: 'POST', body: new FormData(form)});
            const raw = await response.text();
            let data;
            try { data = JSON.parse(raw); } catch { throw new Error(response.status === 401 || response.status === 403 ? 'Please log in as an administrator.' : 'Unexpected server response.'); }
            if (request !== requestNumber) return;
            if (!response.ok || data.status !== 'success') throw new Error(data.message);
            await loadUsers('list', data.message);
        } catch (error) {
            if (request === requestNumber) feedback(error.message || 'Unable to save user.', true);
        } finally {
            button.disabled = false;
        }
    });
    if (content.hasAttribute('data-um-standalone')) loadUsers();
})();
