# Dashboard and UI Integration

Implemented by Shaun Webb

## Files

- dashboard.php - Main dashboard layout, header and sidebar.
- dashboard.css - Dashboard styling.
- dashboard.js - AJAX contact retrieval, filtering and Home navigation.
- contacts.php - Retrieves contacts from the database using PHP and PDO.

## Shared Layout

The dashboard contains a main content container:

```html
<div id="crm-content"></div>
```

Load new page content inside this container using AJAX to preserve
the header and sidebar without refreshing the entire page.

## New Contact Integration (Adrian)

The following elements have already been created:

- #new-contact - Sidebar New Contact link.
- #add-contact - Dashboard Add Contact button.

Both should load the same New Contact form into #crm-content.

Example:

```javascript
document.addEventListener("click", function(event) {
    const button = event.target.closest("#new-contact, #add-contact");

    if (button) {
        event.preventDefault();
        // Load the new contact form using AJAX.
    }
});
```

## Contact Details Integration (Tywayne)

Each View link contains the corresponding contact ID.

```html
<a href="#" class="view-contact" data-id="1">View</a>
```

Example:

```javascript
document.addEventListener("click", function(event) {
    const link = event.target.closest(".view-contact");

    if (link) {
        event.preventDefault();

        const contactId = link.dataset.id;

        // Retrieve contact details using AJAX.
    }
});
```

## Styling

The dashboard uses the following colours:

- Header: #1F2937
- Background: #F3F4F6
- Primary buttons: #4F46E5
- Borders: #E5E7EB
- Support: #6366F1
- Sales Lead: #FCD34D

Use separate CSS files for each feature to avoid styling conflicts.

## Session Variables

The following session variables are available after login:

- $_SESSION['logged_in']
- $_SESSION['user_id']
- $_SESSION['user_name']
- $_SESSION['user_role']

## Database

The existing PDO connection is available through users/db.php.

From a PHP file in the project root:

```php
require_once __DIR__ . '/users/db.php';
```

The connection variable is $pdo.

## Important Integration Notes

- Use AJAX for page navigation and form submissions.
- Use event delegation because dashboard content is dynamically replaced.
- Include feature-specific JavaScript and CSS files in dashboard.php.
- Return HTML fragments instead of complete HTML documents when
  loading content into #crm-content.
- Perform server-side session checks and input validation.
- Use prepared statements for database queries.
- Escape user-provided content before displaying it.
- Avoid modifying existing dashboard functionality unnecessarily.
- The Home navigation already restores the dashboard and reloads contacts.