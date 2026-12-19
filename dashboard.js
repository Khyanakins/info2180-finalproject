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

    content.addEventListener("click", function(event) {

        const button = event.target.closest(".filter");

        if (button) {

            const filters = content.querySelectorAll(".filter");

            filters.forEach(function(filter) {
                filter.classList.remove("active");
            });

            button.classList.add("active");

            loadContacts(button.dataset.filter);
        }
    });

    home.addEventListener("click", function(event) {

        event.preventDefault();

        content.innerHTML = dashboard;

        document.getElementById("um-feedback").textContent = "";

        loadContacts();
    });

    loadContacts();

});