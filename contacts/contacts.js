
(() => {
    // Resolve endpoints relative to this script, not the dashboard URL.
    const scriptUrl = document.currentScript?.src;
    const contactsBaseUrl = scriptUrl
        ? new URL('.', scriptUrl)
        : new URL('contacts/', window.location.href);

    function showFeedback(message, error = false) {
        const feedback = document.getElementById('contact-feedback');

        if (!feedback) return;

        feedback.textContent = message;
        feedback.classList.toggle('contact-error', error);
    }

    function updateTimestamp(timestamp) {
        const updated = document.getElementById('contact-updated');

        if (updated && timestamp) {
            updated.textContent = timestamp;
        }
    }

    async function submitContactForm(form, endpoint) {
        const button = form.querySelector('button[type="submit"]');

        if (button) button.disabled = true;
        showFeedback('');

        try {
            const response = await fetch(
                new URL(endpoint, contactsBaseUrl),
                {
                    method: 'POST',
                    body: new FormData(form)
                }
            );

            const data = await response.json();

            if (!response.ok || data.status !== 'success') {
                throw new Error(data.message || 'Something went wrong.');
            }

            return data;
        } catch (error) {
            showFeedback(error.message, true);
            return null;
        } finally {
            if (button) button.disabled = false;
        }
    }

    // Delegation supports contact forms inserted dynamically into the dashboard.
    document.addEventListener('submit', async (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement)) return;

        if (!form.matches('#assign-form, #type-form, #note-form')) {
            return;
        }

        event.preventDefault();

        const isNoteForm = form.id === 'note-form';
        const endpoint = isNoteForm ? 'add_note.php' : 'update.php';

        const data = await submitContactForm(form, endpoint);

        if (!data) return;

        if (form.id === 'assign-form') {
            const assigned = document.getElementById('contact-assigned');

            if (assigned) {
                assigned.textContent = data.assigned_to;
            }
        }

        if (form.id === 'type-form') {
            const type = document.getElementById('contact-type-display');

            if (type) {
                type.textContent = data.type;
            }
        }

        if (isNoteForm && data.note) {
            const notesList = document.getElementById('notes-list');

            if (notesList) {
                const noNotes = document.getElementById('no-notes');

                if (noNotes) noNotes.remove();

                const article = document.createElement('article');
                article.className = 'note';

                const comment = document.createElement('p');
                comment.className = 'note-comment';
                comment.textContent = data.note.comment;

                const meta = document.createElement('p');
                meta.className = 'note-meta';
                meta.textContent =
                    'Added by ' + data.note.creator +
                    ' on ' + data.note.created_at;

                article.appendChild(comment);
                article.appendChild(meta);

                notesList.prepend(article);
            }

            form.reset();
        }

        updateTimestamp(data.updated_at);
        showFeedback(data.message);
    });
})();
