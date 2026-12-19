document.addEventListener('DOMContentLoaded', () => {
    const content = document.getElementById('contact-content');
    const feedback = document.getElementById('contact-feedback');

    if (!content || !feedback) {
        return;
    }

    function showFeedback(message, error = false) {
        feedback.textContent = message;
        feedback.classList.toggle('contact-error', error);
    }

    async function submitContactForm(form, endpoint) {
        const button = form.querySelector('button[type="submit"]');

        button.disabled = true;
        showFeedback('');

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                body: new FormData(form)
            });

            const data = await response.json();

            if (!response.ok || data.status !== 'success') {
                throw new Error(data.message || 'Something went wrong.');
            }

            return data;

        } catch (error) {
            showFeedback(error.message, true);
            return null;

        } finally {
            button.disabled = false;
        }
    }

    // Update the displayed timestamp.
    function updateTimestamp(timestamp) {
        document.getElementById('contact-updated').textContent = timestamp;
    }

    // Assign the contact to the logged-in user.
    const assignForm = document.getElementById('assign-form');

    assignForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        const data = await submitContactForm(assignForm, 'update.php');

        if (!data) {
            return;
        }

        document.getElementById('contact-assigned').textContent =
            data.assigned_to;

        updateTimestamp(data.updated_at);
        showFeedback(data.message);
    });

    // Change the contact type.
    const typeForm = document.getElementById('type-form');

    typeForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        const data = await submitContactForm(typeForm, 'update.php');

        if (!data) {
            return;
        }

        document.getElementById('contact-type-display').textContent =
            data.type;

        updateTimestamp(data.updated_at);
        showFeedback(data.message);
    });

    // Add a note without refreshing the page.
    const noteForm = document.getElementById('note-form');

    noteForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        const data = await submitContactForm(noteForm, 'add_note.php');

        if (!data) {
            return;
        }

        const notesList = document.getElementById('notes-list');

        // Remove the "No notes" message if it exists.
        const noNotes = document.getElementById('no-notes');

        if (noNotes) {
            noNotes.remove();
        }

        // Build the new note using DOM methods and textContent.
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

        // Clear the form after successful submission.
        noteForm.reset();

        updateTimestamp(data.updated_at);
        showFeedback(data.message);
    });
});