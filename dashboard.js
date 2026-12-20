
document.addEventListener("DOMContentLoaded", function() {

    const content = document.getElementById("crm-content");
    const home = document.getElementById("home");
    const dashboard = content.innerHTML;

    let requestNumber = 0;

    async function loadContacts(filter = "all") {

        const contactList = document.getElementById("contact-list");
        const request = ++requestNumber;

        if (!contactList) {
            return;
        }

        try {
            const response = await fetch(
                "contacts.php?filter=" + encodeURIComponent(filter)
            );

            if (!response.ok) {
                throw new Error("Unable to retrieve contacts");
            }

            const data = await response.text();

            if (request === requestNumber) {
                contactList.innerHTML = data;
            }

        } catch (error) {
            if (request === requestNumber) {
                contactList.innerHTML =
                    '<tr><td colspan="5">Unable to load contacts.</td></tr>';
            }

            console.error(error);
        }
    }

    // Load and display a contact's details
    async function loadContactDetails(contactId) {

        const response = await fetch(
            "view-contact.php?id=" + encodeURIComponent(contactId)
        );

        if (!response.ok) {
            throw new Error("Unable to load contact details.");
        }

        const html = await response.text();

        content.innerHTML = html;
    }

    // Handle contact page buttons and navigation
    content.addEventListener("click", async function(event) {

        // Handle contact filters
        const button = event.target.closest(".filter");

        if (button) {

            const filters = content.querySelectorAll(".filter");

            filters.forEach(function(filter) {
                filter.classList.remove("active");
            });

            button.classList.add("active");

            loadContacts(button.dataset.filter);
            return;
        }

        // Handle Back to Contacts
        const backButton = event.target.closest("#back-to-contacts");

        if (backButton) {

            event.preventDefault();

            content.innerHTML = dashboard;

            loadContacts();

            return;
        }

        // Handle View Contact
        const viewButton = event.target.closest(".view-contact");

        if (viewButton) {

            event.preventDefault();

            const contactId = viewButton.dataset.id;

            try {
                await loadContactDetails(contactId);
            } catch (error) {
                console.error(error);
                alert(error.message);
            }

            return;
        }

        // Handle View Contact actions
        const actionButton = event.target.closest(
            "#save-note, #assign-to-me, #switch-contact-type"
        );

        if (!actionButton) {
            return;
        }

        event.preventDefault();

        const contactId = actionButton.dataset.contactId;

        if (!contactId) {
            alert("Contact ID is missing.");
            return;
        }

        let action = "";

        if (actionButton.id === "save-note") {
            action = "save_note";
        } else if (actionButton.id === "assign-to-me") {
            action = "assign_to_me";
        } else if (actionButton.id === "switch-contact-type") {
            action = "switch_type";
        }

        const formData = new FormData();

        formData.append("action", action);
        formData.append("contact_id", contactId);

        // Include the note text when saving a note
        if (action === "save_note") {

            const noteField = content.querySelector("#new-note");

            if (!noteField || !noteField.value.trim()) {
                alert("Please enter a note before saving.");
                return;
            }

            formData.append("comment", noteField.value.trim());
        }

        const originalText = actionButton.textContent;

        actionButton.disabled = true;
        actionButton.textContent = "Processing...";

        try {

            const response = await fetch("contact-actions.php", {
                method: "POST",
                body: formData
            });

            const data = await response.json();

            if (!response.ok || data.status !== "success") {
                throw new Error(
                    data.message || "Unable to complete the action."
                );
            }

            // Reload the contact details without refreshing the browser
            await loadContactDetails(contactId);

            // Display confirmation
        const feedback = document.getElementById("note-feedback");

        if (feedback) {
            feedback.textContent = data.message;
            feedback.style.color = "#166534";
        }

        } catch (error) {

            console.error(error);
            alert(error.message);

            actionButton.disabled = false;
            actionButton.textContent = originalText;
        }

    });

    // Return to dashboard
    home.addEventListener("click", function(event) {

        event.preventDefault();

        content.innerHTML = dashboard;

        document.getElementById("um-feedback").textContent = "";

        loadContacts();
    });

    loadContacts();

    // Load New Contact page
    async function loadNewContact() {

        const notice = document.getElementById("um-feedback");

        notice.textContent = "";
        notice.classList.remove("um-error");

        try {

            const response = await fetch("new-contact.php");

            if (!response.ok) {
                throw new Error("Unable to load New Contact form.");
            }

            const html = await response.text();

            content.innerHTML = html;

            await loadAssignedUsers();

        } catch (error) {

            notice.textContent = error.message;
            notice.classList.add("um-error");

            console.error(error);
        }
    }

    // Load users into Assigned To dropdown
    async function loadAssignedUsers() {

        const assignedTo = content.querySelector(
            'select[name="assigned_to"]'
        );

        if (!assignedTo) {
            return;
        }

        try {

            const response = await fetch("users/get-users.php");

            if (!response.ok) {
                throw new Error("Unable to retrieve users.");
            }

            const data = await response.json();

            if (data.status !== "success") {
                throw new Error(data.message);
            }

            assignedTo.innerHTML =
                '<option value="">Select User</option>';

            data.users.forEach(function(user) {

                const option = document.createElement("option");

                option.value = user.id;

                option.textContent =
                    user.firstname + " " + user.lastname;

                assignedTo.appendChild(option);

            });

            assignedTo.disabled = false;

        } catch (error) {

            assignedTo.innerHTML =
                '<option value="">Unable to load users</option>';

            console.error(error);

        }
    }

    // Handle New Contact navigation
    document.addEventListener("click", function(event) {

        const newContact = event.target.closest("#new-contact");
        const addContact = event.target.closest("#add-contact");

        if (newContact || addContact) {

            event.preventDefault();

            loadNewContact();

        }

    });

    // Handle New Contact form submission
    content.addEventListener("submit", async function(event) {

        const form = event.target.closest("#um-new-contact");

        if (!form) {
            return;
        }

        event.preventDefault();

        const feedback = document.getElementById("contact-feedback");
        const submitButton = form.querySelector('button[type="submit"]');

        feedback.textContent = "";
        submitButton.disabled = true;

        try {

            const formData = new FormData(form);

            const response = await fetch("save-contact.php", {
                method: "POST",
                body: formData
            });

            const data = await response.json();

            if (!response.ok || data.status !== "success") {
                throw new Error(
                    data.message || "Unable to save contact."
                );
            }

            feedback.textContent = data.message;
            feedback.classList.remove("um-error");
            feedback.classList.add("um-success");

            form.reset();

        } catch (error) {

            feedback.textContent = error.message;
            feedback.classList.remove("um-success");
            feedback.classList.add("um-error");

        } finally {

            submitButton.disabled = false;

        }

    });

});
