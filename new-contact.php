
<?php
session_start();

if (empty($_SESSION['logged_in']) || empty($_SESSION['user_id'])) {
    http_response_code(401);
    exit('Please log in first.');
}
?>

<section class="um-section">

    <div class="um-heading">
        <h1>New Contact</h1>
    </div>

    <div class="um-panel">

        <form id="um-new-contact" class="um-form">
            <div id="contact-feedback"></div>

            <div class="um-name-group">

                <label>
                    Title
                    <select name="title" required>
                        <option value="">Select Title</option>
                        <option value="Mr">Mr</option>
                        <option value="Mrs">Mrs</option>
                        <option value="Ms">Ms</option>
                        <option value="Dr">Dr</option>
                        <option value="Prof">Prof</option>
                    </select>
                </label>

                <div class="um-name-row">

                    <label>
                        First Name
                        <input type="text" name="firstname"
                               maxlength="100" required>
                    </label>

                    <label>
                        Last Name
                        <input type="text" name="lastname"
                               maxlength="100" required>
                    </label>

                </div>

            </div>

            <label>
                Email
                <input type="email" name="email"
                       maxlength="100" required>
            </label>

            <label>
                Telephone
                <input type="tel" name="telephone"
                       maxlength="20" required>
            </label>

            <label>
                Company
                <input type="text" name="company"
                       maxlength="100" required>
            </label>

            <label>
                Type
                <select name="type" required>
                    <option value="">Select Type</option>
                    <option value="Sales Lead">Sales Lead</option>
                    <option value="Support">Support</option>
                </select>
            </label>

            <label>
                Assigned To
                <select name="assigned_to" required disabled>
                    <option value="">Loading users in Part 2</option>
                </select>
            </label>

            <div class="um-actions">
                <button type="submit">Save Contact</button>
            </div>

        </form>

    </div>
</section>
