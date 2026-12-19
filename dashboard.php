<?php
session_start();

if (empty($_SESSION['logged_in'])) {
    header('Location: ./index.php');
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM - Dashboard</title>

    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="users/users.css">

    <script src="dashboard.js" defer></script>
    <script src="users/users.js" defer></script>
</head>

<body>
    <header>
        <h1>🐬 Dolphin CRM</h1>
    </header>

    <div class="container">

    <aside>
     <nav>
        <ul>
            <li>
                <a href="dashboard.php" id="home">
                    <i class="bi bi-house" aria-hidden="true"></i>
                    Home
                </a>
            </li>

            <li>
                <a href="#" id="new-contact">
                    <i class="bi bi-person-plus" aria-hidden="true"></i>
                    New Contact
                </a>
            </li>

            <?php if ($_SESSION['user_role'] === 'Admin'): ?>
                <li>
                    <a href="users/index.php" data-user-view="list">
                        <i class="bi bi-people" aria-hidden="true"></i>
                        Users
                    </a>
                </li>
            <?php endif; ?>

            <li>
                <a href="authentication/logout.php">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                    Logout
                </a>
            </li>
        </ul>
     </nav>
    </aside>

    <main>
        <div id="um-feedback" role="status"></div>

        <div id="crm-content">

     <div class="dashboard-heading">
        <h2>Dashboard</h2>
        <button type="button" id="add-contact">
            + Add Contact
        </button>
     </div>

     <section class="contact-section">

        <div class="filters">
            <strong>
                <i class="bi bi-funnel-fill" aria-hidden="true"></i>
                 Filter By:
            </strong>
            <button type="button" class="filter active"
                    data-filter="all">
                All
            </button>

            <button type="button" class="filter"
                    data-filter="sales">
                Sales Leads
            </button>

            <button type="button" class="filter"
                    data-filter="support">
                Support
            </button>

            <button type="button" class="filter"
                    data-filter="assigned">
                Assigned to me
            </button>
        </div>

        <table class="contact-table">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Company</th>
                    <th scope="col">Type</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>

            <tbody id="contact-list">

            </tbody>
        </table>

     </section>

     </div>
    </main>

    </div>
</body>
</html>