<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dolphin CRM - Login</title>
    <link href="styles.css" rel="stylesheet" type="text/css">
</head>
<body>
    <header>Dolphin CRM</header>
    <main>
        <h1>Login</h1>
        <form id="login-form">
            <input type="email" name="email" placeholder="Email address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
            <div id="login-error"></div>
        </form>
    </main>
    <footer>Copyright &copy; 2026 Dolphin CRM</footer>

    <script src="authentication\auth.js"></script>
</body>
</html>