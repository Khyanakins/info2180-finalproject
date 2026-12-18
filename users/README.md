# Admin User Management

Copy only this users/ directory into the repository root. No original files need to change.

## Standalone testing
Start Apache and MySQL, import the original schema only if the database does not exist, log in using the original login page, then navigate to users/index.php under the same project URL. This test host uses the existing PHP session. Users, Add User, Back to Users and Save use AJAX. Home and Logout are normal navigation to the original pages.

## Database
users/db.php is a temporary feature-local PDO configuration. Once the shared root db.php is available, change users/db.php to `<?php require __DIR__ . '/../db.php';` (assuming it exports $pdo). Do not edit login.php or schema.sql for this feature.

## Dashboard integration (for the layout owner)
From the root dashboard, include users/users.css and users/users.js (defer). Provide a persistent #um-feedback element with role=status and a #crm-content container for the feature HTML. Add an admin-only navigation link with href="users/index.php" and data-user-view="list". Do not put data-um-standalone on the shared container. Coordinate shared navigation and avoid duplicate AJAX click handlers; the users script handles its own data-user-view links. The script resolves endpoints relative to its own URL. Keep the standalone page as a test route or remove it after integration by agreement.

## Tests
Create a Member with Password123; verify list and timestamp, duplicate email rejection, invalid password/role rejection, login with new user, and 403 on direct access to all admin endpoints as Member. Logged-out access returns 401. Check Network tab for AJAX requests. Existing seed password password123 is intentionally exempt from creation validation.
